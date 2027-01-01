<?php

namespace App\Http\Middleware;

use App\Models\BadmintonMatch;
use App\Models\Season;
use App\Models\Tournament;
use App\Models\TournamentFixture;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class EnsureMatchSeason
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $name = $request->route()?->getName() ?? '';

        $action = str_starts_with($name, 'admin.')

            ? substr($name, 6)

            : $name;


        /*
         * Route yang memerlukan penguncian.
         */

        $guarded = [
            'matches.store',
            'matches.edit',
            'matches.update',
            'matches.destroy',

            'tournaments.fixtures.edit',
            'tournaments.fixtures.update',

            'tournaments.destroy',
            'tournaments.rules.update',
            'tournaments.entries.save',
            'tournaments.start',
        ];


        if (
            !in_array($action, $guarded, true)
            || !$request->user()?->is_active
        ) {

            return $next($request);
        }


        /*
         * Pertahankan pemeriksaan role existing.
         */

        if (
            str_starts_with($name, 'admin.')
            && !$request->user()->isAdmin()
        ) {

            return $next($request);
        }


        if (
            str_starts_with($action, 'tournaments.')
            && !$request->user()->canManage()
        ) {

            return $next($request);
        }


        return DB::transaction(function () use (
            $request,
            $next,
            $action
        ) {

            /*
             * Kunci musim aktif selama proses.
             */

            \App\Models\MatchRule::query()->whereKey(1)->lockForUpdate()->firstOrFail();
            $season = Season::query()

                ->where('active_slot', 1)

                ->lockForUpdate()

                ->firstOrFail();


            /*
            |--------------------------------------------------------------------------
            | TAMBAH PERTANDINGAN REGULER
            |--------------------------------------------------------------------------
            */

            if ($action === 'matches.store') {

                $this->validateDate(
                    $request,
                    $season
                );
            }


            /*
            |--------------------------------------------------------------------------
            | EDIT DAN HAPUS PERTANDINGAN REGULER
            |--------------------------------------------------------------------------
            */ elseif (
                str_starts_with($action, 'matches.')
            ) {

                $match = BadmintonMatch::query()

                    ->lockForUpdate()

                    ->findOrFail(
                        $this->routeId($request, 'match')
                    );


                \App\Services\SeasonResultGuard::assertOriginal($season, \App\Services\SeasonResultGuard::lockRecord('matches', (int) $match->id));


                $request->route()->setParameter(
                    'match',
                    $match
                );
            }


            /*
            |--------------------------------------------------------------------------
            | INPUT DAN KOREKSI HASIL TURNAMEN
            |--------------------------------------------------------------------------
            */ elseif (
                str_starts_with(
                    $action,
                    'tournaments.fixtures.'
                )
            ) {

                $tournament = Tournament::query()

                    ->lockForUpdate()

                    ->findOrFail(
                        $this->routeId(
                            $request,
                            'tournament'
                        )
                    );


                /*
                 * TURNAMEN DIHENTIKAN:
                 * SELURUH HASIL TERKUNCI.
                 */

                abort_if(

                    $tournament->status === 'cancelled',

                    403,

                    'Turnamen telah dihentikan secara permanen.'

                );


                $fixture = TournamentFixture::query()

                    ->lockForUpdate()

                    ->findOrFail(
                        $this->routeId(
                            $request,
                            'fixture'
                        )
                    );


                abort_unless(

                    (int) $fixture->tournament_id
                        === (int) $tournament->id,

                    404

                );


                /*
                 * Penguncian berdasarkan musim.
                 */

                \App\Services\SeasonResultGuard::assertOriginal(
                    $season,
                    \App\Services\SeasonResultGuard::lockRecord('tournament_fixtures', (int) $fixture->id),
                    true
                );

                if (
                    $action === 'tournaments.fixtures.update'
                ) {

                    $this->validateDate(
                        $request,
                        $season
                    );


                    /*
                     * Lindungi pertandingan lanjutan Cup.
                     */

                    // Reset descendants only in TournamentResultService, which checks season ownership
                    // under the same transaction and refuses any closed-season result.
                }


                $request->route()->setParameter(
                    'tournament',
                    $tournament
                );


                $request->route()->setParameter(
                    'fixture',
                    $fixture
                );
            }


            /*
            |--------------------------------------------------------------------------
            | PENGELOLAAN TURNAMEN
            |--------------------------------------------------------------------------
            */ else {

                $tournament = Tournament::query()

                    ->lockForUpdate()

                    ->findOrFail(
                        $this->routeId(
                            $request,
                            'tournament'
                        )
                    );


                /*
                 * Turnamen dihentikan tidak boleh
                 * dihapus atau dimulai ulang.
                 */

                abort_if(

                    $tournament->status === 'cancelled',

                    403,

                    'Turnamen telah dihentikan secara permanen.'

                );


                /*
                 * Lindungi pertandingan musim lama.
                 */

                foreach (

                    $tournament->fixtures()

                        ->whereNotNull('played_on')

                        ->get()

                    as $fixture

                ) {

                    $this->ensureDate(

                        $season,

                        $fixture->played_on->toDateString()

                    );
                }


                /*
                 * PERLINDUNGAN PENGHAPUSAN TURNAMEN
                 */

                if (

                    $action === 'tournaments.destroy'

                    && !$tournament->canBeDeleted()

                ) {

                    throw ValidationException::withMessages([
                        'tournament' =>
                        'Turnamen tidak dapat dihapus. Jika masih berlangsung, gunakan Hentikan Turnamen.',
                    ]);
                }


                $request->route()->setParameter(
                    'tournament',
                    $tournament
                );
            }


            return $next($request);
        });
    }


    /*
    |--------------------------------------------------------------------------
    | PERIKSA TANGGAL MUSIM
    |--------------------------------------------------------------------------
    */

    public static function containsDate(
        ?Season $season,
        ?string $date
    ): bool {

        return $season !== null && $date !== null

            && (
                $season->starts_on === null
                || $date >= $season->starts_on->toDateString()
            )

            && (
                $season->ends_on === null
                || $date <= $season->ends_on->toDateString()
            );
    }


    /*
    |--------------------------------------------------------------------------
    | TOLAK PERUBAHAN MUSIM LAMA
    |--------------------------------------------------------------------------
    */

    private function ensureDate(
        Season $season,
        ?string $date
    ): void {

        abort_unless(

            self::containsDate($season, $date),

            403,

            'Pertandingan di luar musim berjalan sudah dikunci.'

        );
    }


    /*
    |--------------------------------------------------------------------------
    | VALIDASI TANGGAL INPUT
    |--------------------------------------------------------------------------
    */

    private function validateDate(
        Request $request,
        Season $season
    ): void {

        $data = $request->validate([

            'played_on' => [
                'required',
                'date_format:Y-m-d',
            ],

        ]);


        if (
            !self::containsDate(
                $season,
                $data['played_on']
            )
        ) {

            throw ValidationException::withMessages([
                'played_on' =>
                'Tanggal pertandingan harus berada dalam musim berjalan.',
            ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | AMBIL ID DARI ROUTE
    |--------------------------------------------------------------------------
    */

    private function routeId(
        Request $request,
        string $name
    ): mixed {

        $value = $request->route($name);

        return $value instanceof Model

            ? $value->getKey()

            : $value;
    }
}
