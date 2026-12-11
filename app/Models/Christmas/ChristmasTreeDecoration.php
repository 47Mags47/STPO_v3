<?php

namespace App\Models\Christmas;

use App\Models\Base\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChristmasTreeDecoration extends Model
{
    protected $table = 'christmas__tree_decorations';

    protected $fillable = [
        'tree_id',
        'user_id',
        'decoration',
        'position',
    ];

    ### Связи
    ##################################################
    public function tree(): BelongsTo
    {
        return $this->belongsTo(ChristmasTree::class, 'tree_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
