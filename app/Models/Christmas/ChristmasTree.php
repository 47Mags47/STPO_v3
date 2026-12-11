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
        $today = today();

        $tree = self::whereBetween($today, [
            'started_at',
            'ended_at',
        ])->first();

        if ($tree)
            return $tree;

        // Если сейчас январь 2027 года, ёлка началась в декабре 2026 года.
        // Если сейчас декабрь 2026 года, ёлка началась в декабре 2026 года.
        $year = $today->month === 1
            ? $today->year - 1
            : $today->year;

        return self::create([
            'started_at' => now()->setYear($year)->month(12)->startOfMonth(),
            'ended_at'   => now()->setYear($year + 1)->month(1)->endOfMonth(),
        ]);
    }

    ### Связи
    ##################################################
    public function decorations(): HasMany
    {
        return $this->hasMany(ChristmasTreeDecoration::class, 'tree_id');
    }
}
