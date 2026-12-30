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

    public static array $columns = [
        'id' => [
            'fillable' => true,
            'sortable' => true,
            'searchable' => true,
        ],
        'in_date' => [
            'fillable'   => true,
            'sortable'   => true,
            'searchable' => true,
            'cast'       => 'date'
        ],
        'payment_id' => [
            'fillable' => true,
            'sortable' => false,
            'searchable' => true,
        ],
    ];

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function paymentFiles(): HasMany
    {
        return $this->hasMany(PaymentFile::class, 'event_id');
    }

    public function bankReports(): HasMany
    {
        return $this->hasMany(BankReport::class, 'event_id');
    }

    public function bankReportArchives(): HasMany
    {
        return $this->hasMany(BankReportArchive::class, 'event_id');
    }
}
