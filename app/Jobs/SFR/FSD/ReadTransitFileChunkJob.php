<?php

namespace App\Jobs\SFR\FSD;

use App\Models\SFR\FSD\TransitCategory;
use App\Models\SFR\FSD\TransitFile;
use App\Models\SFR\FSD\TransitRecipient;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;

class ReadTransitFileChunkJob implements ShouldQueue
{
    use Batchable, Queueable;

    public $tries = 3;

    public $backoff = 30;

    public $timeout = 300;

    const CSV_SEPARATOR = ';';

    public function __construct(
        private TransitFile $transitFile,
        private int $offset,
        private int $rowCount,
    ) {
        $this->onQueue('SFR-FSD');
    }

    public function handle(): void
    {
        // Список существующих категорий проезда (для проверки внешнего ключа)
        $categories = TransitCategory::query()
            ->whereNotNull('wp_category_id')
            ->pluck('wp_category_id');

        $fromFileCursor = openFile($this->transitFile);

        fseek($fromFileCursor, $this->offset);

        $errors = [];
        $recipients = [];
        $linesRead = 0;
        while ($linesRead < $this->rowCount && ($rawLine = fgets($fromFileCursor)) !== false) {
            $linesRead++;

            // Проверка кодировки документа
            $converted = @mb_convert_encoding($rawLine, 'UTF-8', 'CP-866');
            if ($converted === false) {
                $errors[] = 'Ошибка конвертации: '.trim($rawLine);

                continue;
            }

            $line = trim($converted);

            // Пропускаем пустые строки
            if ($line === '') {
                continue;
            }

            // Проверяем формат строки
            if (! $this->checkValidLine($line)) {
                $errors[] = 'Строка "'.$line.'" не соответствует формату';

                continue;
            }

            $row = str_getcsv($line, self::CSV_SEPARATOR);
            $wpCategoryId = (int) $row[3];

            // Проверяем категорию проезда
            if (! $categories->contains($wpCategoryId)) {
                $errors[] = 'Не найдена категория проезда "'.$wpCategoryId.'" в строке: '.$line;

                continue;
            }

            $recipient = $this->getRecipient($row, $line, $wpCategoryId);
            $recipients[$recipient['hash']] = $recipient;
        }

        fclose($fromFileCursor);

        // Убираем дубликаты, которые уже есть в БД
        if (! empty($recipients)) {
            $duplicateHashes = TransitRecipient::query()
                ->whereIn('hash', array_keys($recipients))
                ->pluck('hash');

            foreach ($duplicateHashes as $hash) {
                unset($recipients[$hash]);
            }
        }

        // Пишем ошибки
        if (! empty($errors)) {
            $this->transitFile->addErrors($errors);
        }

        // Очищаем вспомогательное поле
        $recipients = array_map(function (array $recipient) {
            unset($recipient['line']);

            return $recipient;
        }, $recipients);

        // Вставляем записи (insertOrIgnore — hash уникален и чанки работают параллельно)
        if (! empty($recipients)) {
            TransitRecipient::insertOrIgnore(array_values($recipients));
        }
    }

    private function checkValidLine(string $line): bool
    {
        // Строка вида: SNILS;TIMESTAMP;TIMESTAMP;CATEGORY;
        $linePattern = implode(
            '\\'.self::CSV_SEPARATOR,
            [
                '[0-9]{1,11}',
                str_replace(['/', '\\'], '', PATTERNS('TIMESTAMP')),
                str_replace(['/', '\\'], '', PATTERNS('TIMESTAMP')),
                '[0-9]{1,2}',
            ]
        );

        return (bool) preg_match('/^'.$linePattern.'\;$/', $line);
    }

    private function getRecipient(array $row, string $line, int $wpCategoryId): array
    {
        $snils = str_pad($row[0], 11, '0', STR_PAD_LEFT);
        $snils = $snils[0].$snils[1].$snils[2].'-'.$snils[3].$snils[4].$snils[5].'-'.$snils[6].$snils[7].$snils[8].' '.$snils[9].$snils[10];

        $dateStart = Carbon::createFromTimestamp((int) $row[1] + 8 * 60 * 60, config('app.timezone', null))->startOfDay();
        $dateEnd = Carbon::createFromTimestamp((int) $row[2] + 8 * 60 * 60, config('app.timezone', null))->startOfDay();

        $hash = hash('sha256', implode('|', [
            $snils,
            $dateStart->format('Y-m-d'),
            $dateEnd->format('Y-m-d'),
            $wpCategoryId,
        ]));

        return [
            'SNILS' => $snils,
            'date_start' => $dateStart->format('Y-m-d'),
            'date_end' => $dateEnd->format('Y-m-d'),
            'wp_category_id' => $wpCategoryId,
            'file_id' => $this->transitFile->id,
            'hash' => $hash,
            'line' => $line,
        ];
    }
}
