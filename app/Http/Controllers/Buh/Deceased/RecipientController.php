<?php

namespace App\Http\Controllers\Buh\Deceased;

use App\Http\Controllers\Controller;
use App\Http\Requests\Buh\Deceased\RecipientStoreRequest;
use App\Http\Requests\Buh\Deceased\RecipientUpdateRequest;
use App\Models\Buh\Deceased\Recipient;
use App\Models\Buh\Deceased\Report;
use Inertia\Inertia;

class RecipientController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Report::class);
    }

    public function index(Report $report)
    {
        if(request()->ajax() and !request()->inertia())
            return $report->recipients()->getResource();

        return Inertia::render('buh/deceased/recipients/index', [
            'report' => fn() => $report->toResource(),
            'recipients' => fn() => $report->recipients()->getResource(),
        ]);
    }

    public function create(Report $report)
    {
        return Inertia::render('buh/deceased/recipients/create', [
            'report' => $report->toResource(),
        ]);
    }

    public function store(RecipientStoreRequest $request, Report $report)
    {
        $data = $request->validated();

        if (!request()->input('is_recipient')) {
            $data['recipient_last_name'] = $request->input('famaly_member_last_name');
            $data['recipient_first_name'] = $request->input('famaly_member_first_name');
            $data['recipient_middle_name'] = $request->input('famaly_member_middle_name');
        }

        Recipient::create(array_merge($data, [
            'report_id'  => $report->id
        ]));

        return redirect()->route('buh.deceased.recipients.index', ['report' => $report->id])
            ->with('success', 'Запись успешно создана');
    }

    public function edit(Report $report, Recipient $recipient)
    {
        return Inertia::render('buh/deceased/recipients/edit', [
            'report' => $report->toResource(),
            'recipient' => $recipient->toResource(),
        ]);
    }

    public function update(RecipientUpdateRequest $request, Report $report, Recipient $recipient)
    {
        $data = $request->validated();

        if (!request()->input('is_recipient')) {
            $data['recipient_last_name'] = $request->input('famaly_member_last_name');
            $data['recipient_first_name'] = $request->input('famaly_member_first_name');
            $data['recipient_middle_name'] = $request->input('famaly_member_middle_name');
        }

        $recipient->update(array_merge($data, [
            'report_id'  => $report->id
        ]));

        return redirect()->route('buh.deceased.recipients.index', ['report' => $report->id])
            ->with('success', 'Запись успешно обновлена');
    }

    public function destroy(Report $report, Recipient $recipient){
        $recipient->delete();

        return redirect()->back()->with('success', 'Запись удалена');
    }
}
