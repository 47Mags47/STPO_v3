<?php

namespace App\Jobs\Payment;

use App\Models\Payment\PaymentFile;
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

    const CHUNK_SIZE = 1000;

    public function __construct(public PaymentFile $paymentFile)
    {
        $this->onQueue('Payment');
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

        $isFirstLine = true;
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

            // Проверка кодировки файла по первой строке
            if ($isFirstLine) {
                if (preg_match("/^[0-9];[а-яА-Я ].*$/", clearString($line)) === 0) {
                    $this->paymentFile->addError('Неверная кодировка файла (ошибка первой строки)');

                    break;
                }

                $isFirstLine = false;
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
            ->onQueue('Payment')
            ->dispatch();
    }
}
