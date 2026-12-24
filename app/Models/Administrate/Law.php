<?php

namespace App\Models\Administrate;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Law extends BaseModel
{
    /** @use HasFactory<\Database\Factories\Administrate\LawFactory> */
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'administrate__laws';

    public static array $columns = [
        'number' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
        'name' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
    ];

    public static array $sort = [
        'name' => 'asc'
    ];

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    //
}
