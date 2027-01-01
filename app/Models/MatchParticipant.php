<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchParticipant extends Model
{
    protected $fillable = [
        'match_id',
        'player_id',
        'guest_name',
        'team',
        'slot',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(
            BadmintonMatch::class,
            'match_id'
        );
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class)
            ->withTrashed();
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->player_id && $this->match?->season_id) {
            $name = PlayerSeason::query()->where('season_id', $this->match->season_id)
                ->where('player_id', $this->player_id)->value('player_name');
            if ($name !== null) return $name;
        }
        return $this->player?->name
            ?? $this->guest_name
            ?? 'Pemain Luar';
    }
}
