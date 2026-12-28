<?php

namespace App\Models\SFR\FSD;

use App\Classes\BaseModel;
use App\Models\Administrate\FinancingType;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Payment extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    public $timestamps = false;

    protected $table = 'sfr__fsd__payments';

    public static array $columns = [
        'first_name'              => ['fillable' => true],
        'last_name'               => ['fillable' => true],
        'middle_name'             => ['fillable' => true],
        'amount'                  => ['fillable' => true],
        'SNILS'                   => ['fillable' => true],
        'PKU'                     => ['fillable' => true],
        'file_in_date'            => ['fillable' => true, 'cast' => 'date'],
        'asp_payment_category_id' => ['fillable' => true],
        'financing_type_id'       => ['fillable' => true],
        'file_id'                 => ['fillable' => true],
        'hash'                    => ['fillable' => true],
    ];

    protected function fileInDate(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => Carbon::make($value),
            set: fn (string $value) => Carbon::make($value)->startOfMonth()->format('Y-m-d'),
        );
    }

    ### Связи
    ##################################################
    public function aspPaymentCategory(): BelongsTo
    {
        return $this->belongsTo(ASPPaymentCategory::class, 'asp_payment_category_id');
    }

    public function financingType(): BelongsTo
    {
        return $this->belongsTo(FinancingType::class, 'financing_type_id');
    }

    public function paymentFile(): BelongsTo
    {
        return $this->belongsTo(PaymentFile::class, 'file_id');
    }
}
