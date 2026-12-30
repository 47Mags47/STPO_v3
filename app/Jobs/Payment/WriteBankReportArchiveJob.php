<?php

namespace App\Jobs\Payment;

use App\Models\Base\File;
use App\Models\Base\Notification;
use App\Models\Base\User;
use App\Models\Payment\BankReport;
use App\Models\Payment\BankReportArchive;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Bus;
use ZipArchive;

/**
 * Формирование архива со всеми отчётами события в банки.
 *
 * На старте переформирует все отчёты события, затем собирает единый архив.
 */
class WriteBankReportArchiveJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public BankReportArchive $archive, public User $sender)
    {
        $this->onQueue('Payment');
    }

    public function handle(): void
    {
        $this->archive = $this->archive->fresh();

        $archive = $this->archive;
        $event = $this->archive->event;

        // Заполняем переменные
        $banks = $event->paymentFiles()->with('bank')->get()->pluck('bank')->unique();

        // Удаляем существующие отчеты
        $event->bankReports()->delete();

        // Переформировываем все отчёты
        $reportGenerateJobs = [];
        foreach ($banks as $bank) {
            $report = File::createAndLinkToChild(BankReport::class, [
                'bank_id'     => $bank->id,
                'event_id'    => $event->id,
                'origin_name' => $bank->name . '.zip',
            ]);

            $reportGenerateJobs[] = new WriteBankReportJob($report);
        }

        $sender = $this->sender;
        Bus::batch($reportGenerateJobs)
            ->then(function () use ($archive, $event, $sender) {
                try {
                    $zip = new ZipArchive();
                    $zip->open($archive->fullPath, ZipArchive::CREATE);

                    foreach ($event->bankReports as $bankReport) {
                        $zip->addFile($bankReport->fullPath, $bankReport->origin_name);
                    }

                    $zip->close();


                    Notification::createFileDownload($archive, $sender);
                } catch (\Throwable $th) {
                    $archive->addError('При формировании массива произошла ошибка');
                }

                $archive->setStatus('ok');
            })
            ->onQueue('Payment')
            ->dispatch();
    }
}
