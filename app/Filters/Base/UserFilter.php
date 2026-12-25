<?php

namespace App\Filters\Base;

use App\Classes\Filter;
use Illuminate\Database\Eloquent\Builder;

class UserFilter extends Filter
{
    public function filterDivisionId(Builder $query, int $id)
    {
        return $query->whereHas('divisions', fn($query) => $query->whereKey($id));
    }
}
