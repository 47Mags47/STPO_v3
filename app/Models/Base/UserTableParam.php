<?php

namespace App\Models\Base;

use App\Classes\BaseModel;

class UserTableParam extends BaseModel
{
    //

    ### Настройки
    ##################################################
    protected $table = 'base__user_table_params';

    public static array $columns = [
        'model' => [
            'fillable' => true,
        ],
        'user_id' => [
            'fillable' => true,
        ],
        'is_http' => [
            'fillable' => true,
        ],
        'filters' => [
            'fillable' => true,
            'cast' => 'array'
        ],
        'sort' => [
            'fillable' => true,
            'cast' => 'array'
        ],
        'page' => [
            'fillable' => true,
        ],
    ];

    ### Методы
    ##################################################
    public static function getParams(string $modelClass)
    {
        return self::firstOrCreate([
            'user_id' => user()->id,
            'model' => $modelClass,
            'is_http' => request()->ajax() and !request()->inertia()
        ], [
            'sort' => null,
            'filters' => null,
            'page' => 1
        ]);
    }

    public static function setParams(
        string $modelClass,
        string|array $sort,
        array $filters,
        int $page
    ) {
        self::query()
            ->where('user_id', user()->id)
            ->where('model', $modelClass)
            ->where('is_http', request()->ajax() and !request()->inertia())
            ->update([
                'sort' => is_array($sort) ? $sort : [$sort => 'asc'],
                'filters' => $filters,
                'page' => $page,
            ]);
    }

    ### Связи
    ##################################################
    //
}
