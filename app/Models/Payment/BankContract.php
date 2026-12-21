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

    protected $fillable = [
        'number',
        'signed_at',
        'bank_id',
        'template_id',
    ];

    protected $casts = [
        'signed_at' => 'date',
    ];

    public static array $searcheableColumns = [
        'number',
        'bank.name',
        'template.description',
    ];

    public static array $filterOperators = [
        'number'                => 'like',
        'signed_at'             => 'between',
        'bank.name'             => 'like',
        'template.description'  => 'like',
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
