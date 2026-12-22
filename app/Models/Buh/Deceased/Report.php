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

    protected $fillable = [
        'number',
        'in_date'
    ];

    protected $casts = [
        'in_date' => 'date'
    ];

    public array $searchCollumns = [];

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
