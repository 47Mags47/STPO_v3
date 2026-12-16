<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\BankReportStoreRequest;
use App\Jobs\Payment\WriteBankReportJob;
use App\Models\Administrate\Bank;
use App\Models\Base\File;
use App\Models\Payment\BankReport;
use App\Models\Payment\Event;
use Inertia\Inertia;

class BankReportController extends Controller
{
    public function index(Event $event)
    {
        return Inertia::render('payment/bank-reports/index', [
            'files' => fn() => $event->bankReports()->getResource(),
            'event' => fn() => $event->toResource(),
        ]);
    }

    public function create(Event $event)
    {
        return Inertia::render('payment/bank-reports/create', [
            'event' => fn() => $event->toResource(),
        ]);
    }

    public function store(BankReportStoreRequest $request, Event $event)
    {
        $bank = Bank::findOrFail($request->validated('bank_id'));

        $bankReport = File::createAndLinkToChild(BankReport::class, [
            'bank_id' => $bank->id,
            'event_id' => $event->id,
            'origin_name' => $bank->name . '.zip',
        ]);

        WriteBankReportJob::dispatch($bankReport);

        return redirect()->route('payment.bank-reports.index', ['event' => $event->id])->with('success', 'Запущено формирование файла');
    }

    public function destroy(Event $event, BankReport $bankReport)
    {
        $bankReport->delete();

        return redirect()->route('payment.bank-reports.index', ['event' => $event])->with('success', 'Запись удалена');
    }
}
