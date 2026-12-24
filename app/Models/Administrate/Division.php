<?php

namespace App\Models\Administrate;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\Administrate\City;

class Division extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'administrate__divisions';

    public static array $columns = [
        'name' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
        'city_id' => [
            'fillable' => true,
        ],
        'city.name' => [
            'sortable'   => true,
            'searchable' => true,
        ],
    ];

    public static array $sort = [
        'city.name' => 'asc',
        'name' => 'asc'
    ];

    ### Связи
    ##################################################
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }
}
