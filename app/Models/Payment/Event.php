<?php

namespace App\Models\Payment;

use App\Classes\BaseModel;
use App\Models\Administrate\Payment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'payment__events';

    protected $fillable = [
        'in_date',
        'payment_id'
    ];

    protected $casts = [
        'in_date' => 'date',
    ];

    public static array $sortableColumns = ['id', 'in_date'];

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function bankReports(): HasMany
    {
        return $this->hasMany(BankReport::class, 'event_id');
    }
}
