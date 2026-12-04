<?php

namespace App\Jobs\SFR\FSD;

use App\Models\SFR\FSD\ResultFile;
use Illuminate\Bus\Batch;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Bus;

class WriteResultFileJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public $backoff = 30;

    public $timeout = 300;

    const CHUNK_SIZE = 1000;

    public function __construct(public ResultFile $resultFile)
    {
        $this->onQueue('SFR-FSD');
    }

    public function handle(): void
    {
        $this->resultFile->sfrFile->setStatus('reading');

        // Получаем переменные
        $fromFileCursor = openFile($this->resultFile->sfrFile);

        // Получаем offset'ы
        $offsets = [0];
        $rowCount = 0;
        while (($rawLine = fgets($fromFileCursor)) !== false) {
            $rowCount++;

            if ($rowCount % self::CHUNK_SIZE === 0) {
                $offsets[] = ftell($fromFileCursor);
            }
        }

        fclose($fromFileCursor);

        // Запускаем job'ы
        $batches = [];
        foreach ($offsets as $offset) {
            $part = $this->resultFile->createPart();
            $batches[] = new WriteResultFileChunkJob($this->resultFile, $part, $offset, self::CHUNK_SIZE);
        }

        $file = $this->resultFile;
        Bus::batch($batches)
            ->finally(function (Batch $batch) use ($file) {
                $file->mergeParts();
                $file->setStatus('ok');
                $file->sfrFile->setStatus('ok');
            })
            ->onQueue('SFR-FSD')
            ->dispatch();
    }
}
