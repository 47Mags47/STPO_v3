<?php

namespace App\Models\Payment;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recipient extends BaseModel
{
    /** @use HasFactory<\Database\Factories\Payment\RecipientFactory> */
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'payment__recipients';

    public $timestamps = false;

    public static array $columns = [
        'file_id'     => ['fillable' => true],
        'first_name'  => ['fillable' => true, 'sortable' => true],
        'last_name'   => ['fillable' => true, 'sortable' => true],
        'middle_name' => ['fillable' => true, 'sortable' => true],
        'd_rojd'      => ['fillable' => true, 'cast' => 'date'],
        'SNILS'       => ['fillable' => true],
        'account'     => ['fillable' => true],
        'amount'      => ['fillable' => true],
        'p_series'    => ['fillable' => true],
        'p_number'    => ['fillable' => true],
        'p_date'      => ['fillable' => true, 'cast' => 'date'],
        'p_div'       => ['fillable' => true],
    ];

    ### Связи
    ##################################################
    public function paymentFile(): BelongsTo
    {
        return $this->belongsTo(PaymentFile::class, 'file_id');
    }
}
