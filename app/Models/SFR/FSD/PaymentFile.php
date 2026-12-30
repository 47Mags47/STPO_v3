<?php

namespace App\Models\SFR\FSD;

use App\Classes\FileModel;
use App\Models\Administrate\Division;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class PaymentFile extends FileModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'sfr__fsd__payment_files';

    public static array $columns = [
        'in_date' => [
            'fillable' => true,
            'filterable' => true,
            'sortable' => true,
            'cast' => 'datetime:Y-m',
        ],
        'division_id' => [
            'fillable' => true,
        ],
        'file_id' => [
            'fillable' => true,
        ],

        'division.name' => [
            'sortable' => true,
        ],
        'file.name' => [
            'sortable' => true,
            'searchable' => true
        ],
        'file.errors' => [
            'sortable' => true,
            'filterable' => true,
        ],
    ];

    public static array $sort = [
        'in_date' => 'desc',
        'division.name' => 'asc'
    ];

    protected function inDate(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => Carbon::make($value),
            set: fn (string $value) => Carbon::make($value)->startOfMonth()->format('Y-m-d'),
        );
    }

    public static string|null $storage_file_disk = 'fsd';
    public static string|null $storage_file_path = 'payment';
    public static string|null $channel = 'sfr.fsd.payment-files';

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'file_id');
    }
}
