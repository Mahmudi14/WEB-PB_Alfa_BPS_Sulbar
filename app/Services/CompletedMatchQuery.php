<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

class CompletedMatchQuery
{
    /*
    |--------------------------------------------------------------------------
    | PERTANDINGAN REGULER YANG SELESAI
    |--------------------------------------------------------------------------
    */

    public static function regular(): Builder
    {
        return DB::table('matches as m')

            ->whereNull('m.deleted_at')

            ->whereIn('m.result', ['a', 'b', 'seri'])

            ->whereNotNull('m.played_on')

            ->whereNotNull('m.set1_a')
            ->whereNotNull('m.set1_b')

            ->whereNotNull('m.set2_a')
            ->whereNotNull('m.set2_b')

            ->whereExists(
                fn($q) => $q
                    ->selectRaw('1')
                    ->from('match_participants as pa')
                    ->whereColumn('pa.match_id', 'm.id')
                    ->where('pa.team', 'a')
            )

            ->whereExists(
                fn($q) => $q
                    ->selectRaw('1')
                    ->from('match_participants as pb')
                    ->whereColumn('pb.match_id', 'm.id')
                    ->where('pb.team', 'b')
            );
    }


    /*
    |--------------------------------------------------------------------------
    | PERTANDINGAN LIGA DAN CUP YANG VALID
    |--------------------------------------------------------------------------
    |
    | Pertandingan dari turnamen yang dihentikan
    | tetap masuk Ranking Global dan Kas Kok.
    |
    */

