<?php

namespace App\Models\SFR\FSD;

use App\Classes\FileModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResultFile extends FileModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'sfr__fsd__result_files';

    public static array $columns = [
        'id'          => ['fillable' => true, 'sortable' => true ],
        'sfr_file_id' => ['fillable' => true],
        'file_id'     => ['fillable' => true],
    ];

    public static string|null $storage_file_disk = 'fsd';
    public static string|null $storage_file_path = 'output';
    public static bool $createInStorage = false;

    public static string|null $channel = 'sfr.fsd.result-files';

    ### Методы
    ##################################################
    //

    ### Связи
    ##################################################
    public function sfrFile(): BelongsTo
    {
        return $this->belongsTo(SFRFile::class, 'sfr_file_id');
    }
}
