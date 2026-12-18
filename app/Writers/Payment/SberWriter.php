<?php

namespace App\Writers\Payment;

use App\Classes\BankReportWriter;

class SberWriter extends BankReportWriter
{
    protected string $encoding = 'WINDOWS-1251';
    protected ?int $delimiter = 25000;

    protected array $data = [
        'xml_prologue' => '<?xml version="1.0" encoding="windows-1251"?>'
    ];


    public function getFileName(int $in_raport_npp): string
    {
        return 'f8615' . str_pad($this->npp, 3, '0', STR_PAD_LEFT) . '.xml';
    }
}
