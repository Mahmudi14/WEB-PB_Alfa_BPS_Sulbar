<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashTransaction;
use App\Models\Player;
use App\Models\Season;
use App\Models\Tournament;
use App\Services\CompletedMatchQuery;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $today = today();
        $activeSeason = Season::activeOrNull();
        $rankingPoints = $activeSeason?->rankingPoints();
        $seasonDays = $activeSeason?->starts_on
            ? max(0, (int) $activeSeason->starts_on->diffInDays($today) + 1)
            : null;

        // Keanggotaan aktif (bukan status akun login). Soft delete otomatis difilter.
        $playersByGender = Player::query()->selectRaw('gender, COUNT(*) AS total')
            ->groupBy('gender')->pluck('total', 'gender');
        $playerCount = (int) $playersByGender->sum();
        $menCount = (int) $playersByGender->get('L', 0);
        $womenCount = (int) $playersByGender->get('P', 0);

        // Hanya hasil yang memenuhi validasi ranking; kepemilikan musim lewat season_id.
        $regular = CompletedMatchQuery::verifiedRegular()->whereDate('m.played_on', '<=', $today->toDateString());
        $tournament = CompletedMatchQuery::verifiedTournament()->whereDate('tf.played_on', '<=', $today->toDateString());
        $regularMatchCount = $activeSeason ? $this->inSeason(clone $regular, 'm', $activeSeason)->count() : 0;
        $tournamentMatchCount = $activeSeason ? $this->inSeason(clone $tournament, 'tf', $activeSeason)->count() : 0;
        $matchCount = $regularMatchCount + $tournamentMatchCount;

        // Grafik default: 7 tanggal berbeda yang memiliki laga, lintas musim.
        // Pilihan musim aktif: agregasi per bulan; bulan kosong tidak dibuat.
        $period = $request->query('period', '7');
        if (!is_string($period) || !in_array($period, ['7', '30', 'season'], true)) {
            $period = '7';
        }
        $activity = collect();
        if ($period !== 'season' || $activeSeason) {
            $r = clone $regular;
            $t = clone $tournament;
            if ($period === 'season') {
                $r = $this->inSeason($r, 'm', $activeSeason);
                $t = $this->inSeason($t, 'tf', $activeSeason);
            }
            $activity = $this->activity($r, $t, $period);
        }

        // Progres turnamen aktif mencakup semua musim; BYE tidak termasuk laga.
        $activeTournaments = Tournament::query()->where('status', 'active')
            ->orderByDesc('id')->get(['id', 'name', 'format']);
        $tournamentActiveCount = $activeTournaments->count();
        $activeLeagueCount = $activeTournaments->where('format', 'liga')->count();
        $activeCupCount = $activeTournaments->where('format', 'cup')->count();
        $tournamentProgress = collect();
        if ($activeTournaments->isNotEmpty()) {
            $ids = $activeTournaments->pluck('id');
            $scheduled = DB::table('tournament_fixtures')->whereIn('tournament_id', $ids)
                ->where('is_bye', false)->selectRaw('tournament_id, COUNT(*) AS total')
                ->groupBy('tournament_id')->pluck('total', 'tournament_id');
            $finished = (clone $tournament)->whereIn('tf.tournament_id', $ids)
                ->selectRaw('tf.tournament_id, COUNT(*) AS total')
                ->groupBy('tf.tournament_id')->pluck('total', 'tournament_id');
            $tournamentProgress = $activeTournaments->map(function ($item) use ($scheduled, $finished) {
                $total = (int) $scheduled->get($item->id, 0);
                $done = (int) $finished->get($item->id, 0);
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'format' => $item->format,
                    'total' => $total,
                    'done' => $done,
                    'remaining' => max(0, $total - $done),
                    'percent' => $total > 0 ? min(100, (int) round(100 * $done / $total)) : 0,
                ];
            });
        }

        // Kas global: sama dengan ringkasan modul Keuangan, tanpa transaksi soft-deleted.
        // Ambang Rp1.000 mengikuti status pembayaran kok pada halaman Kas publik.
        $cash = CashTransaction::query()->selectRaw("
            COALESCE(SUM(CASE WHEN type = 'pemasukan' THEN amount ELSE 0 END), 0) AS income,
            COALESCE(SUM(CASE WHEN type = 'pengeluaran' THEN amount ELSE 0 END), 0) AS expense,
            COALESCE(SUM(CASE WHEN type = 'pemasukan' AND shuttlecock_player_id IS NOT NULL AND amount < 1000 THEN 1 ELSE 0 END), 0) AS unpaid_count,
            COALESCE(SUM(CASE WHEN shuttlecock_player_id IS NOT NULL AND shuttlecock_review_required = 1 THEN 1 ELSE 0 END), 0) AS review_count
        ")->first();
        $income = (int) ($cash?->income ?? 0);
        $expense = (int) ($cash?->expense ?? 0);
        $cashBalance = $income - $expense;
        $unpaidCount = (int) ($cash?->unpaid_count ?? 0);
        $reviewCount = (int) ($cash?->review_count ?? 0);

        return view('admin.dashboard.index', compact(
            'activeSeason',
            'rankingPoints',
            'seasonDays',
            'playerCount',
            'menCount',
            'womenCount',
            'regularMatchCount',
            'tournamentMatchCount',
            'matchCount',
            'period',
            'activity',
            'tournamentActiveCount',
            'activeLeagueCount',
            'activeCupCount',
            'tournamentProgress',
            'income',
            'expense',
            'cashBalance',
            'unpaidCount',
            'reviewCount'
        ));
    }

    private function inSeason(Builder $query, string $alias, Season $season): Builder
    {
        return $query->where($alias . '.season_id', $season->id)
            ->when($season->starts_on, fn(Builder $q) => $q->whereDate($alias . '.played_on', '>=', $season->starts_on->toDateString()))
            ->when($season->ends_on, fn(Builder $q) => $q->whereDate($alias . '.played_on', '<=', $season->ends_on->toDateString()));
    }

    private function activity(Builder $regular, Builder $tournament, string $period): Collection
    {
        // GROUP BY sebelum LIMIT: satu tanggal = satu baris, bukan satu pertandingan.
        // UNION ALL mempertahankan laga Reguler dan Turnamen pada hari yang sama.
        $r = $regular->selectRaw('DATE(m.played_on) AS game_date, COUNT(*) AS regular_count, 0 AS tournament_count')
            ->groupByRaw('DATE(m.played_on)');
        $t = $tournament->selectRaw('DATE(tf.played_on) AS game_date, 0 AS regular_count, COUNT(*) AS tournament_count')
            ->groupByRaw('DATE(tf.played_on)');
        $query = DB::query()->fromSub($r->unionAll($t), 'activity_days')
            ->selectRaw('game_date, SUM(regular_count) AS regular_count, SUM(tournament_count) AS tournament_count')
            ->groupBy('game_date')->orderByDesc('game_date');
        if ($period !== 'season') {
            $query->limit((int) $period);
        }
        $days = $query->get()->reverse()->values();

        if ($period === 'season') {
            return $days->groupBy(fn($row) => substr((string) $row->game_date, 0, 7))
                ->map(fn($rows, $month) => [
                    'date' => $month . '-01',
                    'label' => \Illuminate\Support\Carbon::parse($month . '-01')->locale('id')->translatedFormat('M Y'),
                    'regular' => (int) $rows->sum('regular_count'),
                    'tournament' => (int) $rows->sum('tournament_count'),
                ])->values();
        }

        return $days->map(fn($row) => [
            'date' => (string) $row->game_date,
            'label' => \Illuminate\Support\Carbon::parse($row->game_date)->locale('id')->translatedFormat('d M y'),
            'regular' => (int) $row->regular_count,
            'tournament' => (int) $row->tournament_count,
        ]);
    }
}
