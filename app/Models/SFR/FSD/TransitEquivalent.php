<?php

namespace App\Models\SFR\FSD;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransitEquivalent extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'sfr__fsd__transit_equivalents';

    protected $fillable = [
        'equivalent',
        'date_start',
        'date_end',
        'category_id',
    ];

    protected $casts = [
        'date_start' => 'date',
        'date_end'   => 'date',
    ];

    public static array $sortableColumns = ['id', 'date_start', 'date_end'];


    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    public function category(): BelongsTo
    {
        return $this->belongsTo(TransitCategory::class, 'category_id');
    }
}
