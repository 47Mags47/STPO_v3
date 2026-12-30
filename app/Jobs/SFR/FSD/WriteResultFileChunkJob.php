<?php

namespace App\Jobs\SFR\FSD;

use App\Models\Base\FilePart;
use App\Models\SFR\FSD\Payment;
use App\Models\SFR\FSD\ResultFile;
use App\Models\SFR\FSD\TransitCategory;
use App\Models\SFR\FSD\TransitRecipient;
use Carbon\CarbonImmutable;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;

class WriteResultFileChunkJob implements ShouldQueue
{
    use Batchable, Queueable;

    public $tries = 3;

    public $backoff = 30;

    public $timeout = 300;

    /**
     * @var resource|null
     */
    private $fromFileCursor = null;

    /**
     * @var resource|null
     */
    private $toFileCursor = null;

    private ?TransitCategory $defaultCategory = null;

    public function __construct(
        private ResultFile $resultFile,
        private FilePart $filePart,
        private int $offset,
        private int $rowCount,
    ) {}

    public function handle(): void
    {
        $this->defaultCategory = TransitCategory::query()
            ->whereNull('wp_category_id')
            ->first();

        $cp866LetterO = mb_convert_encoding('О', 'CP-866', 'UTF-8');
        $this->fromFileCursor = openFile($this->resultFile->sfrFile);
        $this->toFileCursor = openFile($this->filePart, 'wb');

        fseek($this->fromFileCursor, $this->offset);

        // Получаем данные из файла
        $persons = [];
        $errors = [];
        $linesRead = 0;
        while ($linesRead < $this->rowCount && ($rawLine = fgets($this->fromFileCursor)) !== false) {
            $linesRead++;

            // Проверяем формат строки
            if ($rawLine[0] !== $cp866LetterO) {
                continue;
            }

            $rawLine = mb_convert_encoding($rawLine, 'UTF-8', 'CP-866');

            // Получем данные
            $person = $this->getPerson($rawLine);
            if (count($person['errors']) > 0) {
                $errors = array_merge($errors, $person['errors']);

                continue;
            }

            $persons[$person['SNILS']] = $person;
        }

        // Получаем данные из БД
        $persons = $this->getDBData($persons);

        // Пишем строки
        $linesRead = 0;
        fseek($this->fromFileCursor, $this->offset);
        while ($linesRead < $this->rowCount && ($rawLine = fgets($this->fromFileCursor)) !== false) {
            $linesRead++;

            // Пишем строку
            fwrite($this->toFileCursor, $rawLine);

            // Проверяем формат строки
            if ($rawLine[0] !== $cp866LetterO) {
                continue;
            }

            // Получаем снилс
            $rawLine = mb_convert_encoding($rawLine, 'UTF-8', 'CP-866');
            $snils = mb_substr($rawLine, 1, 14);
            if (! preg_match('/^[0-9]{3}-[0-9]{3}-[0-9]{3} [0-9]{2}$/', $snils)) {
                continue;
            }

            // Проверяем наличие снилса в массиве
            if (! array_key_exists($snils, $persons)) {
                continue;
            }

            // Пишем выплаты
            $errors = array_merge($errors, $this->writePayments($persons[$snils]['payments'], $snils));

            // Пишем проезд
            foreach ($persons[$snils]['period_start']->toPeriod($persons[$snils]['period_end'])->month() as $month) {
                $monthStart = $month->copy()->startOfMonth();

                $monthTransits = collect($persons[$snils]['transits'])->filter(
                    fn ($transit) => $transit->date_start <= $monthStart && $transit->date_end >= $monthStart
                );

                foreach ($monthTransits as $transit) {
                    $this->writeTransit($month, $transit);
                }

                if ($monthTransits->isEmpty()) {
                    $this->writeDefault($month, $persons[$snils]['birth']);
                }
            }
        }

        if (! empty($errors)) {
            $this->resultFile->addErrors($errors);
        }
    }

    private function getDBData(array $persons): array
    {
        if (empty($persons)) {
            return array_merge($persons, [
                'payments' => [],
                'transits' => [],
            ]);
        }

        $snilsList = array_unique(array_column($persons, 'SNILS'));
        $minStart = min(array_column($persons, 'period_start'));
        $maxEnd = max(array_column($persons, 'period_end'));

        $payments = Payment::query()
            ->with(['paymentFile', 'aspPaymentCategory.sfrCategory', 'financingType'])
            ->whereIn('SNILS', $snilsList)
            ->whereBetween('file_in_date', [$minStart, $maxEnd])
            ->orderBy('file_in_date')
            ->orderBy('financing_type_id')
            ->get()
            ->groupBy('SNILS')
            ->map(function (Collection $payments, string $snils) use ($persons) {
                $payments = $payments->filter(fn ($payment) => $payment->file_in_date->between($persons[$snils]['period_start'], $persons[$snils]['period_end']));
                // В рамках одной выплаты (одного файла на выплату) должна идти одна сумма,
                // поэтому группируем по категории, ПКУ и типу финансирования
                $payments = $payments->groupBy([
                    fn (Payment $payment) => $payment->file_in_date->format('Y-m-d'),
                    fn (Payment $payment) => $payment->aspPaymentCategory?->sfr_payment_category_id,
                    fn (Payment $payment) => $payment->PKU,
                    fn (Payment $payment) => $payment->financing_type_id,
                ]);

                $data = [$snils => []];
                foreach ($payments as $in_date => $in_dates) {
                    $in_date_carbon = CarbonImmutable::make($in_date);

                    foreach ($in_dates as $sfrCategories) {
                        foreach ($sfrCategories as $PKUs) {
                            foreach ($PKUs as $financingTypes) {
                                /** @var Payment $payment */
                                $payment = $financingTypes->first();

                                $data[$snils][] = [
                                    'in_date' => $in_date_carbon->format('Y/m/d'),
                                    'start_of_month' => $in_date_carbon->startOfMonth()->format('Y/m/d'),
                                    'end_of_month' => $in_date_carbon->endOfMonth()->format('Y/m/d'),
                                    'SFR_code' => $payment->financingType->sfr_fsd_code,
                                    'pay_number' => $payment->aspPaymentCategory->sfrCategory->pay_number,
                                    'amount' => $financingTypes->sum('amount'),
                                ];
                            }
                        }
                    }
                }

                return $data[$snils];
            });

        $transits = TransitRecipient::query()
            ->with('equivalent')
            ->whereIn('SNILS', $snilsList)
            ->where('date_end', '>=', $minStart->format('Y-m-d'))
            ->where('date_start', '<=', $maxEnd->format('Y-m-d'))
            ->get()
            ->groupBy('SNILS');

        foreach ($persons as $snils => $person) {
            $persons[$snils] = array_merge($persons[$snils], [
                'payments' => $payments->get($person['SNILS'], []),
                'transits' => $transits->get($person['SNILS'], collect()),
            ]);
        }

        return $persons;
    }

