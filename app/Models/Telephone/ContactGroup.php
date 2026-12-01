<?php

namespace App\Models\Telephone;

use App\Classes\BasePivotModel;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactGroup extends BasePivotModel
{
    use SoftDeletes;

    protected $table = 'telephone__contact_pivot_group';

    protected $fillable = [
        'group_id',
        'contact_id'
    ];
}
