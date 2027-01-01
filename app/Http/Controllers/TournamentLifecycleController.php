<?php

namespace App\Http\Controllers;

use App\Models\Season;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TournamentLifecycleController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HENTIKAN TURNAMEN SECARA PERMANEN
    |--------------------------------------------------------------------------
    */

    public function cancel(
        Request $request,
        Tournament $tournament
    ) {
        $user = $request->user();

        /*
         * Hanya Admin dan Pengelola aktif.
         */

        abort_unless(
            $user?->is_active
                && $user->canManage(),
            403
        );


        DB::transaction(function () use ($tournament) {
            \App\Models\MatchRule::query()->whereKey(1)->lockForUpdate()->firstOrFail();

            /*
             * Gunakan penguncian musim yang sama
             * dengan proses penyimpanan pertandingan.
             */

            Season::query()

                ->where('active_slot', 1)

                ->lockForUpdate()

                ->first();


            /*
             * Ambil kondisi turnamen terbaru.
             */

            $locked = Tournament::query()

                ->whereKey($tournament->id)

                ->lockForUpdate()

                ->firstOrFail();


            /*
             * Hanya turnamen berlangsung
             * yang dapat dihentikan.
             */

            abort_unless(

                $locked->canBeCancelled(),

                403,

                'Hanya turnamen berlangsung yang dapat dihentikan.'

            );


            /*
             * Hanya ubah status.
             *
             * Jangan menghapus peserta.
             * Jangan menghapus pertandingan.
             * Jangan menghapus skor.
             * Jangan menghapus penggunaan kok.
             */

            $locked->update([
                'status' => 'cancelled',
            ]);
        }, 3);


        /*
         * Kembali ke halaman asal pengelolaan.
         */

        $route = $user->isAdmin()

            && $request->input('return_to') === 'admin'

            ? 'admin.tournaments.show'

            : 'tournaments.show';


        return redirect()

            ->route($route, $tournament)

            ->with(
                'success',
                'Turnamen dihentikan permanen. Seluruh hasil pertandingan tetap tersimpan.'
            );
    }
}
