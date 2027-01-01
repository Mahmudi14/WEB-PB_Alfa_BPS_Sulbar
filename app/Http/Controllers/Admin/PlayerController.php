<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchRule;
use App\Models\Player;
use App\Models\PlayerSeason;
use App\Models\Season;
use App\Models\User;
use App\Services\PlayerRankingService;
use App\Services\CompletedMatchQuery;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PlayerController extends Controller
{
    public function index(Request $request, PlayerRankingService $rankingService)
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', Rule::in(['L', 'P'])],
            'role' => ['nullable', Rule::in(['admin', 'pengelola', 'pemain', 'tanpa-akun'])],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $search = trim($data['q'] ?? '');
        $gender = $data['gender'] ?? '';
        $role = $data['role'] ?? '';
        $status = $data['status'] ?? '';

        // Ringkasan seluruh pemain, tidak terpengaruh filter.
        $totalCount = Player::withTrashed()->count();
        $activeCount = Player::query()->count();
        $inactiveCount = $totalCount - $activeCount;
        $activeSeason = Season::activeOrNull();

        // Ranking global musim berjalan, sebelum filter daftar admin.
        $ranking = $activeSeason ? $rankingService->forActiveSeason($activeSeason)->keyBy('id') : collect();

        $query = Player::withTrashed()->with('user');

        if ($search !== '') {
            $keyword = '%' . $search . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', $keyword)
                    ->orWhere('email', 'like', $keyword)
                    ->orWhereHas('user', fn($user) =>
                    $user->where('email', 'like', $keyword));
            });
        }

        if ($gender !== '') {
            $query->where('gender', $gender);
        }

        if ($role === 'tanpa-akun') {
            $query->whereDoesntHave('user');
        } elseif ($role !== '') {
            $query->whereHas('user', fn($user) => $user->where('role', $role));
        }

        if ($status === 'aktif') {
            $query->whereNull('players.deleted_at');
        } elseif ($status === 'nonaktif') {
            $query->whereNotNull('players.deleted_at');
        }

        $players = $query->orderBy('name')->orderBy('id')
            ->paginate(25)
            ->appends(array_filter([
                'q' => $search,
                'gender' => $gender,
                'role' => $role,
                'status' => $status,
            ], fn($value) => $value !== ''));

        foreach ($players as $player) {
            $stats = $player->trashed() ? null : $ranking->get($player->id);
            $player->rank_position = $stats?->rank_position;
            $player->total_score = $stats?->total_score;
        }

        return response()->view('admin.players.index', compact(
            'players',
            'totalCount',
            'activeCount',
            'inactiveCount',
            'activeSeason',
            'search',
            'gender',
            'role',
            'status'
        ))->header('Cache-Control', 'private, no-store, max-age=0');
    }


    public function show(
        Request $request,
        int $player,
        PlayerRankingService $rankingService
    ) {
        $player = Player::withTrashed()->with('user')->findOrFail($player);
        $activeSeason = Season::activeOrNull();

        $tab = $request->query('tab', 'profil');
        if (!in_array($tab, ['profil', 'riwayat', 'akun'], true)) {
            $tab = 'profil';
        }

        // Ranking dan poin resmi hanya untuk pemain aktif.
        $stats = $player->trashed() || !$activeSeason ? null : $rankingService->forActiveSeason($activeSeason)
            ->firstWhere('id', $player->id);

        $currentStats = $stats
            ? $this->formatStatistics($stats)
            : ($activeSeason ? $this->matchStatistics($player->id, $activeSeason) : ['played_count' => 0, 'wins' => 0, 'draws' => 0, 'losses' => 0, 'win_rate' => null]);
        $lifetimeStats = $this->matchStatistics($player->id);

        // Riwayat musim tertutup berasal dari snapshot, bukan ranking live.
        $seasonHistory = PlayerSeason::query()
            ->with('season')
            ->where('player_id', $player->id)
            ->whereHas('season', fn($q) => $q->whereNotNull('closed_at')
                ->whereNull('active_slot'))
            ->orderByDesc('season_id')
            ->get();

        $achievements = DB::table('player_achievements')
            ->where('player_id', $player->id)
            ->orderByDesc('awarded_on')
            ->orderBy('placement')
            ->orderByDesc('id')
            ->get();

        return response()->view('admin.players.show', compact(
            'player',
            'stats',
            'activeSeason',
            'currentStats',
            'lifetimeStats',
            'seasonHistory',
            'achievements',
            'tab'
        ))->header('Cache-Control', 'private, no-store, max-age=0');
    }

    // Statistik tetap tersedia untuk pemain nonaktif. Query dasar yang sama
    // menjaga konsistensi dengan Ranking Global, termasuk Liga/Cup dihentikan.
    private function matchStatistics(int $playerId, ?Season $season = null): array
    {
        $regular = CompletedMatchQuery::verifiedRegular()
            ->join('match_participants as mp', 'mp.match_id', '=', 'm.id')
            ->where('mp.player_id', $playerId)
            ->whereIn('mp.team', ['a', 'b'])
            ->selectRaw("CASE WHEN m.result = 'seri' THEN 'draw'
                WHEN m.result = mp.team THEN 'win' ELSE 'loss' END AS outcome");

        $tournamentA = CompletedMatchQuery::verifiedTournament()
            ->join('tournament_entry_players as tep', function ($join) {
                $join->on('tep.entry_id', '=', 'tf.a_entry_id')
                    ->on('tep.tournament_id', '=', 'tf.tournament_id');
            })
            ->where('tep.player_id', $playerId)
            ->selectRaw("CASE WHEN tf.result = 'draw' THEN 'draw'
                WHEN tf.result = 'a' THEN 'win' ELSE 'loss' END AS outcome");

        $tournamentB = CompletedMatchQuery::verifiedTournament()
            ->join('tournament_entry_players as tep', function ($join) {
                $join->on('tep.entry_id', '=', 'tf.b_entry_id')
                    ->on('tep.tournament_id', '=', 'tf.tournament_id');
            })
            ->where('tep.player_id', $playerId)
            ->selectRaw("CASE WHEN tf.result = 'draw' THEN 'draw'
                WHEN tf.result = 'b' THEN 'win' ELSE 'loss' END AS outcome");

        if ($season !== null) {
            foreach (
                [
                    [$regular, 'm.played_on'],
                    [$tournamentA, 'tf.played_on'],
                    [$tournamentB, 'tf.played_on']
                ] as [$query, $column]
            ) {
                $query->where(str_replace('played_on', 'season_id', $column), $season->id);
            }
        }

        $totals = DB::query()->fromSub(
            $regular->unionAll($tournamentA)->unionAll($tournamentB),
            'hasil'
        )->selectRaw("COUNT(*) AS played_count,
            COALESCE(SUM(CASE WHEN outcome = 'win' THEN 1 ELSE 0 END), 0) AS wins,
            COALESCE(SUM(CASE WHEN outcome = 'draw' THEN 1 ELSE 0 END), 0) AS draws,
            COALESCE(SUM(CASE WHEN outcome = 'loss' THEN 1 ELSE 0 END), 0) AS losses")
            ->first();

        return $this->formatStatistics($totals);
    }

    private function formatStatistics(object $stats): array
    {
        $played = (int) $stats->played_count;
        $wins = (int) $stats->wins;

        return [
            'played_count' => $played,
            'wins' => $wins,
            'draws' => (int) $stats->draws,
            'losses' => (int) $stats->losses,
            'win_rate' => $played > 0 ? round($wins * 100 / $played, 1) : null,
        ];
    }


    public function create()
    {
        $activeSeason = Season::activeOrNull();
        abort_unless($activeSeason, 403, 'Tidak ada musim aktif.');
        if ($activeSeason->initial_score === null) {
            return redirect()->route('admin.seasons.show', $activeSeason)
                ->withErrors(['initial_score' => 'Tetapkan skor awal standar sebelum menambah pemain.']);
        }
        return view('admin.players.create', compact('activeSeason'));
    }


    public function store(Request $request)
    {
        $this->normalizeInput($request);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
                Rule::unique('players', 'email'),
            ],
            'gender' => [
                'required',
                Rule::in(['L', 'P']),
            ],
            'season_id' => ['required', 'integer', 'min:1'],
            'initial_score' => ['missing'],
            'expected_initial_score' => ['missing'],
        ]);

        try {
            DB::transaction(function () use ($data) {
                $season = $this->lockSeason((int) $data['season_id']);
                // Skor awal pemain baru berasal dari database, bukan request.
                if ($season->initial_score === null) {
                    throw ValidationException::withMessages([
                        'season_id' => 'Tetapkan skor awal standar melalui Manajemen Musim sebelum menambah pemain.',
                    ]);
                }
                $initialScore = (int) $season->initial_score;
                $userId = null;

                if (!empty($data['email'])) {
                    $user = User::create([
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'password' => $this->defaultPassword(),
                        'role' => 'pemain',
                        'is_active' => true,
                        'must_change_password' => false,
                    ]);

                    $userId = $user->id;
                }

                Player::create([
                    'name' => $data['name'],
                    'email' => $data['email'] ?? null,
                    'gender' => $data['gender'],
                    'initial_score' => $initialScore,
                    'user_id' => $userId,
                ]);
            }, 3);
        } catch (QueryException $exception) {
            $this->handleDuplicateEmail($exception);
        }

        return redirect()
            ->route('admin.players.index')
            ->with(
                'success',
                !empty($data['email'])
                    ? 'Pemain dan akun login berhasil dibuat dengan password default.'
                    : 'Pemain berhasil ditambahkan.'
            );
    }


    public function edit(Player $player)
    {
        $player->load('user');

        return view('admin.players.edit', [
            'player' => $player,
            'activeSeason' => Season::activeOrNull(),
        ]);
    }


    public function update(Request $request, Player $player)
    {
        $player->load('user');

        $this->normalizeInput($request);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('players', 'email')
                    ->ignore($player->id),
                Rule::unique('users', 'email')
                    ->ignore($player->user_id),
            ],
            'gender' => [
                'required',
                Rule::in(['L', 'P']),
            ],
            'season_id' => ['required', 'integer', 'min:0'],
            'initial_score' => ['missing'],
            'expected_initial_score' => ['missing'],
        ]);

        if (
            $player->user?->role === 'admin'
            && empty($data['email'])
        ) {
            throw ValidationException::withMessages([
                'email' => 'Email akun administrator tidak boleh dikosongkan.',
            ]);
        }

        $createdAccount = false;

        try {
            DB::transaction(function () use (
                $player,
                $data,
                &$createdAccount
            ) {
                $season = $this->lockSeason((int) $data['season_id'], true);
                $player = Player::query()->whereKey($player->id)->lockForUpdate()->firstOrFail();
                $user = $player->user()->lockForUpdate()->first();
                $email = $data['email'] ?? null;

                if ($user) {
                    if ($user->isAdmin() && $email === null) {
                        throw ValidationException::withMessages([
                            'email' => 'Email akun administrator tidak boleh dikosongkan.',
                        ]);
                    }
                    $user->name = $data['name'];
                    $revoke = $email !== $player->email || ($email === null && $user->is_active);
                    if ($email !== null) {
                        $user->email = $email;
                        // Mengedit email tidak otomatis mengaktifkan akun yang diblokir.
                    } else {
                        $user->is_active = false;
                    }
                    if ($user->isDirty('email')) {
                        $user->email_verified_at = null;
                        $revoke = true;
                    }
                    if ($revoke) {
                        $user->password_version = (int) $user->password_version + 1;
                        $user->setRememberToken(Str::random(60));
                    }
                    $user->save();
                } elseif ($email !== null) {
                    $user = User::create([
                        'name' => $data['name'],
                        'email' => $email,
                        'password' => $this->defaultPassword(),
                        'role' => 'pemain',
                        'is_active' => true,
                        'must_change_password' => false,
                    ]);

                    $createdAccount = true;
                }

                $player->update([
                    'name' => $data['name'],
                    'email' => $email,
                    'gender' => $data['gender'],
                    'user_id' => $user?->id,
                ]);
            }, 3);
        } catch (QueryException $exception) {
            $this->handleDuplicateEmail($exception);
        }

        return redirect()
            ->route('admin.players.show', $player->id)
            ->with(
                'success',
                $createdAccount
                    ? 'Data pemain dan akun login baru berhasil disimpan.'
                    : 'Data pemain berhasil diperbarui.'
            );
    }


    private function lockSeason(int $expectedId, bool $allowGap = false): ?Season
    {
        // Urutan kunci sama dengan pembuatan, koreksi, dan penutupan musim.
        MatchRule::query()->whereKey(1)->lockForUpdate()->firstOrFail();
        $season = Season::query()->where('active_slot', 1)->lockForUpdate()->first();
        if ((!$season && !$allowGap) || (int) ($season?->id ?? 0) !== $expectedId) {
            throw ValidationException::withMessages([
                'season_id' => 'Musim telah berganti. Buka ulang formulir sebelum menyimpan.',
            ]);
        }

        return $season;
    }

    private function normalizeInput(Request $request): void
    {
        if (is_string($request->input('name'))) {
            $request->merge(['name' => trim($request->input('name'))]);
        }
        if (is_string($request->input('email'))) {
            $email = Str::lower(trim($request->input('email')));
            $request->merge(['email' => $email === '' ? null : $email]);
        }
    }


    private function defaultPassword(): string
    {
        $password = config('pb_alfa.player_initial_password');

        abort_unless(
            is_string($password) && trim($password) !== '',
            500,
            'Password default belum dikonfigurasi.'
        );

        return $password;
    }


    private function handleDuplicateEmail(
        QueryException $exception
    ): void {
        $code = (string) $exception->getCode();
        $vendor = (int) ($exception->errorInfo[1] ?? 0);

        if (
            $code === '23505'
            || ($code === '23000' && $vendor === 1062)
        ) {
            throw ValidationException::withMessages([
                'email' => 'Email sudah digunakan.',
            ]);
        }

        throw $exception;
    }
}
