<?php

namespace App\Models\Payment;

use App\Classes\FileModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankReportFile extends FileModel
{
    ### Настройки
    ##################################################
    protected $table = 'payment__bank_report_files';

    public static array $columns = [
        'npp'       => ['fillable' => true],
        'report_id' => ['fillable' => true],
        'file_id'   => ['fillable' => true],
    ];

    public static string|null $storage_file_disk = 'temp';
    public static string|null $storage_file_path = '';

    ### Связи
    ##################################################
    public function report(): BelongsTo
    {
        return $this->belongsTo(BankReport::class, 'report_id');
    }
}
