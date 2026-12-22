<?php

namespace App\Jobs\Buh\Deceased;

use App\Models\Base\File;
use App\Models\Base\Notification;
use App\Models\Base\User;
use App\Models\Buh\Deceased\Report;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use ZipArchive;

class WriteArhiveJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Report $report, public User $sender)
    {
        $this->onQueue('Deceased');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Получаем файлы
        $files = collect([
            (new WriteRasporJob($this->report, $this->sender,  false))->handle(),
            (new WriteListJob($this->report, $this->sender,  false))->handle(),
            (new WriteBankFileJob($this->report, $this->sender, false))->handle(),
        ]);

        $failed = $files->filter(fn ($file) => $file === null);

        // Проверяем, что все файлы сформировались
        if ($failed->isNotEmpty()) {
            Notification::createInfo(
                'Ошибка при формировании выплаты: не удалось создать файлы',
                $this->sender
            );
            return;
        }

        // Создаем итоговый файл
        $resultFile = File::factory()->create([
            'disk' => 'temp',
            'path' => '',
            'origin_name' => $this->report->name . ' (' . $this->report->created_at->format('d.m.Y H:i') . ').zip',
        ]);

        try {
            $zip = new ZipArchive();

            if ($zip->open($resultFile->fullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                Notification::createInfo('Ошибка при формировании выплаты: не удалось создать архив', $this->sender);
                return;
            }

            foreach ($files as $file) {
                $zip->addFile($file->fullPath, $file->origin_name);
            }

            $zip->close();

            $resultFile->setStatus('ok');
        } catch (\Throwable $th) {
            Notification::createInfo('Ошибка при формировании выплаты: ошибка формирования архива', $this->sender);
            return;
        }

        // Отправляем оповещение пользователю
        Notification::createFileDownload($resultFile, $this->sender);
    }
}
