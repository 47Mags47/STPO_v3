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

    protected $fillable = [
        'pay_number',
        'name',
    ];

    public static array $sortableColumns = ['id', 'name'];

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
