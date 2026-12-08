<?php

namespace App\Models\Telephone;

use App\Classes\BaseModel;
use App\Traits\HasCode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhoneType extends BaseModel
{
    use HasFactory, HasCode;

    protected $table = 'telephone__phone_types';

    protected $fillable = [
        'code',
        'name',
    ];

    public array $searchCollumns = [];

    public function phones(): HasMany
    {
        return $this->hasMany(Phone::class, 'type_id');
    }
}
