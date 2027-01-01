<?php

namespace App\Services;

use App\Models\Season;
use App\Models\Tournament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use LogicException;

/** Guards must run within the SAME transaction as the mutation. */
final class SeasonResultGuard
{
    public static function lockActive(): Season
    {
        if (DB::transactionLevel() === 0) {
            throw new LogicException('Perubahan data musim wajib berada dalam transaksi database.');
        }
        \App\Models\MatchRule::query()->whereKey(1)->lockForUpdate()->firstOrFail();
        $season = Season::query()->where('active_slot', 1)->lockForUpdate()->first();
        if (!$season || !$season->isActive()) {
            self::fail('Tidak ada musim aktif. Perubahan pertandingan dinonaktifkan.');
        }
        return $season;
    }

    public static function assertDate(Season $season, ?string $date): void
    {
        if (!SeasonPeriod::acceptsWrite(
            $season->isActive() ? (int) $season->id : null,
            null,
            $season->starts_on?->toDateString(),
            $season->ends_on?->toDateString(),
            $date,
            today()->toDateString()
        )) {
            self::fail('Tanggal pertandingan harus berada pada musim aktif dan tidak boleh di masa depan.');
        }
    }

    /** Refresh under lock: never trust a stale bound model or submitted season_id. */
    public static function lockRecord(string $table, int $id): object
    {
        if (!in_array($table, ['matches', 'tournament_fixtures'], true)) {
            throw new LogicException('Tabel pertandingan tidak dikenal.');
        }
        $row = DB::table($table)->where('id', $id)->lockForUpdate()->first();
        abort_unless($row, 404);
        return $row;
    }

    public static function assertOriginal(Season $season, object $row, bool $fixture = false, bool $checkFixtureSets = true): void
    {
        if ($row->season_id !== null) {
            if ((int) $row->season_id !== (int) $season->id) {
                self::fail('Pertandingan berasal dari musim yang sudah berakhir dan terkunci.');
            }
            // Existing active rows with an erroneous future date can still be
            // removed. Any new or corrected date must pass assertDate().
            if (!SeasonPeriod::contains($season->starts_on?->toDateString(), $season->ends_on?->toDateString(), $row->played_on === null ? null : (string) $row->played_on)) {
                self::fail('Tanggal hasil tidak cocok dengan musim yang tersimpan. Periksa integritas data.');
            }
            return;
        }
        // A nullable season_id is allowed ONLY for an unplayed fixture/BYE.
        if (!$fixture || self::fixtureHasData($row, $checkFixtureSets)) {
            self::fail('Data hasil belum mempunyai musim yang sah. Periksa migrasi sebelum mengubahnya.');
        }
    }

    public static function fixtureHasData(object $row, bool $checkSets = true): bool
    {
        if ((bool) $row->is_bye) {
            return false;
        }
        return $row->result !== null
            || $row->winner_entry_id !== null || $row->jus_a !== null
            || $row->jus_b !== null || (int) $row->shuttlecock_count > 0
            || ($checkSets && DB::table('tournament_fixture_sets')->where('fixture_id', $row->id)->exists());
    }

    /** Call before deleting sets or changing a participant in Cup propagation. */
    public static function assertEditableFixture(int $fixtureId): void
    {
        $season = self::lockActive();
        self::assertOriginal($season, self::lockRecord('tournament_fixtures', $fixtureId), true);
    }

    /** Verify the final recorded result using the existing tournament scoring engine. */
    public static function assertFixtureResult(Model $fixture): void
    {
        $tournament = Tournament::query()->whereKey($fixture->tournament_id)->firstOrFail();
        if (!in_array($tournament->status, ['active', 'completed'], true)) {
            self::fail('Turnamen tidak dapat menerima hasil.');
        }
        if (
            !$fixture->a_entry_id || !$fixture->b_entry_id || (int) $fixture->a_entry_id === (int) $fixture->b_entry_id
            || DB::table('tournament_entries')->where('tournament_id', $fixture->tournament_id)
            ->whereIn('id', [$fixture->a_entry_id, $fixture->b_entry_id])->count() !== 2
        ) {
            self::fail('Pertandingan harus memiliki dua peserta yang sah.');
        }
        $sets = DB::table('tournament_fixture_sets')->where('fixture_id', $fixture->getKey())
            ->orderBy('set_number')->get()->mapWithKeys(fn($set) => [(int) $set->set_number => ['a' => (int) $set->a_score, 'b' => (int) $set->b_score]])->all();
        $outcome = app(TournamentScoringService::class)->evaluate(
            $tournament,
            $sets,
            $fixture->jus_a === null ? null : (int) $fixture->jus_a,
            $fixture->jus_b === null ? null : (int) $fixture->jus_b
        );
        $winner = match ($outcome['winner_side']) {
            'a' => (int) $fixture->a_entry_id,
            'b' => (int) $fixture->b_entry_id,
            default => null,
        };
        $stored = $fixture->winner_entry_id === null ? null : (int) $fixture->winner_entry_id;
        if (
            $outcome['result'] === null || $outcome['result'] !== $fixture->result || $stored !== $winner
            || ($tournament->format === 'cup' && $outcome['result'] === 'draw')
        ) {
            self::fail('Hasil Liga/Cup tidak sesuai skor dan pemenang.');
        }
    }

    public static function assertRegularScores(array $data): void
    {
        foreach (['set1_a', 'set1_b', 'set2_a', 'set2_b'] as $field) {
            $value = $data[$field] ?? null;
            if (
                $value === null || $value === '' || filter_var($value, FILTER_VALIDATE_INT) === false
                || (int) $value < 0 || (int) $value > 99
            ) {
                self::fail('Isi keempat skor pertandingan Reguler dengan bilangan bulat 0–99.');
            }
        }
        if ((int) $data['set1_a'] === (int) $data['set1_b'] || (int) $data['set2_a'] === (int) $data['set2_b']) {
            self::fail('Skor dalam satu set tidak boleh seri.');
        }
    }

    public static function fail(string $message): never
    {
        throw ValidationException::withMessages(['season' => $message]);
    }
}
