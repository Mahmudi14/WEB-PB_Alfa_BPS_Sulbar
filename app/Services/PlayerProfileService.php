<?php

namespace App\Services;

use App\Models\Player;
use App\Models\PlayerAchievement;
use App\Models\PlayerSeason;
use App\Models\Season;
use Illuminate\Support\Facades\DB;

class PlayerProfileService
{
    public function __construct(
        private PlayerRankingService $rankingService
    ) {}


    /*
    |--------------------------------------------------------------------------
    | PROFIL LENGKAP PEMAIN
    |--------------------------------------------------------------------------
    */

    public function get(int $playerId): array
    {
        $player = Player::withTrashed()
            ->findOrFail($playerId);


        /*
        |--------------------------------------------------------------------------
        | RIWAYAT MUSIM
        |--------------------------------------------------------------------------
        */

        $archives = PlayerSeason::query()

            ->with('season')

            ->where(
                'player_id',
                $player->id
            )

            ->whereHas(
                'season',
                function ($query) {

                    $query->whereNull('active_slot')

                        ->whereNotNull('closed_at');
                }
            )

            ->orderByDesc('season_id')

            ->get();


        /*
         * Pemain nonaktif hanya bisa dilihat jika
         * pernah tampil pada klasemen arsip publik.
         */

        abort_if(

            $player->trashed()

                && !$archives->contains(
                    fn(PlayerSeason $row) =>
                    $row->rank_position !== null
                ),

            404

        );


        /*
        |--------------------------------------------------------------------------
        | STATISTIK MUSIM AKTIF
        |--------------------------------------------------------------------------
        */

        $activeSeason = Season::activeOrNull();
        $current = $activeSeason ? $this->rankingService->forActiveSeason($activeSeason, $player->trashed())->firstWhere('id', $player->id) : null;
        $lifetime = $this->lifetimeStats($player->id);
        $currentSeason = $current ? [
            'season_id' => (int) $activeSeason->id,
            'name' => $activeSeason->name,
            'is_active' => true,
            'gender' => $player->gender,
            'rank_position' => $current->rank_position === null ? null : (int) $current->rank_position,
            'total_score' => $player->trashed() ? null : (int) $current->total_score,
            ...$this->formatStats($current),
        ] : null;

        /*
        |--------------------------------------------------------------------------
        | FORMAT RIWAYAT MUSIM
        |--------------------------------------------------------------------------
        */

        $history = $archives

            ->map(function (PlayerSeason $row) {

                return [

                    'season_id' =>
                    (int) $row->season_id,

                    'name' =>
                    $row->season->name,

                    'is_active' =>
                    false,

                    'gender' =>
                    $row->gender,

                    'rank_position' =>
                    $row->rank_position === null

                        ? null

                        : (int) $row->rank_position,

                    'total_score' =>
                    (int) $row->total_score,

                    ...$this->formatStats($row),

                ];
            })

            ->values()

            ->all();


        /*
        |--------------------------------------------------------------------------
        | HASIL AKHIR PROFIL
        |--------------------------------------------------------------------------
        */

        $seasonHistory = $currentSeason ? [$currentSeason, ...$history] : $history;
        $currentSeason ??= $history[0] ?? [
            'season_id' => null,
            'name' => 'Tidak ada musim aktif',
            'is_active' => false,
            'gender' => $player->gender,
            'rank_position' => null,
            'total_score' => null,
            'played_count' => 0,
            'wins' => 0,
            'draws' => 0,
            'losses' => 0,
            'win_rate' => 0.0,
        ];
        return [

            'player' => [

                'id' =>
                (int) $player->id,

                'name' =>
                $player->name,

                'gender' =>
                $player->gender,

                'gender_label' =>
                $player->gender === 'P'

                    ? 'Perempuan'

                    : 'Laki-laki',

                'is_active' =>
                !$player->trashed(),

            ],


            'lifetime' =>
            $lifetime,


            'current_season' =>
            $currentSeason,


            'season_history' => $seasonHistory,


            /*
             * PRESTASI PEMAIN
             */

            'achievements' =>
            $this->achievements(
                $player->id
            ),

        ];
    }


    /*
    |--------------------------------------------------------------------------
    | AMBIL PRESTASI PEMAIN
    |--------------------------------------------------------------------------
    */

    private function achievements(
        int $playerId
    ): array {

        return PlayerAchievement::query()

            ->where(
                'player_id',
                $playerId
            )

            ->orderByDesc('awarded_on')

            ->orderBy('placement')

            ->orderByDesc('id')

            ->get()

            ->map(
                fn(PlayerAchievement $row) => [

                    'title' =>
                    $row->title,

                    'description' =>
                    $row->description,

                    'placement' =>
                    $row->placement,

                    'source_type' =>
                    $row->source_type,

                    'awarded_on' =>
                    $row->awarded_on?->toDateString(),

                ]
            )

            ->all();
    }


