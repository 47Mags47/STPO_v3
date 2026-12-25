<?php

namespace App\Models\Administrate;

use App\Classes\BaseModel;
use App\Models\Auth\Permission;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Modul extends BaseModel
{
    use HasFactory;

    ### Настройки
    ##################################################
    protected $table = 'administrate__modules';

    public static array $columns = [
        'name' => [
            'fillable' => true,
        ],
        'route_name' => [
            'fillable' => true,
        ],
        'group_id' => [
            'fillable' => true,
        ],
        'in_production' => [
            'fillable' => true,
        ],
    ];

    ### Методы
    ##################################################
    public function hasAccess(): bool
    {
        // Если для модуля не указаны требуемые права - возвращаем true
        if($this->permissions()->count() === 0)
            return true;

        $intersectPermissions = user()->permissions->intersect($this->permissions);

        foreach ($intersectPermissions as $permission) {
            // Проверяем наличие прав без привязки к организации
            // Если есть - возвращаем true
            if($permission->pivot->division_id === null)
                return true;

            // Если нет - проверяем организацию
            if($permission->pivot->division_id === user()->getCurrentDivision()->id)
                return true;
        }

        return false;
    }

    ### Связи
    ##################################################
    public function group(): BelongsTo
    {
        return $this->belongsTo(ModulGroup::class, 'group_id');
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'administrate__module_pivot_permission', 'modul_id', 'permission_id');
    }
}
