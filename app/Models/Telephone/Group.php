<?php

namespace App\Models\Telephone;

use App\Classes\BaseModel;
use App\Models\Base\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends BaseModel
{
    use HasFactory;

    protected $table = 'telephone__groups';

    protected $fillable = [
        'name',
        'parent_id',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function contacts(): BelongsToMany
    {
        return $this->belongsToMany(Contact::class, 'telephone__contact_pivot_group', 'group_id', 'contact_id')
            ->using(ContactGroup::class)
            ->withPivot('id')
            ->withTimestamps();
    }

    public function admins(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'telephone__group_pivot_admin', 'group_id', 'user_id')
            ->withPivot('division_id')
            ->withTimestamps();
    }
}
