<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\BankContractStoreRequest;
use App\Http\Requests\Payment\BankContractUpdateRequest;
use App\Models\Payment\BankContract;
use Inertia\Inertia;

class BankContractController extends Controller
{
    public function index()
    {
        if(request()->ajax() and !request()->inertia())
            return BankContract::getResource();

        return Inertia::render('payment/bank-contracts/index', [
            'bank_contracts' => fn() => BankContract::getResource()
        ]);
    }

    public function create()
    {
        return Inertia::render('payment/bank-contracts/create');
    }

    public function store(BankContractStoreRequest $request)
    {
        BankContract::create($request->validated());

        return redirect()->route('payment.bank-contracts.index')->with('success', 'Запись успешно создана');
    }

    public function edit(BankContract $bankContract)
    {
        return Inertia::render('payment/bank-contracts/edit', [
            'bank_contract' => fn() => $bankContract->toResource()
        ]);
    }

    public function update(BankContractUpdateRequest $request, BankContract $bankContract)
    {
        $bankContract->update($request->validated());

        return redirect()->route('payment.bank-contracts.index')->with('success', 'Запись обновлена создана');
    }

    public function destroy(BankContract $bankContract)
    {
        $bankContract->delete();

        return redirect()->route('payment.bank-contracts.index')->with('success', 'Запись удалена');
    }
}
