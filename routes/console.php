
<?php

use App\Models\Season;
use App\Models\Tournament;
use App\Services\PlayerAchievementService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;


/*
|--------------------------------------------------------------------------
| COMMAND EXISTING
|--------------------------------------------------------------------------
*/

Artisan::command('inspire', function () {

    $this->comment(
        Inspiring::quote()
    );
})->purpose('Display an inspiring quote');


/*
|--------------------------------------------------------------------------
| SINKRONISASI PRESTASI PEMAIN
|--------------------------------------------------------------------------
*/

Artisan::command(
    'pb:sync-achievements',
    function (PlayerAchievementService $service) {

        $seasonAwards = 0;

        $tournamentAwards = 0;


        /*
        |--------------------------------------------------------------------------
        | SINKRONISASI MUSIM YANG SUDAH DITUTUP
        |--------------------------------------------------------------------------
        */

        Season::query()

            ->whereNull('active_slot')

            ->whereNotNull('closed_at')

            ->chunkById(
                100,
                function ($seasons) use (
                    $service,
                    &$seasonAwards
                ) {

                    foreach ($seasons as $season) {

                        $seasonAwards +=
                            $service->syncSeason(
                                (int) $season->id
                            );
                    }
                }
            );


        /*
        |--------------------------------------------------------------------------
        | SINKRONISASI SELURUH TURNAMEN
        |--------------------------------------------------------------------------
        */

        Tournament::query()

            ->chunkById(
                100,
                function ($tournaments) use (
                    $service,
                    &$tournamentAwards
                ) {

                    foreach ($tournaments as $tournament) {

                        $tournamentAwards +=
                            $service->syncTournament(
                                (int) $tournament->id
                            );
                    }
                }
            );


        /*
        |--------------------------------------------------------------------------
        | HASIL SINKRONISASI
        |--------------------------------------------------------------------------
        */

        $this->info(
            'Prestasi musim: ' . $seasonAwards
        );

        $this->info(
            'Prestasi turnamen: ' . $tournamentAwards
        );

        $this->info(
            'Sinkronisasi selesai.'
        );
    }
)->purpose(
    'Sinkronisasi prestasi otomatis musim, Liga, dan Cup'
);
