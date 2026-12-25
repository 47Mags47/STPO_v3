<?php

namespace App\Models\SFR\FSD;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class TransitRecipient extends BaseModel
{
    ### Настройки
    ##################################################
    protected $table = 'sfr__fsd__transit_recipients';

    public static array $columns = [
        'SNILS'          => ['fillable' => true],
        'date_start'     => ['fillable' => true, 'cast' => 'date'],
        'date_end'       => ['fillable' => true, 'cast' => 'date'],
        'wp_category_id' => ['fillable' => true],
        'file_id'        => ['fillable' => true],
        'hash'           => ['fillable' => true],
    ];

    ### Связи
    ##################################################
    public function transitFile(): BelongsTo
    {
        return $this->belongsTo(TransitFile::class, 'file_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TransitCategory::class, 'wp_category_id', 'wp_category_id');
    }

    public function equivalent(): HasOneThrough
    {
        return $this->hasOneThrough(TransitEquivalent::class, TransitCategory::class, 'wp_category_id', 'category_id', 'wp_category_id', 'id');
    }
}
