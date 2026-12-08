<?php

namespace App\Jobs\SFR\FSD;

use App\Models\SFR\FSD\PaymentFile;
use Illuminate\Bus\Batch;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;

class ReadPaymentFileJob implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public $backoff = 30;

    public $timeout = 300;

    const CHUNK_SIZE = 2000;

    public function __construct(public PaymentFile $paymentFile)
    {
        $this->onQueue('SFR-FSD');
    }

    public function middleware(): array
    {
        return [
            (new WithoutOverlapping('file:'.$this->paymentFile->file_id))
                ->expireAfter(600)
                ->shared(),
        ];
    }

    public function handle(): void
    {
        $this->paymentFile->setStatus('reading');

        $fileCursor = openFile($this->paymentFile);

        $count = 0;
        $lines = [];
        $jobs = [];
        while (($line = fgets($fileCursor)) !== false) {
            // Проверка кодировки документа
            $converted = @mb_convert_encoding($line, 'UTF-8', 'CP-866');
            if ($converted === false) {
                $this->paymentFile->addError('Ошибка конвертации: '.$line);
                Log::driver('check')->error('Ошибка конвертации: '.$line);

                continue;
            }
            $line = trim($converted);

            if ($line === '') {
                continue;
            }

            $lines[] = $line;

            $count++;

            if ($count >= self::CHUNK_SIZE) {
                $jobs[] = new ReadPaymentFileChunkJob($this->paymentFile, $lines);

                $count = 0;
                $lines = [];
            }
        }

        fclose($fileCursor);

        if (! empty($lines)) {
            $jobs[] = new ReadPaymentFileChunkJob($this->paymentFile, $lines);
        }

        $file = $this->paymentFile;

        Bus::batch($jobs)
            ->finally(function (Batch $batch) use ($file) {
                $file->setStatus('ok');
            })
            ->onQueue('SFR-FSD')
            ->dispatch();
    }
}
