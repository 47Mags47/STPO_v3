<?php

namespace App\Models\Telephone;

use App\Classes\BasePivotModel;

class ContactGroup extends BasePivotModel
{
    public $incrementing = true;

    protected $table = 'telephone__contact_pivot_group';

    protected $fillable = [
        'group_id',
        'contact_id',
    ];
}
