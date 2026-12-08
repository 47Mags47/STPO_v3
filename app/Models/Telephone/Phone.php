<?php

namespace App\Models\Telephone;

use App\Classes\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Phone extends BaseModel
{
    use HasFactory;

    protected $table = 'telephone__phones';

    protected $fillable = [
        'contact_id',
        'type_id',
        'number',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(PhoneType::class, 'type_id');
    }
}
