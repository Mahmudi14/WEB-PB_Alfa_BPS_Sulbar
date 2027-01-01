<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Models\SiteSetting;
use App\Models\Season;
use App\Models\Tournament;
use App\Services\PlayerAchievementService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;


class AppServiceProvider extends ServiceProvider
{
    /*
    |--------------------------------------------------------------------------
    | REGISTER APPLICATION SERVICES
    |--------------------------------------------------------------------------
    */

    public function register(): void
    {
        //
    }


    /*
    |--------------------------------------------------------------------------
    | BOOT APPLICATION SERVICES
    |--------------------------------------------------------------------------
    */

    public function boot(): void
    {
        /*
        |--------------------------------------------------------------------------
        | PRESTASI OTOMATIS AKHIR MUSIM
        |--------------------------------------------------------------------------
        |
        | Event ini dijalankan ketika musim aktif
        | berubah menjadi musim yang ditutup.
        |
        | Pada SeasonService, arsip pemain sudah
        | tersimpan sebelum musim ditutup.
        |
        */

        Season::updated(function (Season $season) {

            if (
                $season->wasChanged('active_slot')
                && !$season->isActive()
                && $season->closed_at !== null
            ) {

                app(PlayerAchievementService::class)

                    ->syncSeason(
                        (int) $season->id
                    );
            }
        });


        /*
        |--------------------------------------------------------------------------
        | PRESTASI OTOMATIS TURNAMEN
        |--------------------------------------------------------------------------
        |
        | Gunakan saved, bukan hanya updated,
        | agar koreksi hasil turnamen yang statusnya
        | tetap completed ikut disinkronkan.
        |
        */

        Tournament::saved(function (Tournament $tournament) {

            if (
                $tournament->status !== 'draft'
                || $tournament->wasChanged('status')
            ) {

                app(PlayerAchievementService::class)

                    ->syncTournament(
                        (int) $tournament->id
                    );
            }
        });


        /*
        |--------------------------------------------------------------------------
        | WEBSITE SETTINGS
        |--------------------------------------------------------------------------
        |
        | Kode existing dipertahankan.
        |
        */

        View::composer(
            ['layouts.app', 'layouts.admin', 'pages.home'],
            function ($view) {

                $data = Cache::remember(
                    'pb_alfa.site_settings',
                    3600,
                    function () {

                        $settings = SiteSetting::find(1);

                        if (!$settings) {
                            return null;
                        }

                        // Simpan ARRAY, bukan model Eloquent.
                        return [
                            'logo_path' => $settings->logo_path,
                            'about_title' => $settings->about_title,
                            'about_text' => $settings->about_text,
                            'announcement_enabled' => (bool) $settings->announcement_enabled,
                            'announcement_image_path' => $settings->announcement_image_path,
                        ];
                    }
                );

                $siteSettings = is_array($data)
                    ? (object) $data
                    : null;

                $view->with(
                    'siteSettings',
                    $siteSettings
                );
            }
        );
    }
}
