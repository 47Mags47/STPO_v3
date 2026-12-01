<?php

namespace App\Classes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Filter
{
    protected Request $request;
    protected Builder $builder;
    protected BaseModel $model;

    public function __construct(Builder $builder)
    {
        $this->builder  = $builder;
        $this->model    = $builder->getModel();
        $this->request  = request();
    }

    public function search(string $search)
    {
        $this->builder->where(function ($query) use ($search) {
            if (!in_array($search, $this->model->searchColumns))
                throw new \RuntimeException("Поле $search не указано в доступных для сортировки");

            foreach ($this->model->searchColumns as $column) {
                // Если существует кастомный метод, используем его
                $methodName = 'search' . Str::camel($column);
                if (method_exists($this, $methodName)) {
                    $this->{$methodName}($query, $search);
                    continue;
                }

                // Если это связь
                if (str_contains($column, '.')) {
                    $relation = $this->model->splitRelation($column)['relation'];
                    $column = $this->model->splitRelation($column)['column'];

                    $query->orWhereHas($relation, function ($query) use ($column, $search) {
                        $query->whereLike($column, '%' . $search . '%');
                    });

                    continue;
                }

                // Если это простая колонка
                if (!str_contains($column, '.') and $this->model->hasColumn($column)) {
                    $query->orWhereLike($column, '%' . $search . '%');

                    continue;
                }
            }
        });

        return $this->builder;
    }

    public function filter(array $filters)
    {
        $this->builder->where(function (Builder $query) use ($filters) {
            $operatorMethods = [
                '='             => 'where',
                'in'            => 'whereIn',
                'not_in'        => 'whereNotIn',
                'like'          => 'whereLike',
                'not_like'      => 'whereNotLike',
                'between'       => 'whereBetween',
                'not_between'   => 'whereNotBetween'
            ];

            foreach ($filters as $filter) {
                $column = $filter['column'];
                $operator = array_key_exists('operator', $filter) ? $filter['operator'] : '=';
                $value = $filter['value'];

                // Если нет такого оператора, пропускаем
                if (!array_key_exists($operator, $operatorMethods))
                    throw new \RuntimeException("Оператор $operator не поддерживается");

                // Проверяем, что по этой колонке можно фильтровать
                if (!in_array($column, $this->model->filterableColumns))
                    throw new \RuntimeException("Поле $column не указано в доступных для фильтрации");

                // Если существует кастомный метод, используем его
                $methodName = 'filter' . Str::camel($column);
                if (method_exists($this, $methodName)) {
                    $this->{$methodName}($query, $value);
                    continue;
                }

                // Нормализируем value
                $operatorMethod = $operatorMethods[$operator];
                if ($operator === 'like')
                    $value = '%' . $value . '%';

                if ($operator === 'not_like')
                    $value = '%' . $value . '%';

                if ($operator === 'between')
                    $value = [$value['from'], $value['to']];

                if ($operator === 'not_between')
                    $value = [$value['from'], $value['to']];

                // Если это связь
                if (str_contains($column, '.')) {
                    $relation = $this->model->splitRelation($column)['relation'];
                    $column = $this->model->splitRelation($column)['column'];

                    $query->whereHas($relation, function ($query) use ($column, $operatorMethod, $value) {
                        $query->{$operatorMethod}($column, $value);
                    });

                    continue;
                }

                // Если это простая колонка
                if (!str_contains($column, '.') and $this->model->hasColumn($column)) {
                    $query->{$operatorMethod}($column, $value);
                    continue;
                }
            }
        });

        return $this->builder;
    }

    public function sort(string|array $sort)
    {
        // Преобразуем в массив ['column' => 'asc']
        $sorts = [];

        if (is_string($sort))
            $sorts = [$sort => 'asc'];

        elseif (is_array($sort)) {
            foreach ($sort as $key => $value) {
                if (is_string($key))
                    $sorts[$key] = $value;
                else
                    $sorts[$value] = 'asc';
            }
        } else
            throw new \RuntimeException("Неподдерживаемый формат сортировки");


        // Применияем сортировку
        foreach ($sorts as $column => $direction) {
            // Проверяем, что по этой колонке можно фильтровать
            if (!in_array($column, $this->model->sortableColumns))
                throw new \RuntimeException("Поле $column не указано в доступных для сортировки");

            // Если существует кастомный метод, используем его
            $methodName = 'sort' . Str::camel($column);
            if (method_exists($this, $methodName)) {
                $this->{$methodName}($this->builder, $direction);
                continue;
            }

            // Если это связь
            if (str_contains($column, '.')) {
                $this->sortRelation($this->builder, $column, $direction);
                continue;
            }

            // Если это простая колонка
            if ($this->model->hasColumn($column)) {
                $this->builder->orderBy($this->model->qualifyColumn($column), $direction);
                continue;
            }
        }

        return $this->builder;
    }

    private function sortRelation(Builder $query, string $column, string $direction): void
    {
        $relations = explode('.', $column);
        $relationColumn = array_pop($relations);

        $relation = $this->model->splitRelation($column)['relation'];
        $relationColumn = $this->model->splitRelation($column)['column'];

        $relationObject = $this->model->{$relation}();

        $related = $relationObject->getRelated();
        $subQuery = $related
            ->newQuery()
            ->select($related->qualifyColumn($relationColumn));

        if (!(
            $relationObject instanceof \Illuminate\Database\Eloquent\Relations\BelongsTo
            or $relationObject instanceof \Illuminate\Database\Eloquent\Relations\HasOne
        ))
            throw new \RuntimeException('Сортировка для связи ' . $relation::class . ' не поддерживается');

        if ($relationObject instanceof \Illuminate\Database\Eloquent\Relations\BelongsTo)
            $subQuery->whereColumn(
                $related->qualifyColumn($relationObject->getOwnerKeyName()),
                $this->model->qualifyColumn($relationObject->getForeignKeyName())
            );

        if ($relationObject instanceof \Illuminate\Database\Eloquent\Relations\HasOne)
            $subQuery->whereColumn(
                $related->qualifyColumn($relationObject->getForeignKeyName()),
                $this->model->qualifyColumn($relationObject->getLocalKeyName())
            );

        $query->orderBy($subQuery, $direction);
    }
}
