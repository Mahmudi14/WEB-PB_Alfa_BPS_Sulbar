<?php

use App\Services\SeasonPeriod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jalankan dalam maintenance window. DDL MySQL tidak atomic.
        // Validasi SEMUA data terlebih dahulu, sebelum mengubah skema.
        $periods = DB::table('seasons')->orderBy('id')->get()->map(function ($s) {
            if (($s->active_slot !== null && (int) $s->active_slot !== 1)
                || (($s->active_slot !== null) === ($s->closed_at !== null))
            ) {
                throw new RuntimeException('Status musim tidak konsisten: #' . $s->id);
            }
            return [
                'id' => (int) $s->id,
                'starts_on' => $s->starts_on === null ? null : (string) $s->starts_on,
                'ends_on' => $s->ends_on === null ? null : (string) $s->ends_on,
                'active' => (int) $s->active_slot === 1,
            ];
        })->all();
        SeasonPeriod::validatePeriods($periods);

        // A BYE may have a winner for bracket advancement, but no actual scores.
        $badBye = DB::table('tournament_fixtures as tf')->where('tf.is_bye', true)
            ->where(function ($q) {
                $q->whereNotNull('tf.result')->orWhereNotNull('tf.jus_a')->orWhereNotNull('tf.jus_b')
                    ->orWhere('tf.shuttlecock_count', '>', 0)
                    ->orWhereExists(fn($sets) => $sets->selectRaw('1')->from('tournament_fixture_sets as fs')
                        ->whereColumn('fs.fixture_id', 'tf.id'));
            })->value('tf.id');
        if ($badBye !== null) {
            throw new RuntimeException('BYE #' . $badBye . ' memiliki hasil atau kok. Audit data sebelum migrasi.');
        }

        $this->walk($periods, false);

        Schema::table('matches', function (Blueprint $table) {
            $table->foreignId('season_id')->nullable();
        });
        Schema::table('tournament_fixtures', function (Blueprint $table) {
            $table->foreignId('season_id')->nullable();
        });

        DB::transaction(fn() => $this->walk($periods, true));

        // Semua Reguler, termasuk data lama tanpa skor dan soft-deleted,
        // harus terikat ke satu musim. Fixture kosong/BYE tetap nullable.
        // Tanggal saja pada fixture tanpa hasil/set/jus/kok bukan hasil pertandingan.
        Schema::table('matches', function (Blueprint $table) {
            $table->unsignedBigInteger('season_id')->nullable(false)->change();
        });
        foreach (['matches', 'tournament_fixtures'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->foreign('season_id')->references('id')->on('seasons')->restrictOnDelete();
                $table->index(['season_id', 'played_on']);
            });
        }
    }

    private function walk(array $periods, bool $write): void
    {
        $regular = DB::table('matches')->select('id', 'played_on');
        $fixtures = DB::table('tournament_fixtures as tf')
            ->where('tf.is_bye', false)
            ->where(function ($q) {
                $q->whereNotNull('tf.result')
                    ->orWhereNotNull('tf.winner_entry_id')
                    ->orWhereNotNull('tf.jus_a')
                    ->orWhereNotNull('tf.jus_b')
                    ->orWhere('tf.shuttlecock_count', '>', 0)
                    ->orWhereExists(function ($sets) {
                        $sets->selectRaw('1')->from('tournament_fixture_sets as fs')
                            ->whereColumn('fs.fixture_id', 'tf.id');
                    });
            })->select('tf.id', 'tf.played_on');

        foreach ([['matches', $regular, 'id'], ['tournament_fixtures', $fixtures, 'tf.id']] as [$table, $query, $key]) {
            $query->chunkById(500, function ($rows) use ($periods, $table, $write) {
                $groups = [];
                foreach ($rows as $row) {
                    $date = $row->played_on === null ? null : (string) $row->played_on;
                    $owner = SeasonPeriod::owner($periods, $date);
                    if ($owner === null) {
                        throw new RuntimeException("$table #{$row->id}: tanggal bermain " . ($date ?? '(kosong)') . ' tidak memiliki tepat satu musim. Periksa data; tidak ada musim yang ditebak.');
                    }
                    $groups[$owner][] = $row->id;
                }
                if ($write) {
                    foreach ($groups as $seasonId => $ids) {
                        DB::table($table)->whereIn('id', $ids)->update(['season_id' => $seasonId]);
                    }
                }
            }, $key, 'id');
        }
    }

    public function down(): void
    {
        foreach (['tournament_fixtures', 'matches'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropIndex(['season_id', 'played_on']);
                $table->dropConstrainedForeignId('season_id');
            });
        }
    }
};
