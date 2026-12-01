<?php

namespace App\Models\Telephone;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends BaseModel
{
    use SoftDeletes;

    protected $table = 'telephone__contacts';

    protected $fillable = [
        'full_name',
        'group_id'
    ];


    ### Связи
    ##################################################
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function phones(): HasMany
    {
        return $this->hasMany(Phone::class, 'contact_id');
    }
}
