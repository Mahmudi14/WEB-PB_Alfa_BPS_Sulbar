<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureMatchSeason;
use App\Models\BadmintonMatch;
use App\Models\Season;
use App\Models\TournamentFixture;
use App\Services\CompletedMatchQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MatchHistoryController extends Controller
{
    public function index(Request $request)
    {
        $activeSeason = Season::activeOrNull();
        $seasons = Season::query()
            ->where(fn($q) => $q->where('active_slot', 1)->orWhereNotNull('closed_at'))
            ->orderByDesc('id')->get();
        $choices = $seasons->pluck('id')->map(fn($id) => (string) $id)->all();

        $data = $request->validate([
            'season' => ['nullable', 'string', Rule::in(['all', ...$choices])],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $seasonKey = $data['season'] ?? ($activeSeason ? (string) $activeSeason->id : ($seasons->first() ? (string) $seasons->first()->id : 'all'));
        $selectedSeason = $seasonKey === 'all' ? null : $seasons->firstWhere('id', (int) $seasonKey);
        $tanggal = $data['tanggal'] ?? null;
        $canAddInSelection = $activeSeason !== null && ($selectedSeason === null || $selectedSeason->isActive());

        $regular = CompletedMatchQuery::verifiedRegular()->selectRaw("
            'reguler' AS sumber,
            m.id AS sumber_id,
            m.played_on AS tanggal_main,
            m.created_at AS urutan, m.season_id AS season_id
        ");
        $tournament = CompletedMatchQuery::verifiedTournament()->selectRaw("
            'turnamen' AS sumber,
            tf.id AS sumber_id,
            tf.played_on AS tanggal_main,
            tf.updated_at AS urutan, tf.season_id AS season_id
        ");

        foreach ([[$regular, 'm.played_on'], [$tournament, 'tf.played_on']] as [$query, $column]) {
            if ($selectedSeason !== null) {
                $query->where(str_replace('played_on', 'season_id', $column), $selectedSeason->id);
            }
            if ($tanggal !== null) {
                $query->whereDate($column, $tanggal);
            }
        }

        $matches = DB::query()->fromSub($regular->unionAll($tournament), 'riwayat')
            ->orderByDesc('tanggal_main')->orderByDesc('urutan')
            ->orderByDesc('sumber_id')->orderBy('sumber')->paginate(20)
            ->appends(['season' => $seasonKey, 'tanggal' => $tanggal]);
        $page = $matches->getCollection();

        $regulars = BadmintonMatch::query()->with('participants.player')
            ->whereIn('id', $page->where('sumber', 'reguler')->pluck('sumber_id'))
            ->get()->keyBy('id');
        $fixtures = TournamentFixture::query()
            ->with(['tournament', 'entryA.players', 'entryB.players', 'sets'])
            ->whereIn('id', $page->where('sumber', 'turnamen')->pluck('sumber_id'))
            ->get()->keyBy('id');

        $matches->setCollection($page->map(function ($row) use ($regulars, $fixtures, $activeSeason) {
            $editableSeason = $activeSeason !== null && (int) $row->season_id === (int) $activeSeason->id && EnsureMatchSeason::containsDate(
                $activeSeason,
                $row->tanggal_main === null ? null : Carbon::parse($row->tanggal_main)->toDateString()
            );

            // Pisahkan alasan penguncian dari izin membuka editor.
            $seasonLockReason = match (true) {
                $editableSeason => null,
                $activeSeason === null => 'Tidak ada musim aktif. Pertandingan terkunci.',
                $row->season_id === null => 'Musim pertandingan belum ditetapkan. Periksa data pertandingan.',
                (int) $row->season_id !== (int) $activeSeason->id => 'Pertandingan berasal dari musim yang sudah berakhir dan terkunci.',
                default => 'Tanggal pertandingan tidak sesuai dengan periode musim aktif.',
            };

            if ($row->sumber === 'reguler') {
                $match = $regulars->get($row->sumber_id);
                if ($match) {
                    $match->history_source = 'reguler';
                    $match->season_editable = $editableSeason;
                    $match->lock_reason = $seasonLockReason;
                }
                return $match;
            }

            $fixture = $fixtures->get($row->sumber_id);
            if (!$fixture || !$fixture->tournament) {
                return null;
            }

            $participants = collect();
            foreach (['a' => $fixture->entryA, 'b' => $fixture->entryB] as $side => $entry) {
                foreach ($entry?->players ?? collect() as $index => $player) {
                    $participants->push((object) [
                        'team' => $side,
                        'slot' => $player->pivot?->slot ?? ($index + 1),
                        'display_name' => $fixture->playerNameForSeason($player),
                    ]);
                }
            }
            $sets = $fixture->sets->keyBy('set_number');

            return (object) [
                'history_source' => $fixture->tournament->format,
                'tournament_name' => $fixture->tournament->name,
                'round_number' => $fixture->round_number,
                'tournament_url' => route('tournaments.show', [
                    'tournament' => $fixture->tournament_id,
                    'bagian' => 'pertandingan',
                    'ronde' => $fixture->round_number,
                ]),
                'edit_url' => route('tournaments.fixtures.edit', [$fixture->tournament_id, $fixture->id]),
                'played_on' => Carbon::parse($row->tanggal_main),
                'participants' => $participants,
                'result' => $fixture->result === 'draw' ? 'seri' : $fixture->result,
                'set1_a' => $sets->get(1)?->a_score,
                'set1_b' => $sets->get(1)?->b_score,
                'set2_a' => $sets->get(2)?->a_score,
                'set2_b' => $sets->get(2)?->b_score,
                'set3_a' => $sets->get(3)?->a_score,
                'set3_b' => $sets->get(3)?->b_score,
                'jus_a' => $fixture->jus_a,
                'jus_b' => $fixture->jus_b,
                'shuttlecock_count' => $fixture->shuttlecock_count,
                'created_by' => null,
                // Turnamen dihentikan tetap terlihat, tetapi hasilnya terkunci.
                'season_editable' => $editableSeason && $fixture->tournament->status !== 'cancelled',
                'lock_reason' => $fixture->tournament->status === 'cancelled'
                    ? 'Turnamen dihentikan. Hasil pertandingan terkunci permanen.'
                    : $seasonLockReason,
            ];
        })->filter()->values());

        return view('matches.index', compact(
            'matches',
            'tanggal',
            'seasons',
            'selectedSeason',
            'seasonKey',
            'canAddInSelection'
        ));
    }
}
