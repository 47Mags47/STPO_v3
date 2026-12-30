<?php

namespace App\Http\Controllers\SFR\FSD;

use App\Http\Controllers\Controller;
use App\Http\Requests\SFR\FSD\SFRPaymentCategoryStoreRequest;
use App\Http\Requests\SFR\FSD\SFRPaymentCategoryUpdateRequest;
use App\Models\SFR\FSD\SFRPaymentCategory;
use Inertia\Inertia;

class SFRPaymentCategoryController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(SFRPaymentCategory::class, 'sfr_payment_category');
    }

    public function index()
    {
        if(request()->ajax() and !request()->inertia())
            return SFRPaymentCategory::getResource();

        return Inertia::render('sfr/fsd/sfr-payment-categories/index', [
            'categories' => fn() => SFRPaymentCategory::getResource()
        ]);
    }

    public function create()
    {
        return Inertia::render('sfr/fsd/sfr-payment-categories/create');
    }

    public function store(SFRPaymentCategoryStoreRequest $request)
    {
        SFRPaymentCategory::create($request->validated());

        return redirect()->route('sfr.fsd.sfr-payment-categories.index')->with('success', 'Запись успешно создана');
    }

    public function edit(SFRPaymentCategory $sfrPaymentCategory)
    {
        return Inertia::render('sfr/fsd/sfr-payment-categories/edit', [
            'category' => fn() => $sfrPaymentCategory->toResource()
        ]);
    }

    public function update(SFRPaymentCategoryUpdateRequest $request, SFRPaymentCategory $sfrPaymentCategory)
    {
        $sfrPaymentCategory->update($request->validated());

        return redirect()->route('sfr.fsd.sfr-payment-categories.index')->with('success', 'Запись успешно обновлена');
    }

    public function destroy(SFRPaymentCategory $sfrPaymentCategory)
    {
        if($sfrPaymentCategory->aspPaymentCategories()->exists())
            return redirect()->back()->with('error', 'Запись не может быть удалена, так как есть связанные категории АСП');

        $sfrPaymentCategory->delete();

        return redirect()->back()->with('success', 'Запись удалена');
    }
}
