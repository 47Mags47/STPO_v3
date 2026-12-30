<?php

namespace App\Models\Base;

use App\Classes\FileModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FilePart extends FileModel
{
    ### Настройки
    ##################################################
    protected $table = 'base__file_parts';

    public static array $columns = [
        'npp'       => ['fillable' => true],
        'file_id'   => ['fillable' => true],
        'parent_id' => ['fillable' => true],
    ];

    public static string|null $storage_file_disk = 'parts';

    ### Связи
    ##################################################
    public function parent(): BelongsTo
    {
        return $this->belongsTo(File::class, 'parent_id');
    }
}
