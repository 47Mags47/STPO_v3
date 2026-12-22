<?php

namespace App\Http\Controllers\Buh\Deceased;

use App\Http\Controllers\Controller;
use App\Http\Requests\Buh\Deceased\ReportStoreRequest;
use App\Jobs\Buh\Deceased\WriteRasporJob;
use App\Models\Buh\Deceased\Report;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index() {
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
        WriteRasporJob::dispatch($report, user());

        return redirect()->route('buh.deceased.reports.index')->with('success', 'Запущено формирование документов');
    }

    public function destroy(Report $report){
        $report->delete();

        return redirect()->back()->with('success', 'Запись удалена');
    }
}
