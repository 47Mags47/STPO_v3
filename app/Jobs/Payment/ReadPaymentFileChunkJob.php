<?php

namespace App\Jobs\Payment;

use App\Models\Payment\PaymentFile;
use App\Models\Payment\Recipient;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ReadPaymentFileChunkJob implements ShouldQueue
{
    use Batchable, Queueable;

    public $tries = 3;

    public $backoff = 30;

    public $timeout = 300;

    const CSV_SEPARATOR = ';';

    public $ROW_KEYS = [];

    public function __construct(
        public PaymentFile $paymentFile,
        public array $lines,
    ) {
        $this->onQueue('Payment');
    }

    public function handle(): void
    {
        $this->ROW_KEYS = [
            'LAST_NAME' => [
                'row_number' => 1,
                'pattern' => PATTERNS('LAST_NAME'),
                'name' => 'Фамилия',
            ],
            'FIRST_NAME' => [
                'row_number' => 2,
                'pattern' => PATTERNS('FIRST_NAME'),
                'name' => 'Имя',
            ],
            'MIDDLE_NAME' => [
                'row_number' => 3,
                'pattern' => PATTERNS('MIDDLE_NAME'),
                'name' => 'Отчество',
            ],
            'DATE_ROJD' => [
                'row_number' => 4,
                'pattern' => PATTERNS('DOT_DATE'),
                'name' => 'Дата рождения',
            ],
            'SNILS' => [
                'row_number' => 5,
                'pattern' => PATTERNS('SNILS'),
                'name' => 'СНИЛС',
            ],
            'ACCOUNT' => [
                'row_number' => 6,
                'pattern' => PATTERNS('ACCOUNT'),
                'name' => 'Счет',
            ],
            'AMOUNT' => [
                'row_number' => 7,
                'pattern' => PATTERNS('FLOAT'),
                'name' => 'Сумма',
            ],
            'P_SERIES' => [
                'row_number' => 8,
                'pattern' => '[0-9]{4}',
                'name' => 'Паспорт серия',
            ],
            'P_NUMBER' => [
                'row_number' => 9,
                'pattern' => '[0-9]{6}',
                'name' => 'Паспорт номер',
            ],
            'P_DATE' => [
                'row_number' => 10,
                'pattern' => PATTERNS('DOT_DATE'),
                'name' => 'Паспорт дата выдачи',
            ],
            'P_DIV' => [
                'row_number' => 11,
                'pattern' => '[а-яА-ЯёЁ0-9 -\.\,№]{0,255}',
                'name' => 'Паспорт орган выдачи',
            ],
        ];

        $errors = [];
        $batches = [];
        foreach ($this->lines as $line) {
            // Если строка заканчивается на ;, то удаляем его
            $line = rtrim($line, self::CSV_SEPARATOR);

            $row = str_getcsv($line, self::CSV_SEPARATOR);

            $check_errors = $this->checkRow($row, $line);
            if (count($check_errors) > 0) {
                $errors = array_merge($errors, $check_errors);

                continue;
            }

            $batches[] = [
                'file_id' => $this->paymentFile->id,
                'last_name' => Str::upper($row[$this->ROW_KEYS['LAST_NAME']['row_number']]),
                'first_name' => Str::upper($row[$this->ROW_KEYS['FIRST_NAME']['row_number']]),
                'middle_name' => Str::upper($row[$this->ROW_KEYS['MIDDLE_NAME']['row_number']]),
                'd_rojd' => Carbon::make($row[$this->ROW_KEYS['DATE_ROJD']['row_number']])->format('Y-m-d'),
                'SNILS' => $row[$this->ROW_KEYS['SNILS']['row_number']],
                'account' => $row[$this->ROW_KEYS['ACCOUNT']['row_number']],
                'amount' => $row[$this->ROW_KEYS['AMOUNT']['row_number']],
                'p_series' => $row[$this->ROW_KEYS['P_SERIES']['row_number']],
                'p_number' => $row[$this->ROW_KEYS['P_NUMBER']['row_number']],
                'p_date' => Carbon::make($row[$this->ROW_KEYS['P_DATE']['row_number']])->format('Y-m-d'),
                'p_div' => $row[$this->ROW_KEYS['P_DIV']['row_number']],
            ];
        }

        if (count($errors) > 0) {
            $this->paymentFile->addErrors($errors);
        }

        if (! empty($batches)) {
            Recipient::insert($batches);
        }
    }

    public function checkRow(array $row, string $line): array
    {
        $errors = [];

        // Первое поле строки — порядковый номер, поэтому ожидаем на одно поле больше
        if (count($row) < count($this->ROW_KEYS) + 1) {
            $errors[] = 'Неверное количество полей в строке: '.$line;

            return $errors;
        }

        // Проверка полей
        foreach ($this->ROW_KEYS as $key) {
            if (! preg_match('/^'.$key['pattern'].'$/u', $row[$key['row_number']])) {
                $errors[] = 'Поле "'.$key['name'].'" не соответсвует формату в строке: '.$line;
                Log::driver('check')->info('Строка "'.clearString($row[$key['row_number']]).'" не соответсвует паттерну '.$key['pattern']);
            }
        }

        return $errors;
    }
}
