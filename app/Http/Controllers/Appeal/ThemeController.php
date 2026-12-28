<?php

namespace App\Http\Controllers\Appeal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Appeal\ThemeStoreRequest;
use App\Http\Requests\Appeal\ThemeUpdateRequest;
use App\Models\Appeal\Theme;
use App\Models\Appeal\ThemeGroup;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Inertia\Inertia;

class ThemeController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->authorizeResource(Theme::class);
    }

    public function index()
    {
        if(request()->ajax() and !request()->inertia())
            return Theme::getResource(sort: ['group.name', 'name']);

        return Inertia::render('appeal/themes/index', [
            'themes' => fn() => Theme::getResource(sort: ['group.name', 'name']),
        ]);
    }

    public function create()
    {
        return Inertia::render('appeal/themes/create', [
            'groups' => fn() => ThemeGroup::getResource(),
        ]);
    }

    public function store(ThemeStoreRequest $request)
    {
        $theme = Theme::create($request->validated());

        if($theme->is_default)
            Theme::where('id', '<>', $theme->id)->update(['is_default' => false]);

        return redirect()->route('appeal.themes.index')->with('success', 'Запись успешно создана');
    }

    public function edit(Theme $theme)
    {
        return Inertia::render('appeal/themes/edit', [
            'groups' => fn() => ThemeGroup::getResource(),
            'theme' => fn() => $theme->toResource(),
        ]);
    }

    public function update(ThemeUpdateRequest $request, Theme $theme)
    {
        $theme->update($request->validated());

        if($theme->is_default)
            Theme::where('id', '<>', $theme->id)->update(['is_default' => false]);

        return redirect()->route('appeal.themes.index')->with('success', 'Запись успешно обновлена');
    }

    public function destroy(Theme $theme)
    {
        if($theme->is_default)
            return redirect()->back()->with('error', 'Нельзя удалить тему по умолчанию');

        $theme->delete();

        return redirect()->back()->with('success', 'Запись удалена');
    }
}
