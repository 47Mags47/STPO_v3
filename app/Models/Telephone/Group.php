<?php

namespace App\Models\Telephone;

use App\Classes\BasePivotModel;
use App\Models\Base\User;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Group extends BasePivotModel
{
    use SoftDeletes;

    protected $table = 'telephone__groups';
    protected $fillable = [
        'name',
        'parent_id'
    ];

    public function admins(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'telephone__group_pivot_admin', 'group_id', 'user_id')
            ->withPivot('division_id')
            ->withTimestamps();
    }
}
