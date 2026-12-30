<?php

namespace App\Jobs\Buh\Deceased;

use App\Models\Base\File;
use App\Models\Base\Notification;
use App\Models\Base\User;
use App\Models\Buh\Deceased\Report;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class WriteBankFileJob implements ShouldQueue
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
        $recipients = $this->report->recipients;

        if ($recipients->isEmpty()) {
            if ($this->notify)
                Notification::createInfo('Ошибка при формировании файла: нет получателей', $this->sender);

            return null;
        }

        // Создаем итоговый файл
        $resultFile = File::factory()->create([
            'disk' => 'temp',
            'path' => '',
            'origin_name' => 'Реестр.csv',
        ]);

        try {
            $handle = fopen($resultFile->fullPath, 'w');

            foreach ($recipients as $recipient) {
                fputcsv($handle, array_map(
                    fn($v) => mb_convert_encoding($v, 'windows-1251', 'UTF-8'),
                    [
                        (string) $recipient->account,
                        (string) $recipient->famaly_member_last_name,
                        (string) $recipient->famaly_member_first_name,
                        (string) $recipient->famaly_member_middle_name,
                        number_format((float) $recipient->summ, 2, '.', ''),
                    ]
                ), ';');
            }

            fclose($handle);

            $resultFile->setStatus('ok');
        } catch (\Throwable $e) {
            if ($this->notify)
                Notification::createInfo('Ошибка при формировании списка в банк: ошибка формирования', $this->sender);
            return null;
        }

        // Отправляем оповещение пользователю
        if ($this->notify)
            Notification::createFileDownload($resultFile, $this->sender);

        return $resultFile;
    }
}
