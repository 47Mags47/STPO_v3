<?php

namespace App\Models\SFR\FSD;

use App\Classes\FileModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransitFile extends FileModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'sfr__fsd__transit_files';

    public static array $columns = [
        'created_at' => ['fillable' => true, 'sortable' => true ],
        'file_id'    => ['fillable' => true],
        'date_start' => ['fillable' => true, 'cast' => 'date'],
        'date_end'   => ['fillable' => true, 'cast' => 'date'],
    ];

    public static string|null $storage_file_disk = 'fsd';
    public static string|null $storage_file_path = 'transit';
    public static string|null $channel = 'sfr.fsd.transit-files';

    ### Связи
    ##################################################
    public function recipients(): HasMany
    {
        return $this->hasMany(TransitRecipient::class, 'file_id');
    }
}
