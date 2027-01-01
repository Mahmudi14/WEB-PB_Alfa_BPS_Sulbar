<?php

namespace App\Models\Concerns;

use App\Services\SeasonResultGuard;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use LogicException;

/**
 * Apply only to BadmintonMatch and TournamentFixture.
 *
 * @mixin \Illuminate\Database\Eloquent\Model
 */
trait ProtectsMatchSeason
{
    abstract public static function saving($callback);

    abstract public static function deleting($callback);

    public static function bootProtectsMatchSeason(): void
    {
        static::saving(function (Model $model): void {
            $fixture = $model->getTable() === 'tournament_fixtures';
            if (!$fixture && $model->getTable() !== 'matches') {
                throw new LogicException('ProtectsMatchSeason hanya untuk hasil pertandingan.');
            }
            $season = SeasonResultGuard::lockActive();
            $old = $model->exists
                ? SeasonResultGuard::lockRecord($model->getTable(), (int) $model->getKey())
                : null;
            if ($old !== null) {
                // TournamentResultService inserts new sets before saving the fixture.
                // Its explicit pre-write guard and HTTP middleware check the old sets.
                // Do not mistake freshly inserted sets for orphaned historical data.
                SeasonResultGuard::assertOriginal($season, $old, $fixture, !$fixture);
            }

            if ($fixture) {
                // BYE is progression, not a match result. Never convert a real
                // recorded match to BYE in order to release its season lock.
                if ((bool) $model->is_bye) {
                    if ($old !== null && ($old->season_id !== null || !(bool) $old->is_bye)) {
                        SeasonResultGuard::fail('Pertandingan yang sudah dijadwalkan tidak boleh diubah menjadi BYE.');
                    }
                    $model->setAttribute('season_id', null);
                    return;
                }
                if ($old !== null && (bool) $old->is_bye) {
                    SeasonResultGuard::fail('BYE tidak dapat diubah menjadi pertandingan nyata.');
                }
                if ($model->result === null) {
                    $hasSets = $model->exists && DB::table('tournament_fixture_sets')
                        ->where('fixture_id', $model->getKey())->exists();
                    if (
                        $hasSets || $model->winner_entry_id !== null || $model->jus_a !== null
                        || $model->jus_b !== null || (int) $model->shuttlecock_count > 0
                    ) {
                        SeasonResultGuard::fail('Hasil kosong tidak boleh memiliki set, pemenang, jus, atau jumlah kok.');
                    }
                    // A cleared ACTIVE result becomes an unplayed schedule.
                    $model->setAttribute('played_on', null);
                    $model->setAttribute('season_id', null);
                    return;
                }
                SeasonResultGuard::assertFixtureResult($model);
            } else {
                SeasonResultGuard::assertRegularScores($model->getAttributes());
                $wins = (int) ($model->set1_a > $model->set1_b) + (int) ($model->set2_a > $model->set2_b);
                $expected = match ($wins) {
                    2 => 'a',
                    0 => 'b',
                    default => 'seri'
                };
                if ($model->result !== $expected) {
                    SeasonResultGuard::fail('Hasil Reguler tidak sesuai skor set.');
                }
            }

            SeasonResultGuard::assertDate($season, $model->played_on?->toDateString());
            // Assignment comes from the locked season, not mass assignment.
            $model->setAttribute('season_id', (int) $season->id);
        });

        static::deleting(function (Model $model): void {
            $season = SeasonResultGuard::lockActive();
            $old = SeasonResultGuard::lockRecord($model->getTable(), (int) $model->getKey());
            SeasonResultGuard::assertOriginal($season, $old, $model->getTable() === 'tournament_fixtures');
        });
        // SoftDeletes::restore saves the model; the saving guard runs again.
    }
}
