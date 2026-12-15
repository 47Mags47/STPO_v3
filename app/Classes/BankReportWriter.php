<?php

namespace App\Classes;

use App\Models\Administrate\Bank;
use App\Models\Administrate\Law;
use App\Models\Administrate\Payment;
use App\Models\Administrate\Template;
use App\Models\Base\Config;
use App\Models\Base\File;
use App\Models\Payment\BankContract;
use App\Models\Payment\BankReport;
use App\Models\Payment\BankReportFile;
use App\Models\Payment\Event;
use App\Models\Payment\Recipient;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\LazyCollection;
use ZipArchive;

class BankReportWriter extends FileWriter
{
    protected string $template_type = 'blade';

    protected ?int $delimiter = null;

    protected BankReport $report;
    protected Bank $bank;
    protected BankContract $contract;
    protected Event $event;
    protected Payment $payment;
    protected Law $law;
    protected Template $template;
    protected array $data = [];
    protected array $files = [];
    protected int $npp;
    protected array $config = [];

    protected LazyCollection|Collection $recipientChunks;

    public function __construct(BankReport $bankReport)
    {
        parent::__construct();

        $this->config = Config::array('payments');

        // Перезагружаем отчет со всеми данными
        $this->report = BankReport::whereKey($bankReport->id)
            ->with([
                'bank',
                'bank.payment_template',
                'bank.payment_contract',
                'event',
                'event.payment',
                'event.payment.law'
            ])
            ->get()
            ->first();

        // Устанавливаем переменные
        $this->bank         = $this->report->bank;
        $this->contract     = $this->report->bank->payment_contract;
        $this->event        = $this->report->event;
        $this->payment      = $this->report->event->payment;
        $this->law          = $this->report->event->payment->law;
        $this->template     = $this->report->bank->payment_template;

        $this->recipientChunks = Recipient::query()
            ->whereHas(
                'paymentFile',
                fn($paymentFileQuery) =>
                $paymentFileQuery
                    ->where('bank_id', $this->bank->id)
                    ->where('event_id', $this->event->id)
            )
            ->lazy(1000);

        $this->recipientChunks = $this->delimiter !== null
            ? $this->recipientChunks->chunk($this->delimiter)
            : collect([$this->recipientChunks]);

        $this->data = [
            'bank'          => $this->bank,
            'contract'      => $this->contract,
            'event'         => $this->event,
            'report'        => $this->report,
            'payment'       => $this->payment,
            'law'           => $this->law,
            'config'        => $this->config,
        ];
    }

    public function getFileNPP(): int
    {
        return BankReportFile::query()
            ->whereHas('report', fn($query) => $query->where('bank_id', $this->bank->id)->where('event_id', $this->event->id))
            ->whereHas('report.event', fn($query) => $query->whereBetween('in_date', [$this->event->in_date->startOfYear(), $this->event->in_date->endOfYear()]))
            ->max('npp') + 1;
    }

    public function write(): bool
    {
        $zip = new ZipArchive();
        $zip->open($this->report->fullPath, ZipArchive::CREATE);

        foreach ($this->recipientChunks as $in_report_npp => $recipients) {
            $npp = $this->getFileNPP();
            $this->npp = $npp;

            $file = File::createAndLinkToChild(BankReportFile::class, [
                'report_id'     => $this->report->id,
                'npp'           => $npp,
                'origin_name'   => $this->getFileName($in_report_npp + 1)
            ]);
            $this->files[] = $file;

            $data = array_merge($this->data, [
                'recipients'    => $recipients,
                'npp'           => $file->npp,
            ]);

            $this->writeFileContent($file, $data);
        }

        // // HACK прописать в job генерацию файла. по завершению пихать в архив
        // // HACK добавить удаление временных файлов после операции

        foreach ($this->files as $file) {
            $zip->addFile($file->fullPath, $file->origin_name);
        }

        $flag = $zip->close();
        return $flag;
    }

    public function writeFileContent(FileModel $file, array $data): void
    {
        $file_content = 'empty';
        $template_content = $this->template->getContent();
        $file_content = Blade::render($template_content, $data, true);
        $file_content = $this->afterTemplateRender($file_content, $data);
        $file_content = mb_convert_encoding($file_content, $this->encoding, 'UTF-8');
        $file->write($file_content);
    }

    public function getFileName(int $in_report_npp): string
    {
        // HACK сделать разбивку на имя файла и расширение
        return $this->fileName . '_' . $in_report_npp;
    }

    public function afterTemplateRender(string $content, array $data): string
    {
        return $content;
    }
}
