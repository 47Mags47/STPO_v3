<?php

namespace App\Http\Controllers\SFR\FSD;

use App\Http\Controllers\Controller;
use App\Http\Requests\SFR\FSD\TransitEquivalentStoreRequest;
use App\Models\SFR\FSD\TransitCategory;
use App\Models\SFR\FSD\TransitEquivalent;
use Illuminate\Support\Carbon;
use Inertia\Inertia;

class TransitEquivalentController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(TransitEquivalent::class);
    }

    // HACK добавить изменение эквивалентов по проезду
    // HACK добавить удаление эквивалентов по проезду
    public function index()
    {
        if(request()->ajax() and !request()->inertia())
            return TransitEquivalent::getResource(sort: ['date_start' => 'desc', 'date_end']);

        return Inertia::render('sfr/fsd/transit-equivalents/index', [
            'equivalents' => fn() => TransitEquivalent::getResource(sort: ['date_start' => 'desc', 'date_end']),
        ]);
    }

    public function create()
    {
        return Inertia::render('sfr/fsd/transit-equivalents/create', [
            'categories' => fn() => TransitCategory::getResource(),
        ]);
    }

    public function store(TransitEquivalentStoreRequest $request)
    {
        TransitEquivalent::where('category_id', $request->validated('category_id'))
            ->update(['date_end' => Carbon::make($request->validated('date_start'))->subDays(1)]);

        TransitEquivalent::create($request->validated());

        return redirect()->route('sfr.fsd.transit-equivalents.index')->with('success', 'Запись успешно создана');
    }
}
