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
    public static function getCurrentTree(): ?self
    {
        $today = today();

        // Если сегодняшний месяц isChristmas = null | не праздник
        if (!in_array($today->month, [1, 12])) {
            return null;
        }

        $year = $today->month === 1
            ? $today->year - 1
            : $today->year;

        return self::firstOrCreate([
            'started_at' => now()->setDate($year, 12, 1)->format('Y-m-d'),
            'ended_at' => now()->setDate($year + 1, 1, 31)->format('Y-m-d'),
        ]);
    }

    ### Связи
    ##################################################
    public function decorations(): HasMany
    {
        return $this->hasMany(ChristmasTreeDecoration::class, 'tree_id');
    }
}
