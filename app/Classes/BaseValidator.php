<?php

namespace App\Classes;

use Illuminate\Support\Str;
use Illuminate\Validation\Validator as LaravelBaseValidator;

class BaseValidator extends LaravelBaseValidator
{
    public function getDisplayableAttribute($attribute)
    {
        // Добавляем проверку аттрибута с _id
        if (Str::endsWith($attribute, '_id')) {
            $base = Str::beforeLast($attribute, '_id');
            $resolved = parent::getDisplayableAttribute($base);
            $fallback = str_replace('_', ' ', $base);

            if ($resolved !== $fallback) {
                return $resolved;
            }
        }

        // Добавляем проверку аттрибута с _ids
        if (Str::endsWith($attribute, '_ids')) {
            $base = Str::beforeLast($attribute, '_ids');
            $resolved = parent::getDisplayableAttribute($base);
            $fallback = str_replace('_', ' ', $base);

            if ($resolved !== $fallback) {
                return $resolved;
            }
        }

        return parent::getDisplayableAttribute($attribute);
    }
}
