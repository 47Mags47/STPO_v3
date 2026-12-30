<?php

namespace App\Classes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Filter
{
    protected Request $request;
    protected Builder $builder;
    protected BaseModel|Pivot $model;

    public function __construct(Builder $builder)
    {
        $this->builder  = $builder;
        $this->model    = $builder->getModel();
        $this->request  = request();
    }

    public function search(string $search)
    {
        $this->builder->where(function ($query) use ($search) {
            foreach ($this->model::getSearchableColumns() as $column) {
                // Если существует кастомный метод, используем его
                $methodName = Str::camel('search_' . str_replace('.', '_', $column));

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

    private function prepareFilter(string $column, mixed $value)
    {
        $operators = $this->model::getFilterOperators();

        $operator = array_key_exists($column, $operators)
            ? $operators[$column]
            : '=';

        $operatorMethod = 'where';
        $subOperator = null;

        if ($operator === '=') {
            if (!is_numeric($value) and !is_string($value))
                throw new \RuntimeException('Неподдерживаемое значение фильтра в поле ' . $column . ' для оператора ' . $operator . '');

            $operatorMethod = 'where';
        }

        if ($operator === 'in' or $operator === 'not_in') {
            if (!is_array($value))
                throw new \RuntimeException('Неподдерживаемое значение фильтра в поле ' . $column . ' для оператора ' . $operator . '');

            $operatorMethod = $operator === 'in' ? 'whereIn' : 'whereNotIn';
        }

        if ($operator === 'between' or $operator === 'not_between') {
            if (!is_array($value))
                throw new \RuntimeException('Неподдерживаемое значение фильтра в поле ' . $column . ' для оператора ' . $operator . '');

            if (!array_key_exists('from', $value) and !array_key_exists('to', $value))
                throw new \RuntimeException('Для оператора ' . $operator . ' должен быть указан хотя бы один из ключей "from" или "to"');

            $value['from'] = array_key_exists('from', $value)
                ? $value['from']
                : null;

            $value['to'] = array_key_exists('to', $value)
                ? $value['to']
                : null;

            if ($value['from'] === null and $value['to'] === null)
                throw new \RuntimeException('Для оператора "between" должен быть хотя бы один из ключей "from" или "to" не должен быть null');

            if ($value['from'] === null or $value['to'] === null) {
                $operatorMethod = $operator === 'between'
                    ? 'where'
                    : 'whereNot';
                $subOperator = $value['from'] === null ? '<=' : '>=';
                $value = $value['from'] ?? $value['to'];
            } else {
                $operatorMethod = $operator === 'between'
                    ? 'whereBetween'
                    : 'whereNotBetween';
                $value = [$value['from'], $value['to']];
            }
        }

        if ($operator === 'like' or $operator === 'not_like') {
            if (!is_string($value))
                throw new \RuntimeException('Неподдерживаемое значение фильтра в поле ' . $column . ' для оператора ' . $operator . '');

            $value = '%' . $value . '%';
            $operatorMethod = $operator === 'like'
                ? 'whereLike'
                : 'whereNotLike';
        }

        return [
            'method' => $operatorMethod,
            'value' => $value,
            'subOperator' => $subOperator,
        ];
    }

    public function filter(array $filters)
    {
        $this->builder->where(function (Builder $query) use ($filters) {
            foreach ($filters as $column => $value) {
                // Проверяем, что по этой колонке можно фильтровать
                if (!in_array($column, $this->model::getFilterableColumns()))
                    throw new \RuntimeException("Поле $column не указано в доступных для фильтрации в " . $this->builder->getModel()::class);

                // Если существует кастомный метод, используем его
                $methodName = Str::camel('filter_' . str_replace('.', '_', $column));
                if (method_exists($this, $methodName)) {
                    $this->{$methodName}($query, $value);
                    continue;
                }

                // Проверяем и нормализируем значение
                $prepare = $this->prepareFilter($column, $value);
                $queryMethod = $prepare['method'];
                $queryValue = $prepare['value'];
                $querySubOperator = $prepare['subOperator'];

                // Если это связь
                if (str_contains($column, '.')) {
                    $relation = $this->model->splitRelation($column)['relation'];
                    $column = $this->model->splitRelation($column)['column'];

                    $query->whereHas($relation, function ($query) use ($column, $queryMethod, $queryValue, $querySubOperator) {
                        if ($querySubOperator === null)
                            $query->{$queryMethod}($column, $queryValue);
                        else
                            $query->{$queryMethod}($column, $querySubOperator, $queryValue);
                    });

                    continue;
                }

                // Если это простая колонка
                if ($this->model->hasColumn($column)) {
                    if ($querySubOperator === null)
                        $query->{$queryMethod}($column, $queryValue);
                    else
                        $query->{$queryMethod}($column, $querySubOperator, $queryValue);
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
            $methodName = Str::camel('sort_' . str_replace('.', '_', $column));

            // Проверяем, что по этой колонке можно фильтровать
            if (!in_array($column, $this->model::getSortableColumns()) and !method_exists($this, $methodName))
                throw new \RuntimeException("Поле $column не указано в доступных для сортировки в " . $this->builder->getModel()::class);

            // Если существует кастомный метод, используем его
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
