<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Tournament extends Model
{
    protected $fillable = [
        'name',
        'description',
        'format',
        'match_type',
        'set_format',
        'target_points',
        'league_win_points',
        'league_draw_points',
        'league_loss_points',
        'league_legs',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'target_points' => 'integer',
            'league_win_points' => 'integer',
            'league_draw_points' => 'integer',
            'league_loss_points' => 'integer',
            'league_legs' => 'integer',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | PERLINDUNGAN TURNAMEN
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        /*
         * Tolak penghapusan jika turnamen sudah
         * memiliki data pertandingan.
         */

        static::deleting(function (Tournament $tournament) {

            if (!$tournament->canBeDeleted()) {

                throw ValidationException::withMessages([
                    'tournament' =>
                    'Turnamen tidak dapat dihapus. Jika masih berlangsung, gunakan Hentikan Turnamen.',
                ]);
            }
        });


        /*
         * Turnamen yang sudah dihentikan
         * tidak dapat diubah kembali.
         */

        static::updating(function (Tournament $tournament) {

            $previous = $tournament->getOriginal('status');

            if ($previous === 'cancelled') {

                throw ValidationException::withMessages([
                    'tournament' =>
                    'Turnamen sudah dihentikan secara permanen.',
                ]);
            }


            /*
             * Hanya turnamen yang sedang berjalan
             * yang boleh diubah menjadi cancelled.
             */

            if (
                $tournament->status === 'cancelled'
                && $previous !== 'active'
            ) {

                throw ValidationException::withMessages([
                    'tournament' =>
                    'Hanya turnamen berlangsung yang dapat dihentikan.',
                ]);
            }
        });
    }


    /*
    |--------------------------------------------------------------------------
    | PERIKSA DATA PERTANDINGAN
    |--------------------------------------------------------------------------
    */

    public function hasRecordedMatches(): bool
    {
        return $this->fixtures()

            ->where('is_bye', false)

            ->where(function ($query) {

                $query->whereNotNull('result')

                    ->orWhereNotNull('played_on')

                    ->orWhereNotNull('winner_entry_id')

                    ->orWhere('shuttlecock_count', '>', 0)

                    ->orWhereNotNull('jus_a')

                    ->orWhereNotNull('jus_b')

                    ->orWhereHas('sets');
            })

            ->exists();
    }


    /*
    |--------------------------------------------------------------------------
    | IZIN PENGHAPUSAN
    |--------------------------------------------------------------------------
    */

    public function canBeDeleted(): bool
    {
        return in_array(
            $this->status,
            ['draft', 'active'],
            true
        )

            && !$this->hasRecordedMatches();
    }


    /*
    |--------------------------------------------------------------------------
    | IZIN PENGHENTIAN
    |--------------------------------------------------------------------------
    */

    public function canBeCancelled(): bool
    {
        return $this->status === 'active';
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI PESERTA
    |--------------------------------------------------------------------------
    */

    public function entries(): HasMany
    {
        return $this->hasMany(TournamentEntry::class)

            ->orderBy('seed')

            ->orderBy('id');
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI PERTANDINGAN
    |--------------------------------------------------------------------------
    */

    public function fixtures(): HasMany
    {
        return $this->hasMany(TournamentFixture::class)

            ->orderBy('round_number')

            ->orderBy('match_number');
    }


    /*
    |--------------------------------------------------------------------------
    | RELASI PEMBUAT TURNAMEN
    |--------------------------------------------------------------------------
    */

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | LABEL SISTEM SET
    |--------------------------------------------------------------------------
    */

    public function getSetFormatLabelAttribute(): string
    {
        return match ($this->set_format) {

            'two_draw' => '2 Set — Boleh Seri',

            'two_aggregate' => '2 Set — Total Poin',

            'best_of_three' => '3 Set — Best of 3',

            default => 'Sistem Set',
        };
    }
}
