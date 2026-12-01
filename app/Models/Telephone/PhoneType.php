<?php

namespace App\Models\Telephone;

use App\Classes\BaseModel;
use App\Traits\HasCode;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhoneType extends BaseModel
{
    use HasCode;

    protected $table = 'telephone__phone_types';

    protected $fillable = [
        'code', 
        'name'
    ];
}
