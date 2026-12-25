<?php

namespace App\Models\Buh\Deceased;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'buh__deceased__reports';

    public static array $columns = [
        'id'      => ['fillable' => true, 'sortable' => true ],
        'name'    => ['fillable' => true],
        'in_date' => ['cast' => 'date'],
    ];

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    public function recipients(): HasMany
    {
        return $this->hasMany(Recipient::class, 'report_id');
    }
}
