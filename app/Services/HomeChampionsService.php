<?php

namespace App\Services;

use App\Models\Player;
use App\Models\Season;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HomeChampionsService
{
    /**
     * Read only. The podium follows the most recent CLOSED season, even when
     * that season has no awards. Never substitute the live leaderboard.
     * Each legacy card represents an official season award, not a tournament.
     */
    public function pageData(): array
    {
        $seasons = Season::query()
            ->whereNull('active_slot')
            ->whereNotNull('closed_at')
            ->orderByDesc('id')
            ->get(['id', 'name']);

        if ($seasons->isEmpty()) {
            return ['season' => null, 'podium' => collect(), 'legacy' => collect(), 'seasons' => collect()];
        }

        $awards = DB::table('player_achievements as a')
            ->join('player_seasons as ps', function ($join) {
                $join->on('ps.season_id', '=', 'a.season_id')
                    ->on('ps.player_id', '=', 'a.player_id');
            })
            ->whereIn('a.season_id', $seasons->pluck('id'))
            ->where('a.source_type', 'season')
            ->whereNull('a.tournament_id')
            ->whereIn('a.placement', [1, 2, 3])
            ->whereIn('ps.gender', ['L', 'P'])
            ->where('ps.played_count', '>', 0)
            ->where('ps.total_score', '>', 0)
            ->whereNotNull('ps.rank_position')
            ->orderByDesc('a.season_id')
            ->orderBy('ps.gender')
            ->orderBy('a.placement')
            ->orderBy('a.player_id')
            ->get([
                'a.id as award_id',
                'a.season_id',
                'a.player_id',
                'a.placement',
                'ps.player_name',
                'ps.gender',
                'ps.total_score',
            ]);

        $names = $seasons->keyBy('id');
        // Existing Player has no photo column. Reading the raw attribute of
        // the loaded model is safe until the future profile feature adds it.
        $players = $awards->isEmpty() ? collect() : Player::withTrashed()
            ->whereIn('id', $awards->pluck('player_id')->unique()->values())
            ->get()->keyBy('id');

        $champions = $awards->map(function ($award) use ($names, $players) {
            $player = $players->get($award->player_id);
            return [
                'id' => (int) $award->award_id,
                'season_id' => (int) $award->season_id,
                'season_name' => $names->get($award->season_id)->name,
                'player_id' => (int) $award->player_id,
                'name' => $award->player_name,
                'gender' => $award->gender,
                'rank' => (int) $award->placement,
                'points' => (int) $award->total_score,
                'initials' => self::initials($award->player_name),
                'photo_url' => self::photoUrl($player?->getRawOriginal('profile_photo_path')),
            ];
        })->values();

        // Hero retains all three award placements; Legacy shows winners only.
        $legacy = $champions->where('rank', 1)->values();
        $latest = $seasons->first();
        return [
            'season' => $latest,
            'podium' => $champions->where('season_id', (int) $latest->id)->values(),
            'legacy' => $legacy,
            'seasons' => $seasons->whereIn('id', $legacy->pluck('season_id'))->values(),
        ];
    }

    private static function initials(string $name): string
    {
        $parts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (!$parts) {
            return '?';
        }
        $first = Str::substr($parts[0], 0, 1);
        $last = count($parts) > 1 ? Str::substr(end($parts), 0, 1) : '';
        return Str::upper($first . $last);
    }

    private static function photoUrl(mixed $path): ?string
    {
        // Future convention: a relative path on Laravel's public disk.
        // Reject external URLs, traversal and non-image extensions.
        if (
            !is_string($path) || !preg_match('~\A[a-zA-Z0-9_/-]+(?:\.[a-zA-Z0-9_-]+)*\.(?:jpe?g|png|webp|gif|avif)\z~i', $path)
            || str_starts_with($path, '/') || str_contains($path, '..')
        ) {
            return null;
        }
        return asset('storage/' . $path);
    }
}