    public static function tournament(): Builder
    {
        return DB::table('tournament_fixtures as tf')

            ->join(
                'tournaments as t',
                't.id',
                '=',
                'tf.tournament_id'
            )

            ->whereIn(
                't.format',
                ['liga', 'cup']
            )

            /*
             * STATUS TURNAMEN YANG DIPERHITUNGKAN
             */

            ->whereIn('t.status', [
                'active',
                'completed',
                'cancelled',
            ])

            ->where('tf.is_bye', false)

            ->whereNotNull('tf.played_on')

            ->whereNotNull('tf.a_entry_id')
            ->whereNotNull('tf.b_entry_id')

            ->whereIn(
                'tf.result',
                ['a', 'b', 'draw']
            )


            /*
             * SET 1 WAJIB ADA
             */

            ->whereExists(
                fn($q) => $q
                    ->selectRaw('1')
                    ->from('tournament_fixture_sets as fs1')
                    ->whereColumn('fs1.fixture_id', 'tf.id')
                    ->where('fs1.set_number', 1)
            )


            /*
             * SET 2 WAJIB ADA
             */

            ->whereExists(
                fn($q) => $q
                    ->selectRaw('1')
                    ->from('tournament_fixture_sets as fs2')
                    ->whereColumn('fs2.fixture_id', 'tf.id')
                    ->where('fs2.set_number', 2)
            )


            /*
             * VALIDASI BEST OF THREE
             */

            ->where(function (Builder $q) {

                $q->where(
                    't.set_format',
                    '!=',
                    'best_of_three'
                )

                    ->orWhereExists(function (Builder $sets) {

                        $sets->selectRaw('1')

                            ->from('tournament_fixture_sets as s1')

                            ->join(
                                'tournament_fixture_sets as s2',
                                function (JoinClause $join) {

                                    $join->on(
                                        's2.fixture_id',
                                        '=',
                                        's1.fixture_id'
                                    )

                                        ->where('s2.set_number', 2);
                                }
                            )

                            ->whereColumn(
                                's1.fixture_id',
                                'tf.id'
                            )

                            ->where('s1.set_number', 1)

                            ->where(function (Builder $result) {

                                /*
                             * KONDISI 1
                             *
                             * Satu tim memenangkan
                             * dua set pertama.
                             *
                             * Set 3 tidak diperlukan.
                             */

                                $result->where(function (Builder $same) {

                                    $same->where(function (Builder $winner) {

                                        $winner->where(
                                            fn($a) => $a

                                                ->whereColumn(
                                                    's1.a_score',
                                                    '>',
                                                    's1.b_score'
                                                )

                                                ->whereColumn(
                                                    's2.a_score',
                                                    '>',
                                                    's2.b_score'
                                                )
                                        )

                                            ->orWhere(
                                                fn($b) => $b

                                                    ->whereColumn(
                                                        's1.a_score',
                                                        '<',
                                                        's1.b_score'
                                                    )

                                                    ->whereColumn(
                                                        's2.a_score',
                                                        '<',
                                                        's2.b_score'
                                                    )
                                            );
                                    })

                                        ->whereNotExists(
                                            fn($s3) => $s3

                                                ->selectRaw('1')

                                                ->from(
                                                    'tournament_fixture_sets as s3'
                                                )

                                                ->whereColumn(
                                                    's3.fixture_id',
                                                    'tf.id'
                                                )

                                                ->where('s3.set_number', 3)
                                        );
                                })


                                    /*
                             * KONDISI 2
                             *
                             * Kedudukan set 1-1.
                             * Set 3 wajib tersedia.
                             */

                                    ->orWhere(function (Builder $split) {

                                        $split->where(function (Builder $winner) {

                                            $winner->where(
                                                fn($ab) => $ab

                                                    ->whereColumn(
                                                        's1.a_score',
                                                        '>',
                                                        's1.b_score'
                                                    )

                                                    ->whereColumn(
                                                        's2.a_score',
                                                        '<',
                                                        's2.b_score'
                                                    )
                                            )

                                                ->orWhere(
                                                    fn($ba) => $ba

                                                        ->whereColumn(
                                                            's1.a_score',
                                                            '<',
                                                            's1.b_score'
                                                        )

                                                        ->whereColumn(
                                                            's2.a_score',
                                                            '>',
                                                            's2.b_score'
                                                        )
                                                );
                                        })

                                            ->whereExists(
                                                fn($s3) => $s3

                                                    ->selectRaw('1')

                                                    ->from(
                                                        'tournament_fixture_sets as s3'
                                                    )

                                                    ->whereColumn(
                                                        's3.fixture_id',
                                                        'tf.id'
                                                    )

                                                    ->where('s3.set_number', 3)
                                            );
                                    });
                            });
                    });
            });
    }
    /** Completed regular results, consistent with the two-set result rules. */
    public static function verifiedRegular(): Builder
    {
        return self::regular()
            ->whereBetween('m.set1_a', [0, 99])->whereBetween('m.set1_b', [0, 99])
            ->whereBetween('m.set2_a', [0, 99])->whereBetween('m.set2_b', [0, 99])
            ->whereColumn('m.set1_a', '<>', 'm.set1_b')
            ->whereColumn('m.set2_a', '<>', 'm.set2_b')
            ->whereRaw("m.result = CASE
                WHEN m.set1_a > m.set1_b AND m.set2_a > m.set2_b THEN 'a'
                WHEN m.set1_a < m.set1_b AND m.set2_a < m.set2_b THEN 'b'
                ELSE 'seri' END");
    }

    public static function verifiedTournament(): Builder
    {
        $query = self::tournament()
            ->whereIn('t.status', ['active', 'completed', 'cancelled'])
            ->where('tf.is_bye', false)
            ->whereNotNull('tf.played_on')
            ->whereNotNull('tf.a_entry_id')
            ->whereNotNull('tf.b_entry_id')
            ->whereColumn('tf.a_entry_id', '<>', 'tf.b_entry_id')
            ->whereIn('tf.result', ['a', 'b', 'draw']);

        // Satu baris per set, dijamin unique(fixture_id, set_number).
        foreach ([1, 2, 3] as $number) {
            $alias = 'history_s' . $number;
            $join = $number === 3 ? 'leftJoin' : 'join';
            $query->{$join}(
                'tournament_fixture_sets as ' . $alias,
                function (JoinClause $join) use ($alias, $number) {
                    $join->on($alias . '.fixture_id', '=', 'tf.id')
                        ->where($alias . '.set_number', $number);
                }
            );
        }

        $query->whereNotExists(function (Builder $sets) {
            $sets->selectRaw('1')
                ->from('tournament_fixture_sets as history_extra')
                ->whereColumn('history_extra.fixture_id', 'tf.id')
                ->whereNotIn('history_extra.set_number', [1, 2, 3]);
        });

        // Periksa skor set mengikuti target dan aturan jus set existing.
        // Gunakan penjumlahan, bukan pengurangan kolom unsigned MySQL.
        foreach (['history_s1', 'history_s2', 'history_s3'] as $alias) {
            $validSet = "(
                {$alias}.a_score BETWEEN 0 AND 999
                AND {$alias}.b_score BETWEEN 0 AND 999
                AND (
                    ({$alias}.a_score = t.target_points AND {$alias}.a_score >= {$alias}.b_score + 2)
                    OR ({$alias}.b_score = t.target_points AND {$alias}.b_score >= {$alias}.a_score + 2)
                    OR ({$alias}.a_score > t.target_points AND {$alias}.a_score = {$alias}.b_score + 2)
                    OR ({$alias}.b_score > t.target_points AND {$alias}.b_score = {$alias}.a_score + 2)
                )
            )";

            $query->whereRaw($alias === 'history_s3'
                ? '(' . $alias . '.id IS NULL OR ' . $validSet . ')'
                : $validSet);
        }

        // Cocokkan hasil tersimpan dengan pemenang fixture.
        $query->whereRaw("(
            (tf.result = 'a' AND tf.winner_entry_id = tf.a_entry_id)
            OR (tf.result = 'b' AND tf.winner_entry_id = tf.b_entry_id)
            OR (tf.result = 'draw' AND t.format = 'liga' AND tf.winner_entry_id IS NULL)
        )");

        // Cocokkan hasil dengan sistem set turnamen, termasuk jus akumulasi.
        $query->whereRaw("(
            (
                t.set_format = 'two_draw'
                AND history_s3.id IS NULL
                AND tf.jus_a IS NULL AND tf.jus_b IS NULL
                AND tf.result = CASE
                    WHEN history_s1.a_score > history_s1.b_score
                        AND history_s2.a_score > history_s2.b_score THEN 'a'
                    WHEN history_s1.a_score < history_s1.b_score
                        AND history_s2.a_score < history_s2.b_score THEN 'b'
                    ELSE 'draw'
                END
            ) OR (
                t.set_format = 'two_aggregate'
                AND history_s3.id IS NULL
                AND (
                    (
                        history_s1.a_score + history_s2.a_score > history_s1.b_score + history_s2.b_score
                        AND tf.result = 'a' AND tf.jus_a IS NULL AND tf.jus_b IS NULL
                    ) OR (
                        history_s1.a_score + history_s2.a_score < history_s1.b_score + history_s2.b_score
                        AND tf.result = 'b' AND tf.jus_a IS NULL AND tf.jus_b IS NULL
                    ) OR (
                        history_s1.a_score + history_s2.a_score = history_s1.b_score + history_s2.b_score
                        AND tf.jus_a IS NOT NULL AND tf.jus_b IS NOT NULL
                        AND (
                            (tf.jus_a = tf.jus_b + 2 AND tf.result = 'a')
                            OR (tf.jus_b = tf.jus_a + 2 AND tf.result = 'b')
                        )
                    )
                )
            ) OR (
                t.set_format = 'best_of_three'
                AND tf.jus_a IS NULL AND tf.jus_b IS NULL
                AND (
                    (
                        history_s3.id IS NULL
                        AND (
                            (history_s1.a_score > history_s1.b_score AND history_s2.a_score > history_s2.b_score AND tf.result = 'a')
                            OR (history_s1.a_score < history_s1.b_score AND history_s2.a_score < history_s2.b_score AND tf.result = 'b')
                        )
                    ) OR (
                        history_s3.id IS NOT NULL
                        AND (
                            (history_s1.a_score > history_s1.b_score AND history_s2.a_score < history_s2.b_score)
                            OR (history_s1.a_score < history_s1.b_score AND history_s2.a_score > history_s2.b_score)
                        )
                        AND (
                            (history_s3.a_score > history_s3.b_score AND tf.result = 'a')
                            OR (history_s3.a_score < history_s3.b_score AND tf.result = 'b')
                        )
                    )
                )
            )
        )");

        return $query;
    }
}
