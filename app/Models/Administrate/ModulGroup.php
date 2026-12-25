<?php

namespace App\Models\Administrate;

use App\Classes\BaseModel;
use App\Traits\HasCode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModulGroup extends BaseModel
{
    use HasFactory, HasCode;

    ### Настройки
    ##################################################
    protected $table = 'administrate__modul_groups';

    public static array $columns = [
        'code' => [ 'fillable' => true ],
        'name' => [ 'fillable' => true ],
    ];

    ### Связи
    ##################################################
    public function moduls(): HasMany
    {
        return $this->hasMany(Modul::class, 'group_id')->where('in_production', true);
    }
}
