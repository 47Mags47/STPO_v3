<?php

namespace App\Models\Veteran;

use App\Classes\BaseModel;
use App\Models\Administrate\Division;
use App\Models\Base\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'veteran__reports';

    public static array $columns = [
        'id'  => [
            'sortable' => true,
        ],
        'all' => [
            'fillable' => true,
            'sortable' => true,
            'filterable' => true,
            'searchable' => true,
            'operator' => 'between'
        ],
        'online' => [
            'fillable' => true,
            'sortable' => true,
            'filterable' => true,
            'searchable' => true,
            'operator' => 'between'
        ],
        'MFC' => [
            'fillable' => true,
            'sortable' => true,
            'filterable' => true,
            'searchable' => true,
            'operator' => 'between'
        ],
        'user_id' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
        'division_id' => [
            'fillable' => true,
            'sortable' => true,
            'filterable' => true,
            'searchable' => true,
            'operator' => 'in'
        ],
        'date_id' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
    ];

    ### Связи
    ##################################################
    public function date(): BelongsTo
    {
        return $this->belongsTo(Date::class, 'date_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
}
