<?php

namespace App\Models\SFR\FSD;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class TransitCategory extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'sfr__fsd__transit_categories';

    public static array $columns = [
        'id'             => ['fillable' => true, 'sortable' => true ],
        'name'           => ['fillable' => true],
        'wp_category_id' => ['fillable' => true],
    ];

    ### Методы
    ##################################################
    public function equivalentAt(Carbon $inDate): ?TransitEquivalent
    {
        return $this->equivalents()
            ->where('date_start', '<=', $inDate)
            ->where(fn($q) => $q
                ->whereNull('date_end')
                ->orWhere('date_end', '>=', $inDate))
            ->first();
    }

    ### Связи
    ##################################################
    public function equivalents(): HasMany
    {
        return $this->hasMany(TransitEquivalent::class, 'category_id');
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(TransitRecipient::class, 'wp_category_id', 'wp_category_id');
    }
}
