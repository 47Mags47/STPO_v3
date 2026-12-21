<?php

namespace App\Writers\Payment;

use App\Classes\BankReportWriter;

class PochtaBankWriter extends BankReportWriter
{
    protected string $encoding = 'WINDOWS-1251';

    protected array $data = [
        'xml_prologue' => '<?xml version="1.0" encoding="windows-1251"?>'
    ];

    public function getFileName(int $in_raport_npp): string
    {
        return $this->event->in_date->format('Y') . '-ELVM-' . str_pad($this->npp, 5, '0', STR_PAD_LEFT) . '.xml';
    }
}
