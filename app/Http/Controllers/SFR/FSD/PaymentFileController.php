<?php

namespace App\Http\Controllers\SFR\FSD;

use App\Http\Controllers\Controller;
use App\Http\Requests\SFR\FSD\PaymentFileStoreRequest;
use App\Jobs\SFR\FSD\ReadPaymentFileJob;
use App\Models\Base\UploadFile;
use App\Models\SFR\FSD\PaymentFile;
use Inertia\Inertia;

class PaymentFileController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(PaymentFile::class, 'payment_file');
    }

    public function index()
    {
        return Inertia::render('sfr/fsd/payment-files/index', [
            'files' => fn() => PaymentFile::getResource(['in_date' => 'desc', 'file_id' => 'asc'])
        ]);
    }

    public function create()
    {
        return Inertia::render('sfr/fsd/payment-files/create');
    }

    public function store(PaymentFileStoreRequest $request)
    {
        foreach ($request->input('file_ids') as $uploadFileId) {
            $data = array_merge($request->validated(), [
                'division_id' => user()->getCurrentDivision()?->id
            ]);

            $after = fn(PaymentFile $paymentFile) => new ReadPaymentFileJob($paymentFile->id);

            UploadFile::moveToModel($uploadFileId, PaymentFile::class, $data, [$after]);
        }

        return redirect()->route('sfr.fsd.payment-files.index')->with('success', 'Запись успешно создана');
    }

    public function destroy(PaymentFile $paymentFile)
    {
        $paymentFile->delete();

        return redirect()->back()->with('success', 'Запись удалена');
    }
}
