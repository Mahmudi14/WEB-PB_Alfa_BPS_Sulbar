<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seasons', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();

            // 1 = aktif, NULL = tidak aktif.
            $table->unsignedTinyInteger('active_slot')
                ->nullable()->unique();

            $table->integer('initial_score')->nullable();

            // Aturan poin dibekukan saat musim ditutup.
            $table->integer('ranking_win_points')->nullable();
            $table->integer('ranking_draw_points')->nullable();
            $table->integer('ranking_loss_points')->nullable();

            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });

        // Musim pertama mencakup riwayat existing.
        // Tidak mereset poin maupun mengubah pertandingan.
        DB::table('seasons')->insert([
            'name' => 'Musim 2026',
            'starts_on' => null,
            'ends_on' => null,
            'active_slot' => 1,
            'initial_score' => null,
            'ranking_win_points' => null,
            'ranking_draw_points' => null,
            'ranking_loss_points' => null,
            'closed_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('seasons');
    }
};
