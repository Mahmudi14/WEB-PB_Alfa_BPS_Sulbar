<?php

namespace App\Services;

use App\Models\PlayerSeason;
use App\Models\Season;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

class SeasonRankingService
{
    public function __construct(
        private PlayerRankingService $rankingService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | DATA HALAMAN RANKING
    |--------------------------------------------------------------------------
    */

    public function pageData(?int $seasonId = null): array
    {
        /*
         * Ambil seluruh musim aktif dan musim
         * yang sudah diarsipkan.
         */

        $seasons = Season::query()
            ->where(function ($query) {
                $query->where('active_slot', 1)
                    ->orWhereNotNull('closed_at');
            })
            ->orderByDesc('id')
            ->get();

        /*
         * Tentukan musim aktif.
         */

        $activeSeason = $seasons->first(
            fn(Season $season) => $season->isActive()
        );



        /*
         * Jika tidak ada musim yang dipilih,
         * gunakan musim aktif.
         */

        $selectedSeason = $seasonId === null
            ? ($activeSeason ?? $seasons->first())
            : $seasons->first(
                fn(Season $season) =>
                (int) $season->id === $seasonId
            );

        /*
         * Tangani ID musim yang tidak tersedia.
         */

        if (!$selectedSeason && $seasonId !== null) {
            throw (new ModelNotFoundException())
                ->setModel(Season::class, [$seasonId]);
        }

        /*
         * Ambil aturan poin berdasarkan musim.
         */

        $rankingPoints =
            $selectedSeason?->rankingPoints() ?? \App\Models\MatchRule::rankingPoints();

        /*
        |--------------------------------------------------------------------------
        | AMBIL RANKING PEMAIN
        |--------------------------------------------------------------------------
        */

        $players = $selectedSeason === null ? collect() : ($selectedSeason->isActive()

            ? $this->rankingService->forActiveSeason(
                $selectedSeason,
                false,
                $rankingPoints
            )

            : $this->archivedRanking($selectedSeason));

        /*
        |--------------------------------------------------------------------------
        | PERIKSA PARTISIPASI PUTRA DAN PUTRI
        |--------------------------------------------------------------------------
        */

        $hasPlayedByGender = [];

        foreach (['L', 'P'] as $gender) {

            $hasPlayedByGender[$gender] =
                $players->contains(
                    fn($player) =>
                    $player->gender === $gender
                        && (int) $player->played_count > 0
                );
        }

        /*
        |--------------------------------------------------------------------------
        | DATA UNTUK CONTROLLER DAN VIEW
        |--------------------------------------------------------------------------
        */

        return [
            'seasons' => $seasons,

            'activeSeason' => $activeSeason,

            'selectedSeason' => $selectedSeason,

            'rankingPoints' => $rankingPoints,

            'players' => $players,

            'isArchived' =>
            !($selectedSeason?->isActive() ?? false),

            'hasPlayedByGender' =>
            $hasPlayedByGender,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | RANKING MUSIM YANG SUDAH DIARSIPKAN
    |--------------------------------------------------------------------------
    */

    private function archivedRanking(
        Season $season
    ): Collection {

        return $season->playerSeasons()

            // Hanya pemain yang memiliki peringkat
            // pada klasemen akhir musim.

            ->whereNotNull('rank_position')

            ->orderBy('rank_position')

            ->orderBy('player_id')

            ->get()

            ->map(function (PlayerSeason $row) {

                return (object) [

                    'id' =>
                    (int) $row->player_id,

                    'name' =>
                    $row->player_name,

                    'gender' =>
                    $row->gender,

                    'initial_score' =>
                    (int) $row->initial_score,

                    'played_count' =>
                    (int) $row->played_count,

                    'wins' =>
                    (int) $row->wins,

                    'draws' =>
                    (int) $row->draws,

                    'losses' =>
                    (int) $row->losses,

                    'total_score' =>
                    (int) $row->total_score,

                    'rank_position' =>
                    (int) $row->rank_position,

                    // Arsip bersifat read-only.
                    // Tidak menyertakan data akun login.

                    'user_id' => null,

                    'user' => null,

                ];
            });
    }
}
