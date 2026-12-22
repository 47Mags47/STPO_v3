<?php

namespace App\Classes;

use App\Classes\Filter;
use App\Models\Base\UserTableParam;
use App\Traits\ModelMethods;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

abstract class BaseModel extends Model
{
    use ModelMethods;

    public static array $searcheableColumns = [
        'code',
        'name',
        'number'
    ];

    public static array $filters = [];
    public static array $filterableColumns = [];
    public static array $filterOperators = [];

    public static array $sort = ['id' => 'desc'];
    public static array $sortableColumns = ['id', 'created_at', 'updated_at'];

    ### SCOPES
    ##################################################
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
        null|string|array $sort = ['id' => 'desc'],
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

        if(request()->has('filters'))
            $filterParam = request()->input('filters') ?? [];

        if($filterParam === null and $useStash)
            $filterParam = $stash->filters;

        if ($filterParam === null)
            $filterParam = $filters;

        if ($filterParam === null)
            $filterParam = self::$filters;

        if ($filterParam !== null)
            $query = $query->filter($filterParam);

        // sort
        $sortParam = request()->input('sort');

        if($sortParam === null and $useStash and !request()->has('sort'))
            $sortParam = $stash->sort;

        if ($sortParam === null)
            $sortParam = $sort;

        if ($sortParam === null)
            $sortParam = self::$sort;

        if ($sortParam !== null)
            $query = $query->sort($sortParam);

        // paginate or get
        $pageParam = request()->input('page');

        if($pageParam === null and (request()->has('sort') or request()->has('filters') or request()->has('search')))
            $pageParam = 1;

        if($pageParam === null and $useStash)
            $pageParam = $stash->page;

        if($pageParam === null)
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
            $resourcecollection = self::getGuessNames('resource')
                ? self::getGuessNames('resource')::collection($queryResult)
                : $queryResult->toResourceCollection();
        }

        // сохраняю параметры в БД
        UserTableParam::setParams(static::class, $sortParam, $filterParam, $page);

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
        return self::getGuessNames('filter')
            ? new (self::getGuessNames('filter'))($builder)->search($search)
            : new Filter($builder)->search($search);
    }

    public static function scopeFilter(Builder $builder, array $filters): Builder
    {
        return self::getGuessNames('filter')
            ? new (self::getGuessNames('filter'))($builder)->filter($filters)
            : new Filter($builder)->filter($filters);
    }

    public static function scopeSort(Builder $builder, string|array|null $sort = ['id' => 'desc']): Builder
    {
        return self::getGuessNames('filter')
            ? new (self::getGuessNames('filter'))($builder)->sort($sort)
            : new Filter($builder)->sort($sort);
    }

    ### Методы
    ##################################################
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
            'factory'           => self::getClassKnowingFolderAndEnding('Database\\Factories', $relativeNamespace, 'Factory'),
            'localseeder'       => self::getClassKnowingFolderAndEnding('Database\\Seeders\\Local', $relativeNamespace, 'Seeder'),
            'prodseeder'        => self::getClassKnowingFolderAndEnding('Database\\Seeders\\Prod', $relativeNamespace, 'Seeder'),
            'filter'            => self::getClassKnowingFolderAndEnding('App\\Filters', $relativeNamespace, 'Filter'),
            'controller'        => self::getClassKnowingFolderAndEnding('App\\Http\\Controllers', $relativeNamespace, 'Controller'),
            'policy'            => self::getClassKnowingFolderAndEnding('App\\Policies', $relativeNamespace, 'Policy'),
            'storerequest'      => self::getClassKnowingFolderAndEnding('App\\Http\\Requests', 'Store' . $relativeNamespace, 'Request'),
            'updaterequest'     => self::getClassKnowingFolderAndEnding('App\\Http\\Requests', 'Update' . $relativeNamespace, 'Request'),
            'resource'          => self::getClassKnowingFolderAndEnding('App\\Http\\Resources', $relativeNamespace, 'Resource'),
        ];

        return $name !== null
            ? $names[$name]
            : $names;
    }

    public static function randomOrCreate(array $attributes = [])
    {
        return self::count() > 0
            ? self::all()->random()
            : self::factory()->create($attributes);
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

    public function hasColumn(string $column): bool
    {
        return Schema::hasColumn($this->getTable(), $column);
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
}
