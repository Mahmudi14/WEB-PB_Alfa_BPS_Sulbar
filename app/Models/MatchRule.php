<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchRule extends Model
{
    protected $table = 'match_rules';

    protected $fillable = [
        'ranking_win_points',
        'ranking_draw_points',
        'ranking_loss_points',
    ];

    protected function casts(): array
    {
        return [
            'ranking_win_points' => 'integer',
            'ranking_draw_points' => 'integer',
            'ranking_loss_points' => 'integer',
        ];
    }

    public static function current(): self
    {
        return static::query()->findOrFail(1);
    }

    public static function rankingPoints(): array
    {
        $rules = static::current();

        return [
            'win' => $rules->ranking_win_points,
            'draw' => $rules->ranking_draw_points,
            'loss' => $rules->ranking_loss_points,
        ];
    }
}
