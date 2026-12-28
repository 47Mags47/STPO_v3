<?php

namespace App\Models\Appeal;

use App\Classes\BaseModel;
use App\Traits\HasCode;

class Status extends BaseModel
{
    use HasCode;

    ### Настройки
    ##################################################
    protected $table = 'appeal__statuses';

    public static array $columns = [
        'code' => [ 'fillable' => true ],
        'name' => [ 'fillable' => true ],
    ];
}
