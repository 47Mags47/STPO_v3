<?php

namespace App\Classes;

use App\Traits\ModelMethods;
use Illuminate\Database\Eloquent\Model;
use Override;

abstract class BaseModel extends Model
{
    use ModelMethods;

    #[Override]
    protected static function booted()
    {
        parent::booted();
    }

    ### Методы
    ##################################################
    public static function randomOrCreate(array $attributes = [])
    {
        return static::count() > 0
            ? static::inRandomOrder()->limit(1)->first()
            : static::factory()->create($attributes);
    }
}
