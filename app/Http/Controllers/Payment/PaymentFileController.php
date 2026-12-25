<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\Payment\PaymentFileStoreRequest;
use App\Jobs\Payment\ReadPaymentFileJob;
use App\Models\Administrate\Bank;
use App\Models\Base\UploadFile;
use App\Models\Payment\Event;
use App\Models\Payment\PaymentFile;
use Inertia\Inertia;

class PaymentFileController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->authorizeResource(PaymentFile::class);
    }

    public function index()
    {
        if(request()->ajax() and !request()->inertia())
            return PaymentFile::hasAccess()->getResource();

        return Inertia::render('payment/payment-files/index', [
            'files' => fn() => PaymentFile::hasAccess()->getResource(),
        ]);
    }

    public function create()
    {
        return Inertia::render('payment/payment-files/create', [
            'event' => fn() => Event::getResource(),                    // HACK убрать. на фронте заменить на popup
            'banks' => fn() => Bank::all()->toResourceCollection(),     // HACK убрать. на фронте заменить на popup
        ]);
    }

    public function store(PaymentFileStoreRequest $request)
    {
        $data = array_merge($request->validated(), [
            'division_id' => !user()->hasPermission('payment_worker')
                ? user()->getCurrentDivision()->id
                : $request->validated('division_id'),
        ]);

        foreach ($request->input('file_ids') as $uploadFileId) {
            $after = fn(PaymentFile $paymentFile) => new ReadPaymentFileJob($paymentFile);

            UploadFile::moveToModel($uploadFileId, PaymentFile::class, $data, [$after]);
        }

        return redirect()->route('payment.payment-files.index')->with('success', 'Запись успешно создана');
    }

    public function destroy(PaymentFile $paymentFile)
    {
        $paymentFile->delete();

        return redirect()->back()->with('success', 'Запись удалена');
    }
}
