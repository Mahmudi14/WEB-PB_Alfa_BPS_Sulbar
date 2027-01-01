<?php

namespace App\Services;

use App\Models\PlayerAchievement;
use App\Models\Season;
use App\Models\Tournament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PlayerAchievementService
{
    public function __construct(
        private TournamentStandingsService $standings
    ) {}


    /*
    |--------------------------------------------------------------------------
    | PRESTASI AKHIR MUSIM
    |--------------------------------------------------------------------------
    */

    public function syncSeason(int $seasonId): int
    {
        return DB::transaction(function () use ($seasonId) {

            $season = Season::query()
                ->lockForUpdate()
                ->findOrFail($seasonId);

            $key = 'season:' . $season->id;

            $awards = [];


            /*
             * Prestasi hanya diberikan kepada
             * musim yang sudah ditutup.
             */

            if (
                !$season->isActive()
                && $season->closed_at !== null
            ) {

                /*
                 * Seleksi Putra dan Putri
                 * dilakukan secara terpisah.
                 */

                foreach (
                    [
                        'L' => 'Putra',
                        'P' => 'Putri',
                    ] as $gender => $label
                ) {

                    $players = $season->playerSeasons()

                        ->where('gender', $gender)

                        ->whereNotNull('rank_position')
                        ->where('played_count', '>', 0)
                        ->where('total_score', '>', 0)
                        ->orderBy('rank_position')
                        ->orderBy('player_id')
                        ->limit(3)

                        ->get();


                    foreach ($players as $index => $player) {

                        $placement = $index + 1;

                        $prefix = match ($placement) {
                            1 => 'Juara',
                            2 => 'Runner-up',
                            3 => 'Peringkat 3',
                        };


                        $awards[(int) $player->player_id] = [

                            'season_id' => $season->id,

                            'tournament_id' => null,

                            'placement' => $placement,

                            'title' => Str::limit(
                                $prefix . ' ' . $season->name,
                                255,
                                ''
                            ),

                            'description' =>
                            'Ranking ' . $label
                                . ' · Poin akhir: '
                                . number_format(
                                    $player->total_score,
                                    0,
                                    ',',
                                    '.'
                                ),

                            'awarded_on' =>
                            $season->ends_on?->toDateString()
                                ?? $season->closed_at->toDateString(),

                        ];
                    }
                }
            }


            return $this->syncSource(
                'season',
                $key,
                $awards
            );
        }, 3);
    }


    /*
    |--------------------------------------------------------------------------
    | PRESTASI TURNAMEN
    |--------------------------------------------------------------------------
    */

    public function syncTournament(int $tournamentId): int
    {
        return DB::transaction(function () use ($tournamentId) {

            $tournament = Tournament::query()
                ->lockForUpdate()
                ->findOrFail($tournamentId);

            $key = 'tournament:' . $tournament->id;

            $awards = $this->tournamentAwards(
                $tournament
            );


            return $this->syncSource(
                'tournament',
                $key,
                $awards
            );
        }, 3);
    }


    /*
    |--------------------------------------------------------------------------
    | TENTUKAN PEMENANG LIGA DAN CUP
    |--------------------------------------------------------------------------
    */

    private function tournamentAwards(
        Tournament $tournament
    ): array {

        /*
         * Turnamen belum selesai tidak berhak
         * memperoleh prestasi.
         */

        if (
            $tournament->status !== 'completed'
            || !in_array(
                $tournament->format,
                ['liga', 'cup'],
                true
            )
        ) {
            return [];
        }


        $tournament->load([
            'entries.players',
            'fixtures.sets',
        ]);


        /*
         * BYE tidak dianggap sebagai pertandingan.
         */

        $matches = $tournament->fixtures
            ->filter(
                fn($fixture) => !$fixture->is_bye
            );


        /*
         * Pastikan seluruh pertandingan memiliki
         * hasil, tanggal, dan set yang valid.
         */

        $validCount = CompletedMatchQuery::verifiedTournament()

            ->where(
                'tf.tournament_id',
                $tournament->id
            )

            ->count('tf.id');


        if (
            $matches->isEmpty()
            || (int) $validCount !== $matches->count()
        ) {
            return [];
        }


        $placements = [];

        // A league belongs to the latest season represented in its actual results.
        // Never infer ownership from a date shared by two seasons.
        $seasonId = $matches->max('season_id');
        $seasonId = $seasonId === null ? null : (int) $seasonId;

        $awardedOn = $matches
            ->map(
                fn($fixture) =>
                $fixture->played_on->toDateString()
            )
            ->max();


        /*
        |--------------------------------------------------------------------------
        | TURNAMEN LIGA
        |--------------------------------------------------------------------------
        */

        if ($tournament->format === 'liga') {

            $rows = $this->standings

                ->forTournament($tournament)

                ->filter(
                    fn($row) => $row['played'] > 0
                )

                ->take(2)

                ->values();


            if ($rows->count() !== 2) {

                return [];
            }


            foreach ($rows as $index => $row) {

                $placements[$index + 1] =
                    $row['entry'];
            }
        } else {

            /*
            |--------------------------------------------------------------------------
            | TURNAMEN CUP
            |--------------------------------------------------------------------------
            |
            | Final adalah pertandingan yang tidak
            | memiliki pertandingan lanjutan.
            |
            */

            $finals = $matches->filter(
                fn($fixture) =>
                $fixture->next_fixture_id === null
            );


            if ($finals->count() !== 1) {

                return [];
            }


            $final = $finals->first();


            /*
             * Final Cup harus memiliki pemenang.
             */

            if (
                !in_array(
                    $final->result,
                    ['a', 'b'],
                    true
                )
            ) {
                return [];
            }


            $winnerId = $final->result === 'a'

                ? $final->a_entry_id

                : $final->b_entry_id;


            $loserId = $final->result === 'a'

                ? $final->b_entry_id

                : $final->a_entry_id;


            /*
             * Pastikan peserta dan pemenang final
             * tercatat secara konsisten.
             */

            if (
                !$winnerId
                || !$loserId
                || $winnerId === $loserId
                || $final->winner_entry_id !== $winnerId
            ) {
                return [];
            }


            $placements = [

                1 => $tournament->entries
                    ->firstWhere('id', $winnerId),

                2 => $tournament->entries
                    ->firstWhere('id', $loserId),

            ];


            $awardedOn =
                $final->played_on->toDateString();
            $seasonId = $final->season_id === null ? null : (int) $final->season_id;
        }


        /*
        |--------------------------------------------------------------------------
        | INFORMASI TURNAMEN DAN MUSIM
        |--------------------------------------------------------------------------
        */

        $format = $tournament->format === 'liga'

            ? 'Liga'

            : 'Cup';


        $matchType = $tournament->match_type === 'ganda'

            ? 'Ganda'

            : 'Tunggal';


        $expectedPlayers =
            $tournament->match_type === 'ganda'
            ? 2
            : 1;


        $awards = [];


        /*
        |--------------------------------------------------------------------------
        | BERIKAN PRESTASI KEPADA PEMAIN
        |--------------------------------------------------------------------------
        */

        foreach ($placements as $placement => $entry) {

            if (
                !$entry
                || $entry->players->count() !== $expectedPlayers
            ) {
                return [];
            }


            $prefix = $placement === 1

                ? 'Juara'

                : 'Runner-up';


            /*
             * Jika ganda, kedua pemain dalam
             * pasangan memperoleh prestasi.
             */

            foreach ($entry->players as $player) {

                $awards[(int) $player->id] = [

                    'season_id' => $seasonId,

                    'tournament_id' => $tournament->id,

                    'placement' => $placement,

                    'title' => Str::limit(
                        $prefix . ' ' . $tournament->name,
                        255,
                        ''
                    ),

                    'description' =>
                    'Turnamen ' . $format
                        . ' · ' . $matchType,

                    'awarded_on' => $awardedOn,

                ];
            }
        }


        return $awards;
    }


    /*
    |--------------------------------------------------------------------------
    | SINKRONISASI PRESTASI
    |--------------------------------------------------------------------------
    |
    | - Tambahkan prestasi baru.
    | - Perbarui prestasi yang berubah.
    | - Hapus prestasi yang tidak lagi valid.
    | - Hindari duplikasi penghargaan.
    |
    */

    private function syncSource(
        string $type,
        string $key,
        array $awards
    ): int {

        $obsolete = PlayerAchievement::query()

            ->where('source_type', $type)

            ->where('source_key', $key);


        /*
         * Hapus prestasi pemain yang tidak lagi
         * menjadi penerima penghargaan.
         */

        if ($awards !== []) {

            $obsolete->whereNotIn(
                'player_id',
                array_keys($awards)
            );
        }


        $obsolete->delete();


        /*
         * Simpan atau perbarui prestasi.
         */

        foreach ($awards as $playerId => $data) {

            PlayerAchievement::query()

                ->updateOrCreate([

                    'player_id' => $playerId,

                    'source_key' => $key,

                    'source_type' => $type,

                ], $data);
        }


        return count($awards);
    }
}
