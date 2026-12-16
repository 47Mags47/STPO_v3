<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\BankReportStoreRequest;
use App\Jobs\Payment\WriteBankReportJob;
use App\Models\Administrate\Bank;
use App\Models\Base\File;
use App\Models\Base\Notification;
use App\Models\Base\NotificationType;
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

        $this->generateBankReport($event, $bank);

        return redirect()->route('payment.bank-reports.index', ['event' => $event->id])->with('success', 'Запущено формирование файла');
    }

    public function destroy(Event $event, BankReport $bankReport)
    {
        $bankReport->delete();

        return redirect()->route('payment.bank-reports.index', ['event' => $event])->with('success', 'Запись удалена');
    }

    public function reform(BankReport $bankReport)
    {
        $bank  = $bankReport->bank;
        $event = $bankReport->event;

        // Удаляем старый отчёт вместе с файлом
        $bankReport->delete();

        // Формируем новый отчёт для того же банка и события
        $this->generateBankReport($event, $bank);

        return redirect()->route('payment.bank-reports.index', ['event' => $event->id])
            ->with('success', 'Запущено переформирование отчёта');
    }

    /**
     * Создаёт отчёт и запускает его формирование,
     * по завершению уведомляя инициатора.
     */
    protected function generateBankReport(Event $event, Bank $bank): BankReport
    {
        $bankReport = File::createAndLinkToChild(BankReport::class, [
            'bank_id'     => $bank->id,
            'event_id'    => $event->id,
            'origin_name' => $bank->name . '.zip',
        ]);

        $userId   = user()->id;
        $fileId   = $bankReport->file_id;
        $fileName = $bankReport->origin_name;

        // Цепочка: сначала формирование отчёта, затем уведомление инициатора
        WriteBankReportJob::withChain([
            function () use ($userId, $fileId, $fileName) {
                Notification::factory()->create([
                    'recipient_id' => $userId,
                    'type_id'      => NotificationType::byCode('file')->id,
                    'message'      => '',
                    'is_readed'    => false,
                    'context'      => [
                        'file_id'   => $fileId,
                        'file_name' => $fileName,
                    ],
                ]);
            },
        ])->dispatch($bankReport);

        return $bankReport;
    }
}
