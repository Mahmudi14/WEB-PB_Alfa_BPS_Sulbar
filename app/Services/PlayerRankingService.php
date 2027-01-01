<?php

namespace App\Services;

use App\Models\Player;
use App\Models\Season;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class PlayerRankingService
{
    public function all()
    {
        return $this->forActiveSeason(Season::active());
    }

    public function forActiveSeason(
        Season $season,
        bool $includeInactive = false,
        ?array $points = null
    ) {
        if (!$season->isActive()) {
            throw new \InvalidArgumentException(
                'Gunakan arsip untuk musim yang sudah ditutup.'
            );
        }

        $points ??= $season->rankingPoints();

        /*
        |--------------------------------------------------------------------------
        | PERTANDINGAN REGULER
        |--------------------------------------------------------------------------
        */

        $regular = $this->filterSeason(
            CompletedMatchQuery::verifiedRegular(),
            'm.played_on',
            $season
        )
            ->join(
                'match_participants as mp',
                'mp.match_id',
                '=',
                'm.id'
            )
            ->whereNotNull('mp.player_id')
            ->whereIn('mp.team', ['a', 'b'])
            ->select('mp.player_id')
            ->selectRaw("
                CASE
                    WHEN m.result = 'seri' THEN 'draw'
                    WHEN m.result = mp.team THEN 'win'
                    ELSE 'loss'
                END AS outcome
            ");

        /*
        |--------------------------------------------------------------------------
        | PERTANDINGAN TURNAMEN TIM A
        |--------------------------------------------------------------------------
        */

        $tournamentA = $this->filterSeason(
            CompletedMatchQuery::verifiedTournament(),
            'tf.played_on',
            $season
        )
            ->join('tournament_entry_players as tep', function ($join) {
                $join->on(
                    'tep.entry_id',
                    '=',
                    'tf.a_entry_id'
                )->on(
                    'tep.tournament_id',
                    '=',
                    'tf.tournament_id'
                );
            })
            ->select('tep.player_id')
            ->selectRaw("
                CASE
                    WHEN tf.result = 'draw' THEN 'draw'
                    WHEN tf.result = 'a' THEN 'win'
                    ELSE 'loss'
                END AS outcome
            ");

        /*
        |--------------------------------------------------------------------------
        | PERTANDINGAN TURNAMEN TIM B
        |--------------------------------------------------------------------------
        */

        $tournamentB = $this->filterSeason(
            CompletedMatchQuery::verifiedTournament(),
            'tf.played_on',
            $season
        )
            ->join('tournament_entry_players as tep', function ($join) {
                $join->on(
                    'tep.entry_id',
                    '=',
                    'tf.b_entry_id'
                )->on(
                    'tep.tournament_id',
                    '=',
                    'tf.tournament_id'
                );
            })
            ->select('tep.player_id')
            ->selectRaw("
                CASE
                    WHEN tf.result = 'draw' THEN 'draw'
                    WHEN tf.result = 'b' THEN 'win'
                    ELSE 'loss'
                END AS outcome
            ");

        /*
        |--------------------------------------------------------------------------
        | GABUNGKAN SELURUH HASIL PERTANDINGAN
        |--------------------------------------------------------------------------
        */

        $all = $regular
            ->unionAll($tournamentA)
            ->unionAll($tournamentB);

        $stats = DB::query()
            ->fromSub($all, 'hasil')
            ->select('hasil.player_id')
            ->selectRaw('COUNT(*) AS played_count')
            ->selectRaw("
                SUM(
                    CASE WHEN outcome = 'win'
                    THEN 1 ELSE 0 END
                ) AS wins
            ")
            ->selectRaw("
                SUM(
                    CASE WHEN outcome = 'draw'
                    THEN 1 ELSE 0 END
                ) AS draws
            ")
            ->selectRaw("
                SUM(
                    CASE WHEN outcome = 'loss'
                    THEN 1 ELSE 0 END
                ) AS losses
            ")
            ->groupBy('hasil.player_id');

        /*
        |--------------------------------------------------------------------------
        | HITUNG POIN PEMAIN
        |--------------------------------------------------------------------------
        */

        $query = Player::query()
            ->with('user');

        if ($includeInactive) {
            $query->withTrashed();
        }

        $players = $query
            ->leftJoinSub(
                $stats,
                'stats',
                fn($join) => $join->on(
                    'players.id',
                    '=',
                    'stats.player_id'
                )
            )
            ->select('players.*')
            ->selectRaw("
                COALESCE(stats.played_count, 0)
                AS played_count
            ")
            ->selectRaw("
                COALESCE(stats.wins, 0) AS wins
            ")
            ->selectRaw("
                COALESCE(stats.draws, 0) AS draws
            ")
            ->selectRaw("
                COALESCE(stats.losses, 0) AS losses
            ")
            ->selectRaw("
                (
                    players.initial_score
                    + COALESCE(stats.wins, 0) * ?
                    + COALESCE(stats.draws, 0) * ?
                    + COALESCE(stats.losses, 0) * ?
                ) AS total_score
            ", [
                $points['win'],
                $points['draw'],
                $points['loss'],
            ])
            ->orderByDesc('total_score')
            ->orderByDesc('wins')
            ->orderByDesc('draws')
            ->orderBy('losses')
            ->orderBy('players.name')
            ->orderBy('players.id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | RANKING PUTRA DAN PUTRI
        |--------------------------------------------------------------------------
        */

        $positions = [
            'L' => 0,
            'P' => 0,
        ];

        foreach ($players as $player) {
            $player->rank_position = null;

            if (
                $player->trashed()
                || !array_key_exists(
                    $player->gender,
                    $positions
                )
            ) {
                continue;
            }

            $player->rank_position =
                ++$positions[$player->gender];
        }

        return $players;
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER PERTANDINGAN BERDASARKAN MUSIM
    |--------------------------------------------------------------------------
    */

    private function filterSeason(
        Builder $query,
        string $column,
        Season $season
    ): Builder {
        $query->where(str_replace('played_on', 'season_id', $column), $season->id);
        if ($season->starts_on !== null) {
            $query->where(
                $column,
                '>=',
                $season->starts_on->toDateString()
            );
        }

        if ($season->ends_on !== null) {
            $query->where(
                $column,
                '<=',
                $season->ends_on->toDateString()
            );
        }

        return $query;
    }
}
