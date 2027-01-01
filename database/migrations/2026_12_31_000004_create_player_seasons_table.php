<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('player_seasons', function (Blueprint $table) {
            $table->id();

            $table->foreignId('season_id')
                ->constrained('seasons')
                ->restrictOnDelete();

            $table->foreignId('player_id')
                ->constrained('players')
                ->restrictOnDelete();

            // Salinan identitas saat pengarsipan.
            $table->string('player_name');
            $table->enum('gender', ['L', 'P']);

            $table->integer('initial_score');

            $table->unsignedInteger('played_count')
                ->default(0);

            $table->unsignedInteger('wins')
                ->default(0);

            $table->unsignedInteger('draws')
                ->default(0);

            $table->unsignedInteger('losses')
                ->default(0);

            $table->bigInteger('total_score');

            $table->unsignedInteger('rank_position')
                ->nullable();

            $table->timestamps();

            $table->unique([
                'season_id',
                'player_id'
            ]);

            $table->index([
                'season_id',
                'gender',
                'rank_position'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_seasons');
    }
};
