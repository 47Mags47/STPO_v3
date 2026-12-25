<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Jobs\Payment\WriteBankReportArchiveJob;
use App\Models\Base\File;
use App\Models\Base\FileStatus;
use App\Models\Payment\BankReportArchive;
use App\Models\Payment\Event;

class BankReportArchiveController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(BankReportArchive::class);
    }

    public function store(Event $event)
    {
        $archive = File::createAndLinkToChild(BankReportArchive::class, [
            'event_id'    => $event->id,
            'status_id'   => FileStatus::byCode('creating')->id,
            'origin_name' => 'Отчёты в банки от ' . $event->in_date->format('d.m.Y') . '.zip',
        ]);

        WriteBankReportArchiveJob::dispatch($archive, user());

        return redirect()->route('payment.bank-reports.index', ['event' => $event->id])->with('success', 'Запущено формирование файла');
    }
}
