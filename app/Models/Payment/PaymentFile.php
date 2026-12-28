<?php

namespace App\Models\Payment;

use App\Classes\FileModel;
use App\Models\Administrate\Bank;
use App\Models\Administrate\Division;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentFile extends FileModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'payment__payment_files';

     public static array $columns = [
        'id'      => ['fillable' => true, 'sortable' => true ],
        'file_id' => [
            'fillable' => true,
            'sortable' => false,
            'searchable' => false,
        ],
        'bank_id' => [
            'fillable' => true,
            'sortable' => false,
            'searchable' => false,
        ],
        'division_id' => [
            'fillable' => true,
            'sortable' => false,
            'searchable' => false,
        ],
        'event_id' => [
            'fillable' => true,
            'sortable' => true,
            'filterable' => true,
            'searchable' => false,
        ],

        // HACK нужен?
        'amount'    => [
            'amount' => 'float'
        ]
    ];

    public static string|null $storage_file_disk = 'payments';
    public static string|null $storage_file_path = 'payment-files';
    public static string|null $channel = 'payment.payment-files';

    ### Методы
    ##################################################
    //

    ### Ограничения
    ##################################################
    public static function scopeHasAccess(Builder $builder): Builder
    {
        return $builder->where(function ($query) {
            $query->whereNull('id');

            if (user()->hasPermission('payment_admin'))
                $query->orWhereNotNull('id');

            if (user()->hasPermission('payment_worker'))
                $query->orWhere('division_id', user()->getCurrentDivision()->id);
        });
    }

    ### Связи
    ##################################################
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(Recipient::class, 'file_id');
    }
}
