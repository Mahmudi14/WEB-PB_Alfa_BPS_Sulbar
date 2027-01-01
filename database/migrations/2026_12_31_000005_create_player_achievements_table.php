<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('player_achievements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('player_id')
                ->constrained('players')
                ->restrictOnDelete();

            $table->foreignId('season_id')
                ->nullable()
                ->constrained('seasons')
                ->restrictOnDelete();

            $table->foreignId('tournament_id')
                ->nullable()
                ->constrained('tournaments')
                ->cascadeOnDelete();

            $table->enum('source_type', [
                'season',
                'tournament',
                'manual',
            ]);

            $table->string('source_key', 100);

            $table->unsignedSmallInteger('placement')
                ->nullable();

            $table->string('title');

            $table->string('description', 500)
                ->nullable();

            $table->date('awarded_on')
                ->nullable();

            $table->timestamps();

            $table->unique([
                'player_id',
                'source_key',
            ]);

            $table->index([
                'player_id',
                'awarded_on',
            ]);

            $table->index([
                'season_id',
                'source_type',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_achievements');
    }
};
