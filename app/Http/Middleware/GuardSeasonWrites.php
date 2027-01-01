<?php

namespace App\Http\Middleware;

use App\Services\SeasonResultGuard;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

/** Shared transaction boundary for public + admin writes. Keep existing permissions and middleware. */
final class GuardSeasonWrites
{
    public function handle(Request $request, Closure $next): Response
    {
        $name = preg_replace('/^admin\./', '', (string) $request->route()?->getName());
        // GET forms that require an active season; archives stay readable.
        $needsActiveForm = [
            'matches.create',
            'matches.edit',
            'players.create',
            'tournaments.create',
            'tournaments.rules.edit',
            'tournaments.entries',
            'tournaments.schedule',
            'tournaments.fixtures.edit',
            'match-rules.edit'
        ];
        if (
            $request->isMethodSafe() && in_array($name, $needsActiveForm, true)
            && $request->user() && !\App\Models\Season::activeOrNull()
        ) {
            abort(403, 'Tidak ada musim aktif. Buat musim baru terlebih dahulu.');
        }
        $guarded = [
            'matches.store',
            'matches.update',
            'matches.destroy',
            'tournaments.store',
            'tournaments.fixtures.update',
            'tournaments.rules.update',
            'tournaments.entries.save',
            'tournaments.start',
            'tournaments.destroy',
            'tournaments.cancel',
            'players.store',
            'players.update',
            'players.destroy',
            'players.restore',
            'players.status',
            'match-rules.update',
            'profile.name.update',
        ];
        if (!in_array($name, $guarded, true) || $request->isMethodSafe()) {
            return $next($request);
        }
        if (!$request->user()) {
            // Authentication/authorization stays with the existing route.
            return $next($request);
        }

        return DB::transaction(function () use ($request, $next, $name) {
            // Stable mutex serializes season transitions and writes, including in a gap.
            \App\Models\MatchRule::query()->whereKey(1)->lockForUpdate()->firstOrFail();
            $gapAllowed = ['players.update', 'players.destroy', 'players.restore', 'players.status', 'tournaments.cancel', 'profile.name.update'];
            $season = in_array($name, $gapAllowed, true)
                ? \App\Models\Season::query()->where('active_slot', 1)->lockForUpdate()->first()
                : SeasonResultGuard::lockActive();
            if (in_array($name, ['matches.store', 'matches.update'], true)) {
                SeasonResultGuard::assertRegularScores($request->all());
            }
            if (
                in_array($name, ['matches.store', 'tournaments.fixtures.update'], true)
                || ($name === 'matches.update' && $request->exists('played_on'))
            ) {
                $data = Validator::make($request->all(), ['played_on' => ['required', 'date_format:Y-m-d']])->validate();
                SeasonResultGuard::assertDate($season, $data['played_on']);
            }
            if (in_array($name, ['matches.update', 'matches.destroy'], true)) {
                $row = SeasonResultGuard::lockRecord('matches', $this->routeId($request, 'match'));
                abort_if($row->deleted_at !== null, 404);
                SeasonResultGuard::assertOriginal($season, $row);
            }
            if (str_starts_with($name, 'tournaments.') && $name !== 'tournaments.store') {
                $id = $this->routeId($request, 'tournament');
                $tournament = DB::table('tournaments')->where('id', $id)->lockForUpdate()->first();
                abort_unless($tournament, 404);
                if ($name === 'tournaments.fixtures.update') {
                    abort_if(in_array($tournament->status, ['draft', 'cancelled'], true), 403, 'Turnamen tidak dapat diubah.');
                    $row = SeasonResultGuard::lockRecord('tournament_fixtures', $this->routeId($request, 'fixture'));
                    abort_unless((int) $row->tournament_id === $id, 404);
                    abort_if((bool) $row->is_bye || !$row->a_entry_id || !$row->b_entry_id, 403);
                    SeasonResultGuard::assertOriginal($season, $row, true);
                }
                if (in_array($name, ['tournaments.rules.update', 'tournaments.entries.save', 'tournaments.start', 'tournaments.destroy'], true)) {
                    // Protect bulk deletes, participant reassignment and rule changes,
                    // which can bypass individual Eloquent events.
                    if (DB::table('tournament_fixtures')->where('tournament_id', $id)->whereNotNull('season_id')->exists()) {
                        SeasonResultGuard::fail('Turnamen memiliki hasil tercatat. Aturan, peserta, jadwal, dan penghapusan terkunci.');
                    }
                    if ($tournament->status === 'cancelled' || $tournament->status === 'completed') {
                        SeasonResultGuard::fail('Turnamen selesai atau dihentikan tidak dapat diubah.');
                    }
                }
            }
            return $next($request);
        });
    }

    private function routeId(Request $request, string $key): int
    {
        $value = $request->route($key);
        $id = is_object($value) && method_exists($value, 'getKey') ? $value->getKey() : $value;
        abort_unless(is_scalar($id) && ctype_digit((string) $id) && (int) $id > 0, 404);
        return (int) $id;
    }
}
