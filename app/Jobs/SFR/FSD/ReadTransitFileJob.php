<?php

namespace App\Jobs\SFR\FSD;

use App\Models\SFR\FSD\TransitFile;
use Illuminate\Bus\Batch;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\Bus;

class ReadTransitFileJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public $backoff = 30;

    public $timeout = 300;

    const CHUNK_SIZE = 10000;

    public function __construct(public TransitFile $transitFile)
    {
        $this->onQueue('SFR-FSD');
    }

    public function middleware(): array
    {
        return [
            (new WithoutOverlapping('file:'.$this->transitFile->file_id))
                ->expireAfter(600)
                ->shared(),
        ];
    }

    public function handle(): void
    {
        $this->transitFile->setStatus('reading');

        // Сканируем файл и запоминаем offset'ы начала каждого чанка
        $fromFileCursor = openFile($this->transitFile);

        $offsets = [0];
        $rowCount = 0;
        while (($rawLine = fgets($fromFileCursor)) !== false) {
            $rowCount++;

            if ($rowCount % self::CHUNK_SIZE === 0) {
                $offsets[] = ftell($fromFileCursor);
            }
        }

        fclose($fromFileCursor);

        // Запускаем по одному подпроцессу на каждый чанк
        $jobs = [];
        foreach ($offsets as $offset) {
            $jobs[] = new ReadTransitFileChunkJob($this->transitFile, $offset, self::CHUNK_SIZE);
        }

        $file = $this->transitFile;
        Bus::batch($jobs)
            ->finally(function (Batch $batch) use ($file) {
                $file->setStatus('ok');
            })
            ->onQueue('SFR-FSD')
            ->dispatch();
    }
}
