<?php

namespace App\Models\Administrate;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'administrate__payments';

    public static array $columns = [
        'code' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
        'name' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
        'kbk' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
        'law_id' => [
            'fillable' => true,
        ],
        'law.name' => [
            'filterable' => true
        ]
    ];

    public static array $sort = [
        'code' => 'asc'
    ];

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    public function law(): BelongsTo {
        return $this->belongsTo(Law::class, 'law_id');
    }
}
