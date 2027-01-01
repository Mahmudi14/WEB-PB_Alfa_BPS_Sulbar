<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {

            $table->enum('status', [
                'draft',
                'active',
                'completed',
                'cancelled',
            ])
                ->default('draft')
                ->change();
        });
    }

    public function down(): void
    {
        if (
            DB::table('tournaments')
            ->where('status', 'cancelled')
            ->exists()
        ) {
            throw new RuntimeException(
                'Rollback ditolak: masih ada turnamen yang dihentikan.'
            );
        }

        Schema::table('tournaments', function (Blueprint $table) {

            $table->enum('status', [
                'draft',
                'active',
                'completed',
            ])
                ->default('draft')
                ->change();
        });
    }
};
