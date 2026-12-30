<?php

namespace App\Models\Base;

use App\Classes\FileModel;
use App\Jobs\Base\MoveUploadFileJob;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Bus;

class UploadFile extends FileModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'base__file_uploads';

    public static array $columns = [
        'file_id'     => [ 'fillable' => true ],
        'totalChunks' => [ 'fillable' => true ],
    ];

    public static string|null $storage_file_disk = 'uploads';
    public static string|null $storage_file_path = 'files';
    public static bool $deleteInStorage = false;

    ### Методы
    ##################################################
    /**
     * Создаёт модель-владельца для загруженного файла и перемещает файл в её хранилище.
     *
     * @param string $uploadFileId Идентификатор загруженного файла
     * @param class-string $modelClass Класс модели-владельца
     * @param ?array $attributes Атрибуты модели-владельца
     * @param array $after Задачи, которые нужно выполнить строго после перемещения файла.
     *                     Элемент может быть готовым job-объектом или callable,
     *                     принимающим созданную модель и возвращающим job.
     * @return FileModel
     */
    public static function moveToModel(
        string $uploadFileId,
        string $modelClass,
        ?array $attributes = [],
        ?array $after = []
    ): FileModel {
        $uploadFile = UploadFile::find((int) $uploadFileId);

        if ($uploadFile === null)
            abort(404);

        if (!(new $modelClass() instanceof FileModel))
            abort(404);

        $disk = $attributes['disk'] ?? null;
        $path = $attributes['path'] ?? null;
        unset($attributes['disk'], $attributes['path']);

        $model = $modelClass::create(array_merge($attributes, [
            'file_id' => $uploadFile->file->id,
        ]));

        if (empty($after))
            MoveUploadFileJob::dispatch($uploadFile, $model, $disk, $path);
        else {
            $jobs = [new MoveUploadFileJob($uploadFile, $model, $disk, $path)];
            foreach ($after as $job)
                $jobs[] = is_callable($job) ? $job($model) : $job;

            Bus::chain($jobs)->dispatch();
        }

        return $model;
    }

    public static function changeToModel(
        string $uploadFileId,
        FileModel $model,
        ?array $attributes = [],
        ?array $after = []
    ) {
        $uploadFile = UploadFile::find((int) $uploadFileId);

        if ($uploadFile === null)
            abort(404);

        $disk = $attributes['disk'] ?? null;
        $path = $attributes['path'] ?? null;
        unset($attributes['disk'], $attributes['path']);

        $model->update(array_merge($attributes, [
            'file_id' => $uploadFile->file->id,
        ]));

        if (empty($after))
            MoveUploadFileJob::dispatch($uploadFile, $model, $disk, $path);

        else {
            $jobs = [new MoveUploadFileJob($uploadFile, $model, $disk, $path)];
            foreach ($after as $job)
                $jobs[] = is_callable($job) ? $job($model) : $job;

            Bus::chain($jobs)->dispatch();
        }

        return $model;
    }

    /**
     * Создаёт новый пустой файл в хранилище и связанную запись UploadFile.
     *
     * @return self
     */
    public static function emptyFile(): self
    {
        $file = File::createForOwner(self::class, [
            'status_id' => FileStatus::byCode('ok')->id,
        ]);

        return self::create([
            'file_id'     => $file->id,
            'totalChunks' => 1,
        ]);
    }

    ### Связи
    ##################################################
    public function chunks(): HasMany
    {
        return $this->hasMany(FileChunk::class, 'upload_file_id')->orderBy('npp');
    }
}
