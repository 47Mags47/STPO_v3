<?php

namespace App\Models\Base;

use App\Classes\BaseModel;
use App\Traits\HasCode;

class NotificationType extends BaseModel
{
    use HasCode;

    ### Настройки
    ##################################################
    protected $table = 'base__notifications_types';

    public static array $columns = [
        'code'      => ['fillable' => true],
        'name'      => ['fillable' => true],
        'status_id' => ['fillable' => true],
        'status'    => ['fillable' => true],
    ];

    public $timestamps = false;

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    //
}
