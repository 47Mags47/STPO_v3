<?php

namespace App\Jobs\SFR\FSD;

use App\Models\SFR\FSD\SFRFile;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Carbon;

class ReadSFRFileJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public $backoff = 30;

    public $timeout = 300;

    public function __construct(public SFRFile $sfrFile)
    {
        $this->onQueue('SFR-FSD');
    }

    public function middleware(): array
    {
        return [
            (new WithoutOverlapping('file:'.$this->sfrFile->file_id))
                ->expireAfter(600)
                ->shared(),
        ];
    }

    public function handle(): void
    {
        $this->sfrFile->setStatus('reading');

        $fileCursor = openFile($this->sfrFile);

        // copy(), т.к. in_date возвращает кэшированный Carbon-инстанс
        $date_start = $this->sfrFile->in_date->copy()->startOfMonth();
        $date_end = $this->sfrFile->in_date->copy()->endOfMonth();

        while (! feof($fileCursor)) {
            $line = mb_convert_encoding(fgets($fileCursor), 'UTF-8', 'CP-866');

            if (! preg_match('/^О[0-9]{3}-[0-9]{3}-[0-9]{3}.*$/', $line)) {
                continue;
            }

            if (Carbon::make(mb_substr($line, 1184, 10)) < $date_start) {
                $date_start = Carbon::make(mb_substr($line, 1184, 10))->startOfMonth();
            }

            if (Carbon::make(mb_substr($line, 1194, 10)) > $date_end) {
                $date_end = Carbon::make(mb_substr($line, 1194, 10))->endOfMonth();
            }
        }

        fclose($fileCursor);

        $this->sfrFile->update([
            'date_start' => $date_start,
            'date_end' => $date_end,
        ]);

        $this->sfrFile->setStatus('ok');
    }
}
