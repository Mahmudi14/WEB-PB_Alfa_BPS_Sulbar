<?php

namespace App\Services;

use App\Models\MatchRule;
use App\Models\Player;
use App\Models\Season;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SeasonService
{
    public function __construct(private PlayerRankingService $rankingService) {}

    public function closeSeason(int $seasonId, string $endsOn, string $confirmation, User $actor): Season
    {
        abort_unless($actor->isAdmin() && $actor->is_active, 403);
        Validator::make(['ends_on' => $endsOn, 'confirmation' => $confirmation], [
            'ends_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:' . today()->toDateString()],
            'confirmation' => ['required', 'string', 'max:255'],
        ])->validate();

        return DB::transaction(function () use ($seasonId, $endsOn, $confirmation, $actor) {
            // Singleton mutex also exists when no season is active.
            $rules = MatchRule::query()->whereKey(1)->lockForUpdate()->firstOrFail();
            // Same row lock as all result writes. Re-check after waiting.
            $season = Season::query()->whereKey($seasonId)->lockForUpdate()->firstOrFail();
            if (!$season->isActive() || $season->closed_at !== null || $season->playerSeasons()->exists()) {
                $this->fail('season', 'Musim sudah ditutup atau memiliki arsip. Muat ulang halaman.');
            }
            if ($confirmation !== $season->name) {
                $this->fail('confirmation', 'Ketik nama musim persis seperti yang ditampilkan.');
            }
            if ($season->starts_on !== null && $endsOn < $season->starts_on->toDateString()) {
                $this->fail('ends_on', 'Tanggal akhir tidak boleh mendahului awal musim.');
            }
            // Include incomplete records and deleted regular matches when checking the date boundary.
            // They do not count for ranking; their season ownership must still remain consistent.
            foreach (['matches', 'tournament_fixtures'] as $table) {
                $bad = DB::table($table)->where('season_id', $season->id)
                    ->where(function ($q) use ($endsOn, $season) {
                        $q->whereNull('played_on')->orWhere('played_on', '>', $endsOn);
                        if ($season->starts_on !== null) {
                            $q->orWhere('played_on', '<', $season->starts_on->toDateString());
                        }
                    })->exists();
                if ($bad) {
                    $this->fail('ends_on', 'Ada data pertandingan milik musim ini di luar batas tanggal. Periksa tanggal sebelum menutup musim.');
                }
            }
            // Check all persisted ownership, not just the season being closed.
            foreach (['matches', 'tournament_fixtures'] as $table) {
                if (DB::table($table . ' as r')->leftJoin('seasons as owner', 'owner.id', '=', 'r.season_id')
                    ->whereNotNull('r.season_id')->where(function ($q) {
                        $q->whereNull('owner.id')->orWhereNull('r.played_on')
                            ->orWhereColumn('r.played_on', '<', 'owner.starts_on')
                            ->orWhereColumn('r.played_on', '>', 'owner.ends_on');
                    })->exists()
                ) {
                    $this->fail('season', 'Ada identitas musim atau tanggal hasil yang tidak konsisten. Audit data sebelum menutup musim.');
                }
            }
            // Guard against an incomplete Stage A migration or a direct database write.
            if (
                DB::table('matches')->whereNull('season_id')->whereNull('deleted_at')->exists()
                || DB::table('tournament_fixtures as tf')->whereNull('tf.season_id')->where('tf.is_bye', false)
                ->where(function ($q) {
                    $q->whereNotNull('tf.result')->orWhereNotNull('tf.winner_entry_id')
                        ->orWhereNotNull('tf.jus_a')->orWhereNotNull('tf.jus_b')->orWhere('tf.shuttlecock_count', '>', 0)
                        ->orWhereExists(fn($sets) => $sets->selectRaw('1')->from('tournament_fixture_sets as fs')->whereColumn('fs.fixture_id', 'tf.id'));
                })->exists()
            ) {
                $this->fail('season', 'Ada hasil tanpa identitas musim. Audit dan perbaiki kepemilikan data terlebih dahulu.');
            }
            Player::withTrashed()->orderBy('id')->lockForUpdate()->get(['id']);
            $points = ['win' => $rules->ranking_win_points, 'draw' => $rules->ranking_draw_points, 'loss' => $rules->ranking_loss_points];
            $season->ends_on = $endsOn;
            foreach ($this->rankingService->forActiveSeason($season, true, $points) as $p) {
                $season->playerSeasons()->create([
                    'player_id' => $p->id,
                    'player_name' => $p->name,
                    'gender' => $p->gender,
                    'initial_score' => (int) $p->initial_score,
                    'played_count' => (int) $p->played_count,
                    'wins' => (int) $p->wins,
                    'draws' => (int) $p->draws,
                    'losses' => (int) $p->losses,
                    'total_score' => (int) $p->total_score,
                    'rank_position' => $p->rank_position,
                ]);
            }
            // AppServiceProvider's Season::updated event synchronizes season awards in this transaction.
            $season->fill([
                'active_slot' => null,
                'closed_at' => now(),
                'ranking_win_points' => $points['win'],
                'ranking_draw_points' => $points['draw'],
                'ranking_loss_points' => $points['loss'],
            ])->save();
            return $season;
        }, 3);
    }

    public function createSeason(array $data, User $actor): Season
    {
        abort_unless($actor->isAdmin() && $actor->is_active, 403);
        $data['name'] = trim((string) ($data['name'] ?? ''));
        $data = Validator::make($data, [
            'expected_latest_id' => ['required', 'integer', 'min:0'],
            'name' => ['required', 'string', 'max:255'],
            'starts_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:' . today()->toDateString()],
            'initial_score' => ['required', 'integer', 'between:-999999,999999'],
            'ranking_win_points' => ['required', 'integer', 'between:-2147483648,2147483647'],
            'ranking_draw_points' => ['required', 'integer', 'between:-2147483648,2147483647'],
            'ranking_loss_points' => ['required', 'integer', 'between:-2147483648,2147483647'],
        ])->validate();
        return DB::transaction(function () use ($data, $actor) {
            // Stable singleton mutex even when no active season exists; unique active_slot is a second guard.
            $rules = MatchRule::query()->whereKey(1)->lockForUpdate()->firstOrFail();
            if (Season::query()->where('active_slot', 1)->lockForUpdate()->first()) {
                $this->fail('season', 'Akhiri musim aktif sebelum membuat musim baru.');
            }
            $latest = Season::query()->orderByDesc('starts_on')->orderByDesc('id')->lockForUpdate()->first();
            if ((int) ($latest?->id ?? 0) !== (int) $data['expected_latest_id']) {
                $this->fail('season', 'Daftar musim berubah. Muat ulang halaman.');
            }
            if (Season::query()->whereNull('closed_at')->exists() || Season::query()->whereNull('ends_on')->exists()) {
                $this->fail('season', 'Ada musim yang belum ditutup dengan benar.');
            }
            if (Season::query()->where('ends_on', '>', $data['starts_on'])->exists()) {
                $this->fail('starts_on', 'Tanggal mulai tidak boleh sebelum tanggal akhir musim sebelumnya. Pergantian pada hari yang sama diperbolehkan.');
            }
            if (Season::query()->where('name', $data['name'])->exists()) {
                $this->fail('name', 'Nama musim sudah digunakan.');
            }
            Player::withTrashed()->orderBy('id')->lockForUpdate()->get(['id']);
            $rules->update(collect($data)->only(['ranking_win_points', 'ranking_draw_points', 'ranking_loss_points'])->all());
            $season = Season::create([
                'name' => $data['name'],
                'starts_on' => $data['starts_on'],
                'active_slot' => 1,
                'initial_score' => $data['initial_score'],
            ]);
            Player::withTrashed()->update(['initial_score' => $data['initial_score']]);
            return $season;
        }, 3);
    }

    /** Tetapkan skor awal yang sama untuk seluruh pemain pada musim aktif. */
    public function correctInitialScore(int $seasonId, array $data, User $actor): Season
    {
        abort_unless($actor->isAdmin() && $actor->is_active, 403);
        $data = Validator::make($data, [
            'initial_score' => ['required', 'integer', 'between:-999999,999999'],
            'expected_initial_score' => ['required', 'regex:/^(?:unset|-?\d+)$/'],
            'confirm_score_correction' => ['accepted'],
        ])->validate();

        return DB::transaction(function () use ($seasonId, $data) {
            MatchRule::query()->whereKey(1)->lockForUpdate()->firstOrFail();
            $season = Season::query()->whereKey($seasonId)->lockForUpdate()->firstOrFail();
            if (!$season->isActive() || $season->closed_at !== null || $season->playerSeasons()->exists()) {
                $this->fail('initial_score', 'Hanya musim aktif yang belum memiliki arsip dapat dikoreksi.');
            }
            $expectedScore = $season->initial_score === null ? 'unset' : (string) $season->initial_score;
            if ((string) $data['expected_initial_score'] !== $expectedScore) {
                $this->fail('initial_score', 'Skor awal standar telah berubah. Muat ulang halaman.');
            }
            $newScore = (int) $data['initial_score'];
            // Semua pemain termasuk nonaktif memakai standar yang sama.
            // Tetap selaraskan walau nilai standar tidak berubah (koreksi individual lama).
            Player::withTrashed()->orderBy('id')->lockForUpdate()->get(['id']);
            Player::withTrashed()->where(function ($query) use ($newScore) {
                $query->whereNull('initial_score')->orWhere('initial_score', '!=', $newScore);
            })->update(['initial_score' => $newScore]);
            // Hasil pertandingan dan snapshot musim sebelumnya tidak disentuh.
            $season->update(['initial_score' => $newScore]);
            return $season;
        }, 3);
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
