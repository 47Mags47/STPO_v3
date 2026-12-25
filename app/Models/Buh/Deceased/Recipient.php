<?php

namespace App\Models\Buh\Deceased;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Recipient extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'buh__deceased__recipients';

    public static array $columns = [
        'deceased_last_name'       => ['fillable' => true, 'searchable' => true],
        'deceased_first_name'      => ['fillable' => true, 'searchable' => true],
        'deceased_middle_name'     => ['fillable' => true, 'searchable' => true],
        'famaly_member_last_name'  => ['fillable' => true, 'searchable' => true],
        'famaly_member_first_name' => ['fillable' => true, 'searchable' => true],
        'famaly_member_middle_name'=> ['fillable' => true, 'searchable' => true],
        'recipient_last_name'      => ['fillable' => true, 'searchable' => true],
        'recipient_first_name'     => ['fillable' => true, 'searchable' => true],
        'recipient_middle_name'    => ['fillable' => true, 'searchable' => true],
        'is_recipient'             => ['fillable' => true, 'cast' => 'boolean'],
        'account'                  => ['fillable' => true, 'searchable' => true],
        'summ'                     => ['fillable' => true],
        'report_id'                => ['fillable' => true],
    ];

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    //
}
