<?php

namespace App\Http\Controllers\SFR\FSD;

use App\Http\Controllers\Controller;
use App\Jobs\SFR\FSD\WriteResultFileJob;
use App\Models\Base\File;
use App\Models\Base\FileStatus;
use App\Models\SFR\FSD\ResultFile;
use App\Models\SFR\FSD\SFRFile;
use Inertia\Inertia;

class ResultFileController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(ResultFile::class);
    }

    public function index(SFRFile $SFRFile)
    {
        if(request()->ajax() and !request()->inertia())
            return $SFRFile->resultFiles()->getResource();

        return Inertia::render('sfr/fsd/result-files/index', [
            'SFRFile' => fn() => $SFRFile->toResource(),
            'files' => fn() => $SFRFile->resultFiles()->getResource()
        ]);
    }

    public function store(SFRFile $SFRFile)
    {
        $resultFile = File::createAndLinkToChild(ResultFile::class, [
            'sfr_file_id'   => $SFRFile->id,
            'status_id'     => FileStatus::byCode('creating')->id,
            'origin_name'   => $SFRFile->origin_name
        ]);

        WriteResultFileJob::dispatch($resultFile);

        return redirect()->route('sfr.fsd.result-files.index', ['SFRFile' => $SFRFile])->with('success', 'Формирование файла запущено');
    }

    public function show(SFRFile $SFRFile, ResultFile $resultFile)
    {
        return $resultFile->download();
    }
}
