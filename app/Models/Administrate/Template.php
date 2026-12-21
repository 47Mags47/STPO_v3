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

    protected $fillable = [
        'writer',
        'description',
        'file_id',
    ];

    public static string|null $storage_file_disk = 'templates';
    public static string|null $storage_file_path = 'payment';

    public static array $searcheableColumns = [
        'description',
        'writer'
    ];
}
