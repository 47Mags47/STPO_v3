<?php

namespace App\Models\SFR\FSD;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class SFRPaymentCategory extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'sfr__fsd__sfr_payment_categories';

    public static array $columns = [
        'pay_number' => ['fillable' => true],
        'name'       => ['fillable' => true, 'sortable' => true],
        'id'         => ['sortable' => true],
    ];

    ### Связи
    ##################################################
    public function aspPaymentCategories(): HasMany
    {
        return $this->hasMany(ASPPaymentCategory::class, 'sfr_payment_category_id');
    }

    public function payments(): HasManyThrough
    {
        return $this->hasManyThrough(
            Payment::class,
            ASPPaymentCategory::class,
            'sfr_payment_category_id',
            'asp_payment_category_id',
            'id',
            'id'
        );
    }
}
