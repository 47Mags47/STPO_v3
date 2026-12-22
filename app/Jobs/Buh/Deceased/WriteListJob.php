<?php

namespace App\Jobs\Buh\Deceased;

use App\Models\Administrate\Template;
use App\Models\Base\File;
use App\Models\Base\Notification;
use App\Models\Base\User;
use App\Models\Buh\Deceased\Report;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;

class WriteListJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public $backoff = 30;

    public $timeout = 300;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Report $report,
        public User $sender,
        public ?bool $notify = true
    ) {
        $this->onQueue('Deceased');
    }

    /**
     * Execute the job.
     */
    public function handle(): ?File
    {
        $template = Template::query()
            ->where('description', 'Список на перечисление АСП за умершего')
            ->first();

        if ($template === null) {
            if ($this->notify)
                Notification::createInfo('Ошибка при формировании списка: не найден файл шаблона', $this->sender);
            return null;
        }

        // Заполняем переменные
        $recipients = $this->report->recipients;
        $count      = $recipients->count();
        $totalSumm  = (float) $recipients->sum('summ');

        $resultFile = File::factory()->create([
            'disk' => 'temp',
            'path' => '',
            'origin_name' => 'Список.xlsx',
        ]);

        try {
            $spreadsheet = IOFactory::load($template->fullPath);
            $sheet = $spreadsheet->getActiveSheet();

            // Добавляем строки получателей
            if ($count > 1) {
                $sheet->insertNewRowBefore(4, $count - 1);

                for ($r = 4; $r <= 2 + $count; $r++) {
                    // переносим стиль строки данных на вставленные строки
                    $sheet->duplicateStyle($sheet->getStyle('A3:F3'), "A{$r}:F{$r}");
                    $sheet->getRowDimension($r)->setRowHeight(18);
                }
            }

            // Заполняем таблицу
            // Получатели
            foreach ($recipients->values() as $i => $recipient) {
                $r = 3 + $i;

                $sheet->getCell("A{$r}")->setValue($i + 1);
                $sheet->getCell("B{$r}")->setValueExplicit((string) $recipient->recipient_last_name, DataType::TYPE_STRING);
                $sheet->getCell("C{$r}")->setValueExplicit((string) $recipient->recipient_first_name, DataType::TYPE_STRING);
                $sheet->getCell("D{$r}")->setValueExplicit((string) $recipient->recipient_middle_name, DataType::TYPE_STRING);
                $sheet->getCell("E{$r}")->setValueExplicit((string) $recipient->account, DataType::TYPE_STRING);
                $sheet->getCell("F{$r}")->setValue((float) $recipient->summ);

                $sheet->getStyle("F{$r}")->getNumberFormat()->setFormatCode('#,##0.00');
            }

            $lastDataRow = 2 + $count;

            // Итого (в таблице)
            $totalRow = $lastDataRow + 1;
            $sheet->getCell("F{$totalRow}")->setValue($totalSumm);
            $sheet->getStyle("F{$totalRow}")->getNumberFormat()->setFormatCode('#,##0.00');

            // Итого (отдельные)

            $totalCountRow = $lastDataRow + 3; // Итого человек по списку
            $totalSummRow = $lastDataRow + 4; // Итого сумма

            $sheet->getCell("D{$totalCountRow}")->setValue($count);
            $sheet->getCell("D{$totalSummRow}")->setValue($totalSumm);

            $sheet->getStyle("D{$totalSummRow}")->getNumberFormat()->setFormatCode('#,##0.00');

            // Сохраняем
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save($resultFile->fullPath);

            $resultFile->setStatus('ok');
        } catch (\Throwable $th) {
            if ($this->notify)
                Notification::createInfo('Ошибка при формировании списка: ошибка формирования', $this->sender);
            return null;
        }

        // Отправляем оповещение пользователю
        if ($this->notify)
            Notification::createFileDownload($resultFile, $this->sender);

        return $resultFile;
    }
}
