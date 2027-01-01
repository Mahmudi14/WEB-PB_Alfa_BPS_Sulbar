<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_rules', function (Blueprint $table) {
            $table->id();

            $table->integer('ranking_win_points')
                ->default(30);

            $table->integer('ranking_draw_points')
                ->default(10);

            $table->integer('ranking_loss_points')
                ->default(-30);

            $table->timestamps();
        });

        $points = [
            'ranking_win_points' => 30,
            'ranking_draw_points' => 10,
            'ranking_loss_points' => -30,
        ];

        // Pertahankan pengaturan jika migration
        // sebelumnya sudah diterapkan.
        if (Schema::hasColumns(
            'site_settings',
            array_keys($points)
        )) {
            $previous = DB::table('site_settings')
                ->where('id', 1)
                ->first();

            if ($previous !== null) {
                foreach ($points as $column => $default) {
                    $points[$column] = (int) (
                        $previous->{$column} ?? $default
                    );
                }
            }
        }

        // Satu baris pengaturan untuk Ranking Global.
        DB::table('match_rules')->insert([
            'id' => 1,
            ...$points,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('match_rules');
    }
};
