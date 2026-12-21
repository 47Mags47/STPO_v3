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

    protected $fillable = [
        'deceased_last_name',
        'deceased_first_name',
        'deceased_middle_name',
        'famaly_member_last_name',
        'famaly_member_first_name',
        'famaly_member_middle_name',
        'recipient_last_name',
        'recipient_first_name',
        'recipient_middle_name',
        'is_recipient',
        'account',
        'summ',
        'report_id',
    ];

    protected $casts = [
        'is_recipient' => 'bool'
    ];

    public array $searchCollumns = [
        'deceased_last_name',
        'deceased_first_name',
        'deceased_middle_name',
        'famaly_member_last_name',
        'famaly_member_first_name',
        'famaly_member_middle_name',
        'recipient_last_name',
        'recipient_first_name',
        'recipient_middle_name',
        'account',
    ];

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    //
}
