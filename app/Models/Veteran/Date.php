<?php

namespace App\Models\Veteran;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Date extends BaseModel
{
    use HasFactory, SoftDeletes;

    ### Настройки
    ##################################################
    protected $table = 'veteran__dates';

    public static array $columns = [
        'in_date' => [
            'fillable'   => true,
            'sortable'   => true,
            'searchable' => true,
            'filterable' => true,
            'operator'   => 'between',
            'cast'       => 'date'
        ],
        'is_active' => [
            'fillable'   => true,
            'sortable'   => true,
            'filterable' => true,
            'searchable' => false,
            'cast'       => 'boolean'
        ],
    ];

    ### Методы
    ##################################################
    public static function getActive(): ?self
    {
        $query = self::query()->where('is_active', true);
        return $query->count() > 0
            ? $query->get()->first()
            : null;
    }

    ### Связи
    ##################################################
    public function reports(): HasMany
    {
        return $this->HasMany(Report::class, 'date_id');
    }
}
