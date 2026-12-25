<?php

namespace App\Filters\Base;

use App\Classes\Filter;
use Illuminate\Database\Eloquent\Builder;

class UserFilter extends Filter
{
    public function filterDivisionId(Builder $query, int $id)
    {
        $this->builder->whereHas('divisions', fn($query) => $query->whereKey($id));
    }
}
