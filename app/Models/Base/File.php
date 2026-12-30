<?php

namespace App\Models\Base;

use App\Classes\BaseModel;
use App\Classes\FileModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class File extends BaseModel
{
    use HasFactory, SoftDeletes;

    ### Настройки
    ##################################################
    protected $table = 'base__files';

    public static array $columns = [
        'disk'        => ['fillable' => true],
        'path'        => ['fillable' => true],
        'name'        => ['fillable' => true],
        'origin_name' => ['fillable' => true],
        'status_id'   => ['fillable' => true],
    ];

    public static function booted()
    {
        self::deleting(function ($model) {
            Storage::disk($model->disk)->delete($model->localPath);
        });
    }

    ### Аттрибуты
    ##################################################
    protected function mime(): Attribute
    {
        return Attribute::make(
            get: fn() => Storage::disk($this->disk)->mimeType($this->localPath)
        );
    }

    /**
     * Return local path
     * @return Attribute
     */
    protected function localPath(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->path !== null
                ? $this->path . '/' . $this->name
                : $this->name,
        );
    }

    /**
     * Return full path
     * @return Attribute
     */
    protected function fullPath(): Attribute
    {
        return Attribute::make(
            get: fn() => Storage::disk($this->disk)->path($this->localPath),
        );
    }

    ### Методы модели
    ##################################################
    /**
     * Создаёт File и дочернюю модель, проставляя file_id.
     *
     * @param class-string $child_class Класс дочерней модели
     * @param array<mixed> $attributes Атрибуты, распределённые между File и владельцем
     * @return FileModel Экземпляр модели-владельца
     */
    public static function createAndLinkToChild(string $child_class, ?array $attributes = []): FileModel
    {
        $file_attributes = array_intersect_key($attributes, array_flip((new self())->getFillable()));
        $child_attributes = array_intersect_key($attributes, array_flip((new $child_class)->getFillable()));

        $fileModel = self::createForOwner($child_class, $file_attributes);
        $child_model = $child_class::create(array_merge(['file_id' => $fileModel->id,], $child_attributes));

        return $child_model;
    }

    /**
     * Создаёт File, подставляя disk/path из класса-владельца.
     *
     * @param class-string $owner_class Класс модели-владельца
     * @param array<mixed> $attributes Атрибуты File
     * @return self
     */
    public static function createForOwner(string $owner_class, ?array $attributes = []): self
    {
        $file_attributes = array_intersect_key($attributes, array_flip((new self())->getFillable()));

        $fileModel = self::factory()->create(array_merge([
            'disk' => $owner_class::$storage_file_disk,
            'path' => $owner_class::$storage_file_path,
        ], $file_attributes));

        return $fileModel;
    }

    /**
     * create part to file
     * @param ?int $npp - номер части по порядку
     */
    public function createPart(?int $npp = null): FilePart
    {
        if ($npp === null)
            $npp = $this->parts()->count() + 1;

        return $this::createAndLinkToChild(FilePart::class, [
            'npp' => $npp,
            'parent_id' => $this->id
        ]);
    }

    public function mergeParts(): self
    {
        // очищаем содержимое файла
        $this->write('');

        // Пишем данные
        $toFileCursor = openFile($this, 'wb');

        $parts = $this->parts()->orderBy('npp')->get();
        foreach ($parts as $part) {
            $fromFileCursor = openFile($part);

            stream_copy_to_stream($fromFileCursor, $toFileCursor);
            fclose($fromFileCursor);
        }

        fclose($toFileCursor);

        // Удаляем части после успешного слияния в единый файл
        $this->deleteParts();

        return $this;
    }

    /**
     * Удаляет части файла вместе с их содержимым в хранилище.
     *
     * @return self
     */
    public function deleteParts(): self
    {
        $parts = $this->parts()->get();

        // Удаляем модели, чтобы сработали события и очистилось хранилище
        foreach ($parts as $part) {
            $part->delete();
        }

        return $this;
    }

    /**
     * Adds an error to the record
     * @param string $error
     */
    public function addError(string $error): self
    {
        $error = str_replace(PHP_EOL, '', trim($error));

        $this->errors()->create(['error' => $error]);

        return $this;
    }

    public function addErrors(array $errors): self
    {
        $data = array_map(fn($error) => [
            'file_id' => $this->id,
            'error' => $error,
        ], $errors);

        FileError::insert($data);

        return $this;
    }

    /**
     * Set file status
     *
     * @param FileStatus|string $status
     * @return bool
     */
    public function setStatus(FileStatus|string $status): bool
    {
        if (is_string($status))
            $status = FileStatus::byCode($status);

        $is_updated = $this->update([
            'status_id' => $status->id,
        ]);

        if ($is_updated === false)
            return false;

        return true;
    }

    ### Методы хранилища
    ##################################################
    /**
     * Moves the file to the file storage
     *
     * @param  ?string  $newDisk
     * @param  ?string  $newPath
     * @param  ?string  $newName
     * @return bool
     */
    public function move(?string $newName = null, ?string $newPath = null, ?string $newDisk = null): bool
    {
        // Физическое перемещение
        $fromDisk = Storage::disk($this->disk);
        $fromLocalPath = $this->localPath;

        $toDiskName = $newDisk ?? $this->disk;
        $toDisk = Storage::disk($toDiskName);
        $toPath = trim((string)( $newPath ?? $this->path), '/');
        $toName = $newName ?? $this->name;
        $toLocalPath = $toPath !== null ?  $toPath . '/' . $toName : $toName;

        if (!$fromDisk->exists($fromLocalPath))
            throw new RuntimeException('Исходный файл не найден: ' . $fromDisk->path($fromLocalPath));

        if (!$toDisk->exists($toPath))
            $toDisk->makeDirectory($toPath);

        $stream = $fromDisk->readStream($fromLocalPath);
        if ($stream === false)
            throw new RuntimeException('Не удалось открыть исходный файл: ' . $fromDisk->path($fromLocalPath));

        $written = $toDisk->writeStream($toLocalPath, $stream);

        if (!$written || !$toDisk->exists($toLocalPath))
            throw new RuntimeException('Не удалось переместить файл в ' . $toDisk->path($toLocalPath));

        $fromDisk->delete($fromLocalPath);

        // Редактирование записи в БД
        $this->update([
            'disk' => $toDiskName,
            'path' => $toPath,
        ]);

        return true;
    }

    /**
     * Adds a line to the file
     *
     * @param  ?string  $content
     * @return bool
     */
    public function write(string $content, ?string $encoding = 'UTF-8'): bool
    {
        return Storage::disk($this->disk)->put($this->localPath, $encoding === 'UTF-8' ? $content : mb_convert_encoding($content, $encoding, 'UTF-8'));
    }

    /**
     * download file
     * @return StreamedResponse
     */
    public function download(): StreamedResponse
    {
        return Storage::disk($this->disk)->exists($this->localPath)
            ? Storage::disk($this->disk)->download($this->localPath, $this->origin_name)
            : abort(404);
    }

    /**
     * get file content
     * @return string
     */
    public function getContent(): string
    {
        return Storage::disk($this->disk)->get($this->localPath);
    }

    /**
     * Check file exist in storage
     * @return bool
     */
    public function hasInStorage(): bool
    {
        return Storage::disk($this->disk)->has($this->localPath);
    }

    ### Связи
    ##################################################
    public function status(): BelongsTo
    {
        return $this->belongsTo(FileStatus::class, 'status_id');
    }

    public function errors(): HasMany
    {
        return $this->hasMany(FileError::class, 'file_id');
    }

    public function parts(): HasMany
    {
        return $this->hasMany(FilePart::class, 'parent_id');
    }
}
