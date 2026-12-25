<?php

namespace App\Classes;

use App\Traits\ModelMethods;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Override;

class BasePivotModel extends Pivot
{
    use ModelMethods;

    #[Override]
    protected static function booted()
    {
        parent::booted();
    }
}
