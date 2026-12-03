<?php

namespace App\Models\SFR\FSD;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ASPPaymentCategory extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'sfr__fsd__asp_payment_categories';

    protected $fillable = [
        'name',
        'sfr_payment_category_id',
    ];

    ### Связи
    ##################################################
    public function SFRCategory(): BelongsTo
    {
        return $this->belongsTo(SFRPaymentCategory::class, 'sfr_payment_category_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'asp_payment_category_id');
    }
}
