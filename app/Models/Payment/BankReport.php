<?php

namespace App\Models\Payment;

use App\Classes\FileModel;
use App\Models\Administrate\Bank;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Отчет в банк. Архив с файлами в конкретный банк.
 */
class BankReport extends FileModel
{
    ### Настройки
    ##################################################
    protected $table = 'payment__bank_reports';

    protected $fillable = [
        'bank_id',
        'event_id',
        'file_id',
    ];

    public static string|null $storage_file_disk = 'payments';
    public static string|null $storage_file_path = 'bank-reports';
    public static string|null $channel = 'payment.bank-reports';

    ### Связи
    ##################################################
    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}
