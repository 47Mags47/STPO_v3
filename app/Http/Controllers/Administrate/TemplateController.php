<?php

namespace App\Http\Controllers\Administrate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Administrate\TemplateStoreRequest;
use App\Http\Requests\Administrate\TemplateUpdateRequest;
use App\Models\Administrate\Template;
use App\Models\Base\UploadFile;
use Inertia\Inertia;

class TemplateController extends Controller
{
    public function index()
    {
        if(request()->ajax() and !request()->inertia())
            return Template::getResource();

        return Inertia::render('administrate/templates/index', [
            'templates' => Template::getResource(),
        ]);
    }

    public function create()
    {
        return Inertia::render('administrate/templates/create');
    }

    public function store(TemplateStoreRequest $request)
    {
        UploadFile::moveToModel($request->input('file_id'), Template::class, $request->validated());

        return redirect()->route('administrate.templates.index')->with('success', 'Запись успешно создана');
    }

    public function edit(Template $template)
    {
        return Inertia::render('administrate/templates/edit', [
            'template' => fn() => $template->toResource(),
        ]);
    }

    public function update(TemplateUpdateRequest $request, Template $template)
    {
        if ($request->filled('file_id'))
            UploadFile::changeToModel($request->input('file_id'), $template, $request->validated());
        else {
            $validated = $request->validated();
            unset($validated['file_id']);
            $template->update($validated);
        }

        return redirect()->route('administrate.templates.index')->with('success', 'Запись успешно обновлена');
    }

    public function destroy(Template $template)
    {
        $template->delete();

        return redirect()->route('administrate.templates.index')->with('success', 'Запись удалена');
    }
}
