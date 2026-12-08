<?php

namespace App\Models\Telephone;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends BaseModel
{
    use HasFactory;

    protected $table = 'telephone__contacts';

    protected $fillable = [
        'full_name',
    ];

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'telephone__contact_pivot_group', 'contact_id', 'group_id')
            ->using(ContactGroup::class)
            ->withPivot('id')
            ->withTimestamps();
    }

    public function phones(): HasMany
    {
        return $this->hasMany(Phone::class, 'contact_id');
    }
}
