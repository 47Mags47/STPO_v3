<?php

namespace App\Models\Appeal;

use App\Classes\BaseModel;
use App\Traits\HasDefault;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Theme extends BaseModel
{
    use HasFactory;
    use HasDefault;

    ### Настройки
    ##################################################
    protected $table = 'appeal__themes';

    public static array $columns = [
        'id'      => ['fillable' => true, 'sortable' => true ],
        'name' => [
            'fillable' => true,
            'sortable' => true,
        ],
        'group_id' => [
            'fillable' => true,
        ],
        'is_default' => [
            'fillable' => true,
        ],

        'group.name'=> [
            'sortable' => true,
            'filterable' => false,
        ]
    ];

    public static function booted()
    {
        self::deleting(function (self $model) {
            $model->appeals()->update([
                'theme_id' => Theme::getDefault()->id
            ]);
        });
    }

    public static array $sortableColumns = ['id', 'group.name', 'name'];

    ### Связи
    ##################################################
    public function group(): BelongsTo
    {
        return $this->belongsTo(ThemeGroup::class, 'group_id');
    }

    public function appeals(): HasMany
    {
        return $this->hasMany(Appeal::class, 'theme_id');
    }
}
