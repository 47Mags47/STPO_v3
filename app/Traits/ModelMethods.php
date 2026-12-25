<?php

namespace App\Traits;

use App\Classes\Filter;
use App\Models\Base\UserTableParam;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Override;

trait ModelMethods
{
    /**
     * Декларация колонок модели — единый источник правды.
     * Переопределяется в наследниках.
     */
    public static array $columns = [
        'id' => [
            'sortable' => true,
        ],
    ];

    /** Значения флагов по умолчанию, если колонка их не указала */
    protected static array $defaultColumnProperty = [
        'fillable'      => false,
        'sortable'      => false,
        'filterable'    => false,
        'searchable'    => false,
        'hidden'        => false,
        'cast'          => null
    ];

    public static function getTableName()
    {
        return with(new static)->getTable();
    }

    public function getFillableAttributes(): array
    {
        $fillable = new $this()->getFillable();
        if (array_search('*', $fillable) !== false)
            unset($fillable[array_search('*', $fillable)]);

        $attributes = [];
        foreach ($fillable as $attribute) {
            $attributes[$attribute] = $this->$attribute;
        }

        return $attributes;
    }


    /** Колонки с установленным флагом */
    public static function getColumnsWhere(string $flag): array
    {
        return collect(static::$columns)
            ->filter(fn($column) => $column[$flag] ?? static::$defaultColumnProperty[$flag])
            ->keys()
            ->all();
    }

    #[Override]
    public function getFillable(): array
    {
        return static::getColumnsWhere('fillable');
    }

    #[Override]
    public function getHidden(): array
    {
        return static::getColumnsWhere('hidden');
    }

    #[Override]
    protected function casts(): array
    {
        return array_merge(parent::casts(), static::getCastsFromColumns());
    }

    public function splitRelation(string $key): array
    {
        $parts = explode('.', $key);
        $column = array_pop($parts);

        return [
            'relation' => implode('.', $parts),
            'column' => $column
        ];
    }

    public function hasColumn(string $column): bool
    {
        return Schema::hasColumn($this->getTable(), $column);
    }

    /** Касты из декларации колонок: имя колонки => тип */
    public static function getCastsFromColumns(): array
    {
        return collect(static::$columns)
            ->reject(fn($_, $key) => str_contains($key, '.')) // Защита от колонок - связей
            ->filter(fn($column) => ($column['cast'] ?? static::$defaultColumnProperty['cast']) !== null)
            ->map(fn($column) => $column['cast'])
            ->all();
    }

    private static function getClassKnowingFolderAndEnding(string $namespace, string $class, string $ending = ''): string|bool
    {
        $path = base_path($namespace . '\\' . $class . $ending);
        $path = str_replace('\\', '/', $path);
        $path = str_replace('/App/', '/app/', $path);
        $path = $path . '.php';

        if (!file_exists($path))
            return false;

        if (class_exists($namespace . '\\' . $class . $ending))
            return $namespace . '\\' . $class . $ending;

        if (class_exists($namespace . '\\' . $class))
            return $namespace . '\\' . $class;

        return false;
    }

    protected static function getGuessNames(?string $name = null): array| string| bool
    {
        $modelClass = static::class;

        if (! Str::contains($modelClass, '\\Models\\')) {
            return [];
        }

        $relativeNamespace = Str::after($modelClass, '\\Models\\');
        $path = Str::before($modelClass, 'App\\Models');

        $names = [
            'class'             => $modelClass,
            'className'         => $relativeNamespace,
            'path'              => $path,
            'factory'           => static::getClassKnowingFolderAndEnding('Database\\Factories', $relativeNamespace, 'Factory'),
            'localseeder'       => static::getClassKnowingFolderAndEnding('Database\\Seeders\\Local', $relativeNamespace, 'Seeder'),
            'prodseeder'        => static::getClassKnowingFolderAndEnding('Database\\Seeders\\Prod', $relativeNamespace, 'Seeder'),
            'filter'            => static::getClassKnowingFolderAndEnding('App\\Filters', $relativeNamespace, 'Filter'),
            'controller'        => static::getClassKnowingFolderAndEnding('App\\Http\\Controllers', $relativeNamespace, 'Controller'),
            'policy'            => static::getClassKnowingFolderAndEnding('App\\Policies', $relativeNamespace, 'Policy'),
            'storerequest'      => static::getClassKnowingFolderAndEnding('App\\Http\\Requests', 'Store' . $relativeNamespace, 'Request'),
            'updaterequest'     => static::getClassKnowingFolderAndEnding('App\\Http\\Requests', 'Update' . $relativeNamespace, 'Request'),
            'resource'          => static::getClassKnowingFolderAndEnding('App\\Http\\Resources', $relativeNamespace, 'Resource'),
        ];

        return $name !== null
            ? $names[$name]
            : $names;
    }

