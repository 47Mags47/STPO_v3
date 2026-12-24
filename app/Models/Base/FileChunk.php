<?php

namespace App\Models\Base;

use App\Classes\FileModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FileChunk extends FileModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'base__file_upload_chunks';

    public static array $columns = [
        'upload_file_id' => [
            'fillable' => true,
        ],
        'file_id' => [
            'fillable' => true,
        ],
        'uploaded' => [
            'fillable' => true,
            'cast' => 'bool'
        ],
        'npp' => [
            'fillable' => true,
        ],
    ];

    public static string|null $storage_file_disk = 'uploads';
    public static string|null $storage_file_path = 'chunks';

    /**
     * Perform any actions required after the model boots.
     *
     * @return void
     */
    public static function booted()
    {
        self::deleted(function (self $model) {
            $model->file->forceDelete();
        });
    }

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    public function uploadFile(): BelongsTo
    {
        return $this->belongsTo(UploadFile::class, 'upload_file_id');
    }
}
