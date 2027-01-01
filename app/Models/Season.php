<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Season extends Model
{
    protected $fillable = [
        'name',
        'starts_on',
        'ends_on',
        'active_slot',
        'initial_score',
        'ranking_win_points',
        'ranking_draw_points',
        'ranking_loss_points',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'active_slot' => 'integer',
            'initial_score' => 'integer',
            'ranking_win_points' => 'integer',
            'ranking_draw_points' => 'integer',
            'ranking_loss_points' => 'integer',
            'closed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (self $season): void {
            if ($season->getOriginal('closed_at') !== null || (int) $season->getOriginal('active_slot') !== 1) {
                throw \Illuminate\Validation\ValidationException::withMessages(['season' => 'Arsip musim terkunci permanen.']);
            }
        });
        static::deleting(function (): void {
            throw \Illuminate\Validation\ValidationException::withMessages(['season' => 'Musim tidak dapat dihapus.']);
        });
    }

    public static function activeOrNull(): ?self
    {
        return static::query()->where('active_slot', 1)->first();
    }

    public static function active(): self
    {
        return static::query()
            ->where('active_slot', 1)
            ->firstOrFail();
    }

    public function isActive(): bool
    {
        return $this->active_slot === 1;
    }

    public function rankingPoints(): array
    {
        if ($this->isActive()) {
            return MatchRule::rankingPoints();
        }

        return [
            'win' => $this->ranking_win_points,
            'draw' => $this->ranking_draw_points,
            'loss' => $this->ranking_loss_points,
        ];
    }

    public function playerSeasons(): HasMany
    {
        return $this->hasMany(PlayerSeason::class);
    }
}
