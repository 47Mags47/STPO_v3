<?php

namespace App\Models\Christmas;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChristmasTree extends Model
{
    protected $table = 'christmas__trees';

    protected $fillable = [
        'started_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'date',
            'ended_at' => 'date',
        ];
    }

    ### Методы
    ##################################################
    public static function getCurrentTree(): self
    {
        $year = now()->month === 1
            ? now()->year - 1
            : now()->year;

        return self::firstOrCreate(
            [
                'started_at' => "{$year}-12-01",
                'ended_at' => ($year + 1) . '-01-31',
            ]
        );
    }

    ### Связи
    ##################################################
    public function decorations(): HasMany
    {
        return $this->hasMany(ChristmasTreeDecoration::class, 'tree_id');
    }
}
