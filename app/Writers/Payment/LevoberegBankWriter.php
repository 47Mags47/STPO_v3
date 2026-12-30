<?php

namespace App\Writers\Payment;

use App\Classes\BankReportWriter;

class LevoberegBankWriter extends BankReportWriter
{
    protected string $encoding = 'CP866';

    public function getFileName(int $in_raport_npp): string
    {
        return str_pad($this->npp, 8, '0', STR_PAD_LEFT) . '.s52';
    }
}
