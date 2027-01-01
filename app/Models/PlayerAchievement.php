<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayerAchievement extends Model
{
    protected $fillable = [
        'player_id',
        'season_id',
        'tournament_id',
        'source_type',
        'source_key',
        'placement',
        'title',
        'description',
        'awarded_on',
    ];

    protected function casts(): array
    {
        return [
            'player_id' => 'integer',
            'season_id' => 'integer',
            'tournament_id' => 'integer',
            'placement' => 'integer',
            'awarded_on' => 'date',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI PEMAIN
    |--------------------------------------------------------------------------
    */

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class)
            ->withTrashed();
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI MUSIM
    |--------------------------------------------------------------------------
    */

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI TURNAMEN
    |--------------------------------------------------------------------------
    */

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }
}
