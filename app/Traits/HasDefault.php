<?php

namespace App\Traits;

trait HasDefault
{
    public static function getDefault(): self
    {
        $default = self::where('is_default', true)->first();

        if ($default === null)
            throw new \RunTimeException('Запись по умолчанию не найдена');

        return $default;
    }
}
