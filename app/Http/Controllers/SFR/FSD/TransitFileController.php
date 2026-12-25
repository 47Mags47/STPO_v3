<?php

namespace App\Http\Controllers\SFR\FSD;

use App\Http\Controllers\Controller;
use App\Http\Requests\SFR\FSD\TransitFileStoreReqouest;
use App\Jobs\SFR\FSD\ReadTransitFileJob;
use App\Models\Base\UploadFile;
use App\Models\SFR\FSD\TransitFile;
use Inertia\Inertia;

class TransitFileController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(TransitFile::class);
    }

    public function index()
    {
        if(request()->ajax() and !request()->inertia())
            return TransitFile::getResource(sort: ['created_at' => 'desc']);

        return Inertia::render('sfr/fsd/transit-files/index', [
            'files' => fn() => TransitFile::getResource(sort: ['created_at' => 'desc']),
        ]);
    }

    public function create()
    {
        return Inertia::render('sfr/fsd/transit-files/create');
    }

    public function store(TransitFileStoreReqouest $request)
    {
        $after = fn(TransitFile $transitFile) => new ReadTransitFileJob($transitFile);
        UploadFile::moveToModel($request->input('file_id'), TransitFile::class, $request->validated(), [$after]);

        return redirect()->route('sfr.fsd.transit-files.index')->with('success', 'Запись успешно создана');
    }
}
