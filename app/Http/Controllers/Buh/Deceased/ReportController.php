<?php

namespace App\Http\Controllers\Buh\Deceased;

use App\Http\Controllers\Controller;
use App\Http\Requests\Buh\Deceased\ReportStoreRequest;
use App\Jobs\Buh\Deceased\WriteArhiveJob;
use App\Models\Buh\Deceased\Report;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Report::class);
    }

    public function index() {
        if(request()->ajax() and !request()->inertia())
            return Report::getResource();

        return Inertia::render('buh/deceased/reports/index', [
            'reports' => fn() => Report::getResource(),
        ]);
    }

    public function create() {
        return Inertia::render('buh/deceased/reports/create');
    }

    public function store(ReportStoreRequest $request){
        Report::create($request->validated());

        return redirect()->route('buh.deceased.reports.index')->with('success', 'Запись успешно создана');
    }

    public function show(Report $report) {
        WriteArhiveJob::dispatch($report, user());

        return redirect()->route('buh.deceased.reports.index')->with('success', 'Запущено формирование документов');
    }

    public function destroy(Report $report){
        $report->delete();

        return redirect()->back()->with('success', 'Запись удалена');
    }
}
