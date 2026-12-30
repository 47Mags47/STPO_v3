<?php

namespace App\Jobs\Payment;

use App\Models\Payment\BankReport;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class WriteBankReportJob implements ShouldQueue
{
    use Queueable, Batchable;

    public function __construct(public BankReport $bankReport) {
        $this->onQueue('Payment');
    }

    public function handle(): void
    {
        $this->bankReport = $this->bankReport->fresh();

        $writer = new ($this->bankReport->bank->payment_template->writer)($this->bankReport);
        $writer->write();

        $this->bankReport->setStatus('ok');
    }
}
