<?php

namespace App\Models\Payment;

use App\Classes\FileModel;
use App\Models\Base\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Архив со всеми отчётами события в банки.
 */
class BankReportArchive extends FileModel
{
    ### Настройки
    ##################################################
    protected $table = 'payment__bank_report_archives';

    public static array $columns = [
        'event_id' => ['fillable' => true],
        'file_id'  => ['fillable' => true],
    ];

    public static string|null $storage_file_disk = 'payments';
    public static string|null $storage_file_path = 'bank-report-archives';
    public static bool $createInStorage = false;
    public static string|null $channel = 'payment.bank-report-archives';

    ### Связи
    ##################################################
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
