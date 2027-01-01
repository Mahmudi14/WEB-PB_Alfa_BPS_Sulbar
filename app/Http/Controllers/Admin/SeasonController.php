<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BadmintonMatch;
use App\Models\MatchRule;
use App\Models\PlayerAchievement;
use App\Models\Season;
use App\Models\TournamentFixture;
use App\Services\CompletedMatchQuery;
use App\Services\PlayerRankingService;
use App\Services\SeasonService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SeasonController extends Controller
{
    public function index()
    {
        $seasons = Season::query()->withCount('playerSeasons')->orderByDesc('starts_on')->orderByDesc('id')->paginate(20);
        return view('admin.seasons.index', [
            'seasons' => $seasons,
            'activeSeason' => Season::activeOrNull(),
            'total' => Season::count(),
            'closedCount' => Season::whereNotNull('closed_at')->count(),
            'minDate' => $this->earliestStartDate(),
            'todayDate' => today()->toDateString(),
        ]);
    }

    public function create()
    {
        if (Season::activeOrNull()) {
            return redirect()->route('admin.seasons.index')->with('error', 'Akhiri musim aktif sebelum membuat musim baru.');
        }
        $latest = Season::query()->orderByDesc('starts_on')->orderByDesc('id')->first();
        return view('admin.seasons.create', [
            'latest' => $latest,
            'points' => $latest?->rankingPoints() ?? MatchRule::rankingPoints(),
            'minDate' => $this->earliestStartDate(),
            'todayDate' => today()->toDateString(),
        ]);
    }

    private function earliestStartDate(): ?string
    {
        // Tanggal akhir musim sebelumnya boleh menjadi tanggal mulai musim baru.
        $lastEnd = Season::query()->max('ends_on');
        return $lastEnd === null ? null : Carbon::parse($lastEnd)->toDateString();
    }

    public function store(Request $request, SeasonService $service)
    {
        $season = $service->createSeason($request->all(), $request->user());
        return redirect()->route('admin.seasons.show', $season)->with('success', $season->name . ' berhasil dimulai.');
    }

    public function correctInitialScore(Request $request, Season $season, SeasonService $service)
    {
        $service->correctInitialScore($season->id, $request->all(), $request->user());
        return redirect()->route('admin.seasons.show', $season)
            ->with('success', 'Skor awal standar dan skor awal pemain telah dikoreksi. Arsip musim tidak berubah.');
    }

    public function close(Request $request, Season $season, SeasonService $service)
    {
        $data = $request->validate(['ends_on' => ['required', 'date_format:Y-m-d'], 'confirmation' => ['required', 'string', 'max:255']]);
        $service->closeSeason($season->id, $data['ends_on'], $data['confirmation'], $request->user());
        return redirect()->route('admin.seasons.show', $season)->with('success', 'Musim diakhiri. Ranking, statistik, prestasi, dan hasil telah dikunci.');
    }

    public function show(Request $request, Season $season, PlayerRankingService $rankingService)
    {
        $tab = $request->query('tab', 'detail');
        if (!in_array($tab, ['detail', 'ranking', 'pertandingan', 'prestasi'], true)) $tab = 'detail';
        $gender = $request->query('gender') === 'P' ? 'P' : 'L';
        $regular = CompletedMatchQuery::verifiedRegular()->where('m.season_id', $season->id);
        $fixtures = CompletedMatchQuery::verifiedTournament()->where('tf.season_id', $season->id);
        $counts = ['Reguler' => (clone $regular)->count(), 'Liga' => (clone $fixtures)->where('t.format', 'liga')->count(), 'Cup' => (clone $fixtures)->where('t.format', 'cup')->count()];
        $excluded = DB::table('matches')->where('season_id', $season->id)->whereNull('deleted_at')->count() - $counts['Reguler'];
        $excluded += DB::table('tournament_fixtures')->where('season_id', $season->id)->where('is_bye', false)->count() - $counts['Liga'] - $counts['Cup'];
        $players = $season->isActive() ? $rankingService->forActiveSeason($season, true) : $season->playerSeasons()->get();
        $playerCount = $players->count();
        $ranking = $players->filter(fn($p) => $p->gender === $gender && $p->rank_position !== null)->sortBy('rank_position')->values();
        $matches = null;
        if ($tab === 'pertandingan') {
            $union = (clone $regular)->selectRaw("'reguler' as source, m.id as source_id, m.played_on as played_on")
                ->unionAll((clone $fixtures)->selectRaw("'turnamen' as source, tf.id as source_id, tf.played_on as played_on"));
            $matches = DB::query()->fromSub($union, 'hasil')->orderByDesc('played_on')->orderByDesc('source_id')->orderBy('source')->paginate(20)->withQueryString();
            $rows = $matches->getCollection();
            $rs = BadmintonMatch::with('participants')->whereIn('id', $rows->where('source', 'reguler')->pluck('source_id'))->get()->keyBy('id');
            $fs = TournamentFixture::with(['tournament', 'entryA.players', 'entryB.players', 'sets'])->whereIn('id', $rows->where('source', 'turnamen')->pluck('source_id'))->get()->keyBy('id');
            $matches->setCollection($rows->map(function ($r) use ($rs, $fs) {
                if ($r->source === 'reguler') {
                    $m = $rs->get($r->source_id);
                    if (!$m) return null;
                    return [
                        'date' => $m->played_on,
                        'type' => 'Reguler',
                        'name' => null,
                        'a' => $m->participants->where('team', 'a')->sortBy('slot')->pluck('display_name')->implode(' / '),
                        'b' => $m->participants->where('team', 'b')->sortBy('slot')->pluck('display_name')->implode(' / '),
                        'score' => "$m->set1_a:$m->set1_b / $m->set2_a:$m->set2_b",
                        'url' => route('admin.matches.show', $m)
                    ];
                }
                $m = $fs->get($r->source_id);
                if (!$m || !$m->tournament) return null;
                $score = $m->sets->map(fn($s) => "$s->a_score:$s->b_score")->implode(' / ');
                if ($m->jus_a !== null && $m->jus_b !== null) $score .= " · Jus $m->jus_a:$m->jus_b";
                return [
                    'date' => $m->played_on,
                    'type' => strtoupper($m->tournament->format),
                    'name' => $m->tournament->name,
                    'a' => $m->entryNameForSeason($m->entryA),
                    'b' => $m->entryNameForSeason($m->entryB),
                    'score' => $score,
                    'url' => route('admin.matches.fixtures.show', $m)
                ];
            })->filter()->values());
        }
        $awards = $season->isActive() ? collect() : PlayerAchievement::query()->where('source_type', 'season')->where('season_id', $season->id)->orderBy('placement')->get();
        $names = $season->isActive() ? collect() : $players->keyBy('player_id');
        return view('admin.seasons.show', compact('season', 'tab', 'gender', 'counts', 'excluded', 'playerCount', 'ranking', 'matches', 'awards', 'names') + [
            'points' => $season->rankingPoints(),
        ]);
    }
}
