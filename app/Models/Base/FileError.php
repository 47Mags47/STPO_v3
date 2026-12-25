<?php

namespace App\Models\Base;

use App\Classes\BaseModel;

class FileError extends BaseModel
{
    ### Настройки
    ##################################################
    protected $table = 'base__file_errors';

    public $timestamps = false;

    public static array $columns = [
        'file_id' => [ 'fillable' => true ],
        'error' => [
            'fillable'  => true,
            'searchable' => true,
            'sortable'  => true,
        ],
    ];
}
