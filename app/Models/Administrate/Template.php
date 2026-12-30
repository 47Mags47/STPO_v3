<?php

namespace App\Models\Administrate;

use App\Classes\FileModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Template extends FileModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'administrate__templates';

    public static array $columns = [
        'id' => ['fillable' => true, 'sortable' => true ],
        'writer' => [
            'fillable'   => true,
            'searchable' => true
        ],
        'description' => [
            'fillable'   => true,
            'searchable' => true
        ],
        'file_id' => [
            'fillable' => true,
        ],
    ];

    public static string|null $storage_file_disk = 'templates';
    public static string|null $storage_file_path = 'payment';
}
