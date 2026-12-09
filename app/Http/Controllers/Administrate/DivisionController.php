<?php

namespace App\Http\Controllers\Administrate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Administrate\DivisionStoreRequest;
use App\Http\Requests\Administrate\DivisionUpdateRequest;
use App\Models\Administrate\Division;
use App\Models\Administrate\City;
use Inertia\Inertia;

class DivisionController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Division::class);
    }

    public function index()
    {
        $sort = ['city.name', 'name'];

        if(request()->ajax() and !request()->inertia())
            return Division::getResource(sort: $sort);

        return Inertia::render('administrate/divisions/index', [
            'divisions' => fn() => Division::getResource(sort: $sort),
        ]);
    }

    public function create()
    {
        return Inertia::render('administrate/divisions/create', [
            'cities' => fn() => City::getResource()
        ]);
    }

    public function store(DivisionStoreRequest $request)
    {
        Division::create($request->validated());

        return redirect()->route('administrate.divisions.index')->with('success', 'Запись успешно создана');
    }

    public function edit(Division $division)
    {
        return Inertia::render('administrate/divisions/edit', [
            'division' => fn() => $division->toResource(),
            'cities'   => fn() => City::getResource()
        ]);
    }

    public function update(DivisionUpdateRequest $request, Division $division)
    {
        $division->update($request->validated());

        return redirect()->route('administrate.divisions.index')->with('success', 'Запись успешно обновлена');
    }

    public function destroy(Division $division) {
        $division->delete();

        return redirect()->back()->with('success', 'Запись удалена');
    }
}
