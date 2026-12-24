<?php

namespace App\Filters\SFR\FSD;

use App\Classes\Filter;
use App\Models\Base\File;
use App\Models\Base\FileError;
use App\Models\SFR\FSD\PaymentFile;
use Illuminate\Database\Eloquent\Builder;

class PaymentFileFilter extends Filter
{
    ### FILTERS
    ##################################################
    public function filterInDate(Builder $query, string $value): Builder
    {
        return $query->where('in_date', $value . '-01');
    }

    public function filterFileErrors(Builder $query, array $value): Builder
    {
        $from = $value['from'] ?? null;
        $to   = $value['to'] ?? null;

        $countErrorsQuery = fn() => FileError::query()
            ->selectRaw('count(*)')
            ->whereColumn('file_id', PaymentFile::getTableName() . '.file_id');

        if ($from !== null) {
            $query->where($countErrorsQuery(), '>', $from);
        }

        if ($to !== null) {
            $query->where($countErrorsQuery(), '<', $to);
        }

        return $query;
    }

    ### SORT
    ##################################################
    public function sortFileName(Builder $query, string $direction): Builder
    {
        $fileNameQuery = fn() => File::query()
            ->select('origin_name')
            ->whereColumn('id', PaymentFile::getTableName() . '.file_id');

        return $query->orderBy($fileNameQuery(), $direction);
    }

    public function sortFileErrors(Builder $query, string $direction): Builder
    {
        $countErrorsQuery = fn() => FileError::query()
            ->selectRaw('count(*)')
            ->whereColumn('file_id', PaymentFile::getTableName() . '.file_id');

        return $query->orderBy($countErrorsQuery(), $direction);
    }

    ### SEARCH
    ##################################################
    public function searchFileName(Builder $query, string $value): Builder
    {
        $fileNameQuery = fn() => File::query()
            ->select('origin_name')
            ->whereColumn('id', PaymentFile::getTableName() . '.file_id');

        return $query->where($fileNameQuery(), 'like', "%$value%");
    }
}
