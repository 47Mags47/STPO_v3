<?php

namespace App\Models\Administrate;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FinancingType extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'administrate__financing_types';

    public $timestamps = false;

    public static array $columns = [
        'name' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
        'sfr_fsd_code' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
        'asp_name' => [
            'fillable' => true,
            'sortable'   => true,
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