    private function getPerson(string $rawLine): array
    {
        $errors = [];

        // Читаем и проверяем необходимые данные
        $birth_string = mb_substr($rawLine, 150, 10);
        $birth = Carbon::make($birth_string);
        if ($birth === null) {
            $errors[] = 'Не удалось считать дату рождения: '.$birth_string;
        }

        $period_start_string = mb_substr($rawLine, 1184, 10);
        $periodStart = Carbon::make($period_start_string);
        if ($periodStart === null) {
            $errors[] = 'Не удалось считать дату начала периода: '.$period_start_string;
        } else {
            $periodStart = $periodStart->startOfMonth();
        }

        $period_end_string = mb_substr($rawLine, 1194, 10);
        $periodEnd = Carbon::make($period_end_string);
        if ($periodEnd === null) {
            $errors[] = 'Не удалось считать дату конца периода: '.$period_end_string;
        } else {
            $periodEnd = $periodEnd->endOfMonth();
        }

        $snils = mb_substr($rawLine, 1, 14);
        if (! preg_match('/^[0-9]{3}-[0-9]{3}-[0-9]{3} [0-9]{2}$/', $snils)) {
            $errors[] = 'СНИЛС не соответствует формату: '.mb_substr($rawLine, 1, 14);
        }

        $person = [
            'birth' => $birth,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'SNILS' => $snils,
            'errors' => $errors,
        ];

        return $person;
    }

    /**
     * Пишет выплаты получателя в итоговый файл.
     * Отрицательная сумма выплаты недопустима: строка пропускается,
     * а к файлу добавляется ошибка.
     *
     * @return array<int, string> список ошибок
     */
    private function writePayments(array $payments, string $snils): array
    {
        $errors = [];

        foreach ($payments as $payment) {
            if ($payment['amount'] < 0) {
                $errors[] = 'Отрицательная сумма выплаты у получателя '.$snils.': '.number_format((float) $payment['amount'], 2, '.', '').' (дата '.$payment['in_date'].', выплата '.$payment['pay_number'].', код '.$payment['SFR_code'].')';

                continue;
            }

            $line =
                'М'.
                $payment['in_date'].
                $payment['pay_number'].
                mb_str_pad($payment['SFR_code'], 4).
                mb_str_pad(number_format(0.00, 2, '.', ''), 10, '0', STR_PAD_LEFT).
                mb_str_pad(number_format($payment['amount'], 2, '.', ''), 10, '0', STR_PAD_LEFT).
                $payment['start_of_month'].
                $payment['end_of_month'].
                "\n";

            fwrite($this->toFileCursor, mb_convert_encoding($line, 'CP-866', 'UTF-8'));
        }

        return $errors;
    }

    public function writeDefault(Carbon $month, Carbon $birth)
    {
        $isAdult = $birth->diff($month)->y >= 18;

        $defaultEquivalent = $this->defaultCategory?->equivalentAt($month)?->equivalent ?? 0.00;

        $line =
            'М'.
            $month->startOfMonth()->format('Y/m/d').
            '3'.
            'ДЭР '.
            mb_str_pad(number_format($isAdult ? $defaultEquivalent : 00.00, 2, '.', ''), 10, '0', STR_PAD_LEFT).
            mb_str_pad(number_format(00.00, 2, '.', ''), 10, '0', STR_PAD_LEFT).
            $month->startOfMonth()->format('Y/m/d').
            $month->endOfMonth()->format('Y/m/d').
            "\n";

        fwrite($this->toFileCursor, mb_convert_encoding($line, 'CP-866', 'UTF-8'));
    }

    public function writeTransit($month, $transit)
    {
        $line =
            'М'.
            $month->startOfMonth()->format('Y/m/d').
            '3'.
            'ДЭР '.
            mb_str_pad(number_format($transit->equivalent->equivalent, 2, '.', ''), 10, '0', STR_PAD_LEFT).
            mb_str_pad(number_format(00.00, 2, '.', ''), 10, '0', STR_PAD_LEFT).
            $month->startOfMonth()->format('Y/m/d').
            $month->endOfMonth()->format('Y/m/d').
            "\n";

        fwrite($this->toFileCursor, mb_convert_encoding($line, 'CP-866', 'UTF-8'));
    }
}