    /*
    |--------------------------------------------------------------------------
    | STATISTIK SEPANJANG MASA
    |--------------------------------------------------------------------------
    */

    private function lifetimeStats(
        int $playerId
    ): array {

        /*
        |--------------------------------------------------------------------------
        | PERTANDINGAN REGULER
        |--------------------------------------------------------------------------
        */

        $regular = CompletedMatchQuery::verifiedRegular()

            ->join(
                'match_participants as mp',
                'mp.match_id',
                '=',
                'm.id'
            )

            ->where(
                'mp.player_id',
                $playerId
            )

            ->whereIn(
                'mp.team',
                ['a', 'b']
            )

            ->selectRaw("
                CASE
                    WHEN m.result = 'seri' THEN 'draw'
                    WHEN m.result = mp.team THEN 'win'
                    ELSE 'loss'
                END AS outcome
            ");


        /*
        |--------------------------------------------------------------------------
        | TURNAMEN TIM A
        |--------------------------------------------------------------------------
        */

        $tournamentA = CompletedMatchQuery::verifiedTournament()

            ->join(
                'tournament_entry_players as tep',
                function ($join) {

                    $join->on(
                        'tep.entry_id',
                        '=',
                        'tf.a_entry_id'
                    )->on(
                        'tep.tournament_id',
                        '=',
                        'tf.tournament_id'
                    );
                }
            )

            ->where(
                'tep.player_id',
                $playerId
            )

            ->selectRaw("
                CASE
                    WHEN tf.result = 'draw' THEN 'draw'
                    WHEN tf.result = 'a' THEN 'win'
                    ELSE 'loss'
                END AS outcome
            ");


        /*
        |--------------------------------------------------------------------------
        | TURNAMEN TIM B
        |--------------------------------------------------------------------------
        */

        $tournamentB = CompletedMatchQuery::verifiedTournament()

            ->join(
                'tournament_entry_players as tep',
                function ($join) {

                    $join->on(
                        'tep.entry_id',
                        '=',
                        'tf.b_entry_id'
                    )->on(
                        'tep.tournament_id',
                        '=',
                        'tf.tournament_id'
                    );
                }
            )

            ->where(
                'tep.player_id',
                $playerId
            )

            ->selectRaw("
                CASE
                    WHEN tf.result = 'draw' THEN 'draw'
                    WHEN tf.result = 'b' THEN 'win'
                    ELSE 'loss'
                END AS outcome
            ");


        /*
        |--------------------------------------------------------------------------
        | GABUNGKAN HASIL PERTANDINGAN
        |--------------------------------------------------------------------------
        */

        $all = $regular

            ->unionAll($tournamentA)

            ->unionAll($tournamentB);


        /*
        |--------------------------------------------------------------------------
        | HITUNG TOTAL STATISTIK
        |--------------------------------------------------------------------------
        */

        $stats = DB::query()

            ->fromSub(
                $all,
                'hasil'
            )

            ->selectRaw("
                COUNT(*) AS played_count
            ")

            ->selectRaw("
                COALESCE(
                    SUM(
                        CASE
                            WHEN outcome = 'win'
                            THEN 1
                            ELSE 0
                        END
                    ),
                    0
                ) AS wins
            ")

            ->selectRaw("
                COALESCE(
                    SUM(
                        CASE
                            WHEN outcome = 'draw'
                            THEN 1
                            ELSE 0
                        END
                    ),
                    0
                ) AS draws
            ")

            ->selectRaw("
                COALESCE(
                    SUM(
                        CASE
                            WHEN outcome = 'loss'
                            THEN 1
                            ELSE 0
                        END
                    ),
                    0
                ) AS losses
            ")

            ->first();


        return $this->formatStats($stats);
    }


    /*
    |--------------------------------------------------------------------------
    | FORMAT STATISTIK PEMAIN
    |--------------------------------------------------------------------------
    */

    private function formatStats(
        object $row
    ): array {

        $played = (int) $row->played_count;

        $wins = (int) $row->wins;

        $draws = (int) $row->draws;

        $losses = (int) $row->losses;


        return [

            'played_count' =>
            $played,

            'wins' =>
            $wins,

            'draws' =>
            $draws,

            'losses' =>
            $losses,

            'win_rate' =>
            $played > 0

                ? round(
                    $wins / $played * 100,
                    1
                )

                : 0.0,

        ];
    }
}
