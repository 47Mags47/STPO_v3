<?php

namespace App\Models\Payment;

use App\Classes\BaseModel;
use App\Models\Administrate\Bank;
use App\Models\Administrate\Template;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankContract extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'payment__bank_contracts';

    public static array $columns = [
        'id' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
        'number' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
        'signed_at' => [
            'fillable'   => true,
            'sortable'   => true,
            'searchable' => false,
            'cast'       => 'date'
        ],
        'bank_id' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
        'template_id' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => false,
        ],

        'bank.name' => [
            'fillable' => false,
            'sortable' => false,
            'searchable' => true,
        ],
        'template.description' => [
            'fillable' => false,
            'sortable' => false,
            'searchable' => true,
        ],
    ];

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class, 'template_id');
    }
}
