<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayerSeason extends Model
{
    protected $fillable = [
        'season_id',
        'player_id',
        'player_name',
        'gender',
        'initial_score',
        'played_count',
        'wins',
        'draws',
        'losses',
        'total_score',
        'rank_position',
    ];

    protected function casts(): array
    {
        return [
            'initial_score' => 'integer',
            'played_count' => 'integer',
            'wins' => 'integer',
            'draws' => 'integer',
            'losses' => 'integer',
            'total_score' => 'integer',
            'rank_position' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $row): void {
            $ids = array_unique(array_filter([(int) $row->season_id, (int) $row->getOriginal('season_id')]));
            foreach ($ids as $id) {
                if (!Season::query()->whereKey($id)->where('active_slot', 1)->whereNull('closed_at')->exists()) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['season' => 'Snapshot musim terkunci.']);
                }
            }
        });
        static::deleting(function (self $row): void {
            if (!Season::query()->whereKey($row->season_id)->where('active_slot', 1)->whereNull('closed_at')->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages(['season' => 'Snapshot musim terkunci.']);
            }
        });
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class)
            ->withTrashed();
    }
}