    ### SORT, FILTER AND SEARCH
    ##################################################
    public static array $filters = [];

    public static array $sort = ['id' => 'desc'];

    public static function getSortableColumns(): array
    {
        return static::getColumnsWhere('sortable');
    }

    public static function getFilterableColumns(): array
    {
        return static::getColumnsWhere('filterable');
    }

    public static function getFilterOperators(): array
    {
        $columns = array_filter(static::$columns, fn($column) => array_key_exists('operator', $column));
        $operators = [];

        foreach ($columns as $key => $value) {
            $operators[$key] = $value['operator'];
        }

        return $operators;
    }

    public static function getSearchableColumns(): array
    {
        return static::getColumnsWhere('searchable');
    }

    /**
     * Возвращает отфильтрованный и отсортированный ресурс
     *
     * @param string|array|null $sort
     * @param ?string $search
     * @param ?array $filters
     * @param ?bool $withTrashed
     * @param ?int $paginate
     * @param ?string $resourceClass
     * @return ResourceCollection Отфильтрованный и отсортированный ресурс
     */
    public static function scopeGetResource(
        Builder $query,
        null|string|array $sort = null,
        ?string $search = null,
        ?array $filters = [],
        ?bool $useStash = true,
        ?bool $withTrashed = false,
        ?int $page = 1,
        ?int $paginate = 25,
        ?string $resourceClass = null
    ): ResourceCollection {
        if ($withTrashed)
            $query = $query->withTrashed();

        $stash = UserTableParam::getParams(static::class);

        // search
        $search = request()->input('search', $search);

        if ($search !== null)
            $query = $query->search($search);

        // filter
        $filterParam = null;

        if (request()->has('filters'))
            $filterParam = request()->input('filters') ?? [];

        if ($filterParam === null and $useStash)
            $filterParam = $stash->filters;

        if ($filterParam === null)
            $filterParam = $filters;

        if ($filterParam === null)
            $filterParam = static::$filters;

        if ($filterParam !== null)
            $query = $query->filter($filterParam);

        // sort
        $sortParam = request()->input('sort');

        if ($sortParam === null and $useStash and !request()->has('sort'))
            $sortParam = $stash->sort;

        if ($sortParam === null)
            $sortParam = $sort;

        if ($sortParam === null)
            $sortParam = static::$sort;

        if ($sortParam !== null)
            $query = $query->sort($sortParam);

        // paginate or get
        $pageParam = request()->input('page');

        if ($pageParam === null and (request()->has('sort') or request()->has('filters') or request()->has('search')))
            $pageParam = 1;

        if ($pageParam === null and $useStash)
            $pageParam = $stash->page;

        if ($pageParam === null)
            $pageParam = $page;

        $queryResult = $paginate !== null
            ? $query->paginate($paginate, page: (int) $pageParam)
            : $query->get();

        // resource
        if ($resourceClass !== null) {
            if (!class_exists($resourceClass))
                throw new \RuntimeException("Класс ресурса $resourceClass не найден");

            $resourcecollection = $resourceClass::collection($queryResult);
        } else {
            $resourcecollection = static::getGuessNames('resource')
                ? static::getGuessNames('resource')::collection($queryResult)
                : $queryResult->toResourceCollection();
        }

        // сохраняю параметры в БД
        UserTableParam::setParams(static::class, $sortParam, $filterParam, $pageParam);

        // Добавляю meta
        $resourcecollection->additional([
            'meta' => [
                'sort'    => $sortParam,
                'filters' => $filterParam,
            ],
        ]);

        // Возвращаю ресурс
        return $resourcecollection;
    }

    public static function scopeSearch(Builder $builder, string $search): Builder
    {
        return static::getGuessNames('filter')
            ? new (static::getGuessNames('filter'))($builder)->search($search)
            : new Filter($builder)->search($search);
    }

    public static function scopeFilter(Builder $builder, array $filters): Builder
    {
        return static::getGuessNames('filter')
            ? new (static::getGuessNames('filter'))($builder)->filter($filters)
            : new Filter($builder)->filter($filters);
    }

    public static function scopeSort(Builder $builder, string|array|null $sort = ['id' => 'desc']): Builder
    {
        return static::getGuessNames('filter')
            ? new (static::getGuessNames('filter'))($builder)->sort($sort)
            : new Filter($builder)->sort($sort);
    }


}
