<?php

namespace App\Models\Administrate;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Administrate\Division;

class City extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'administrate__cities';

    public static array $columns = [
        'name' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
    ];

    public static array $sort = [
        'name' => 'asc'
    ];

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    public function divisions(): HasMany
    {
        return $this->hasMany(Division::class);
    }
}
