<?php

namespace App\Models\Base;

use App\Classes\BaseModel;

class UserTableParam extends BaseModel
{
    //

    ### Настройки
    ##################################################
    protected $table = 'base__user_table_params';

    protected $fillable = [
        'model',
        'user_id',
        'is_http',
        'filters',
        'sort',
        'page'
    ];

    protected $casts = [
        'filters' => 'array',
        'sort' => 'array',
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
        array $sort,
        array $filters,
        int $page
    ) {
        self::query()
            ->where('user_id', user()->id)
            ->where('model', $modelClass)
            ->where('is_http', request()->ajax() and !request()->inertia())
            ->update([
                'sort' => $sort,
                'filters' => $filters,
                'page' => $page,
            ]);
    }

    ### Связи
    ##################################################
    //
}
