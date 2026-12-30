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

    public static array $columns = [
        'equivalent'  => ['fillable' => true],
        'date_start'  => ['fillable' => true, 'cast' => 'date', 'sortable' => true],
        'date_end'    => ['fillable' => true, 'cast' => 'date', 'sortable' => true],
        'category_id' => ['fillable' => true],
        'id'          => ['sortable' => true],
    ];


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
