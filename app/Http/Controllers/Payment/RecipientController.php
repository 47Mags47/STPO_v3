<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Payment\PaymentFile;
use Inertia\Inertia;

class RecipientController extends Controller
{
    public function index(PaymentFile $paymentFile)
    {
        return Inertia::render('payment/recipients/index', [
            'recipients' => fn() => $paymentFile->recipients()->getResource(sort: ['last_name', 'first_name', 'middle_name'])
        ]);
    }
}
