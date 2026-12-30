<?php

namespace App\Jobs\Base;

use App\Classes\FileModel;
use App\Models\Base\UploadFile;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Throwable;

class MoveUploadFileJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue;

    public $tries = 30;
    public $backoff = 15;
    public $maxExceptions = 3;

    public function __construct(
        public UploadFile $uploadFile,
        public FileModel $fileModel,
        public ?string $disk = null,
        public ?string $path = null,
    ) {
        $this->onQueue('files');
    }

    public function middleware(): array
    {
        return [
            (new WithoutOverlapping("file:" . $this->uploadFile->file_id))
                ->expireAfter(600)
                ->releaseAfter(15)
                ->shared()
        ];
    }

    public function handle(): void
    {
        $toDisk = $this->disk ?? $this->fileModel::$storage_file_disk;
        $toPath = $this->path ?? $this->fileModel::$storage_file_path;
        if($toPath == '')
            $toPath = null;
        $toName = $this->uploadFile->name;

        $this->uploadFile->move(newName: $toName, newPath: $toPath, newDisk: $toDisk);
        $this->uploadFile->forceDelete();
    }

    /**
     * Снимаем блокировку и фиксируем ошибку, чтобы зависимые задачи
     * и пользователь не ждали файл бесконечно.
     */
    public function failed(Throwable $e): void
    {
        $this->fileModel->setStatus('error');
        $this->fileModel->addError('Ошибка перемещения файла: ' . $e->getMessage());
    }
}
