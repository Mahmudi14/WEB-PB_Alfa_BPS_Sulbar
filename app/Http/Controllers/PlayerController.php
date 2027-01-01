<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Season;
use App\Services\SeasonResultGuard;
use App\Models\User;
use App\Services\SeasonRankingService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PlayerController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR PEMAIN BERDASARKAN MUSIM
    |--------------------------------------------------------------------------
    */

    public function index(
        Request $request,
        SeasonRankingService $rankingService
    ) {
        $rawSeason = $request->query('season');

        $seasonId = null;

        if ($rawSeason !== null) {
            abort_unless(is_string($rawSeason), 404);

            $seasonId = filter_var(
                $rawSeason,
                FILTER_VALIDATE_INT,
                [
                    'options' => [
                        'min_range' => 1,
                    ],
                ]
            );

            abort_if($seasonId === false, 404);
        }

        $gender = $request->query('gender', 'L');

        $selectedGender = in_array(
            $gender,
            ['L', 'P'],
            true
        ) ? $gender : 'L';

        $data = $rankingService->pageData($seasonId);

        $data['selectedGender'] = $selectedGender;

        return view('players.index', $data);
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH PEMAIN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $season = Season::activeOrNull();
        abort_unless($season, 403, 'Tidak ada musim aktif.');
        abort_if($season->initial_score === null, 403, 'Administrator harus menetapkan skor awal standar melalui Manajemen Musim.');
        return view('players.create');
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN PEMAIN
    |--------------------------------------------------------------------------
    */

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
            'initial_score' => ['missing'],
            'expected_initial_score' => ['missing'],

        ]);

        try {
            DB::transaction(function () use ($data) {
                $season = SeasonResultGuard::lockActive();
                if ($season->initial_score === null) {
                    throw ValidationException::withMessages([
                        'season_id' => 'Administrator harus menetapkan skor awal standar melalui Manajemen Musim.',
                    ]);
                }

                $userId = null;

                // Akun login dibuat jika email diisi.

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

                // Profil pemain selalu dibuat.

                Player::create([
                    'name' => $data['name'],
                    'email' => $data['email'] ?? null,
                    'gender' => $data['gender'],
                    'initial_score' => (int) $season->initial_score,
                    'user_id' => $userId,
                ]);
            }, 3);
        } catch (QueryException $exception) {

            $this->handleDuplicateEmail($exception);
        }

        return redirect()
            ->route('players.index')
            ->with(
                'success',
                !empty($data['email'])
                    ? 'Pemain dan akun login berhasil dibuat. Password menggunakan password default.'
                    : 'Pemain berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PEMAIN
    |--------------------------------------------------------------------------
    */

    public function edit(
        Request $request,
        Player $player
    ) {
        $player->load('user');

        $this->ensureCanModify(
            $request,
            $player
        );

        return view(
            'players.edit',
            compact('player')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE PEMAIN
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Player $player
    ) {
        $player->load('user');

        $this->ensureCanModify(
            $request,
            $player
        );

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
            'initial_score' => ['missing'],
            'expected_initial_score' => ['missing'],

        ]);


        /*
         * Email administrator tidak boleh dikosongkan.
         */

        if (
            $player->user?->role === 'admin'
            && empty($data['email'])
        ) {
            throw ValidationException::withMessages([
                'email' =>
                'Email akun administrator tidak boleh dikosongkan.',
            ]);
        }

        $createdAccount = false;

        try {

            DB::transaction(function () use (
                $player,
                $data,
                &$createdAccount
            ) {

                $user = $player->user;

                $email = $data['email'] ?? null;

                if ($user) {

                    /*
                     * Pertahankan password dan status
                     * aktivasi akun existing.
                     */

                    $user->name = $data['name'];

                    if ($email !== null) {

                        /*
                         * Perubahan email tidak otomatis
                         * mengaktifkan akun nonaktif.
                         */

                        $user->email = $email;
                    } else {

                        /*
                         * Email kosong menonaktifkan
                         * akses login.
                         */

                        $user->is_active = false;
                    }

                    $user->save();
                } elseif ($email !== null) {

                    /*
                     * Buat akun apabila sebelumnya
                     * pemain belum memiliki akun.
                     */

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


                /*
                 * Perbarui profil pemain.
                 * Arsip musim tidak ikut diubah.
                 */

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
            ->route('players.index')
            ->with(
                'success',
                $createdAccount
                    ? 'Data pemain dan akun login berhasil diperbarui. Password menggunakan password default.'
                    : 'Data pemain berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | NONAKTIFKAN PEMAIN
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Request $request,
        Player $player
    ) {
        $player->load('user');

        $this->ensureCanModify(
            $request,
            $player
        );


        /*
         * Administrator tidak boleh dinonaktifkan.
         */

        abort_if(
            $player->user?->role === 'admin',
            403,
            'Akun administrator tidak dapat dinonaktifkan.'
        );


        /*
         * Pengguna tidak boleh menonaktifkan
         * akun miliknya sendiri.
         */

        abort_if(
            (int) $player->user_id
                === (int) $request->user()->id,
            403,
            'Tidak dapat menonaktifkan akun sendiri.'
        );


        DB::transaction(function () use ($player) {

            /*
             * Soft delete tetap digunakan.
             * Riwayat pertandingan dan arsip musim
             * tidak ikut dihapus.
             */

            $player->delete();

            if ($player->user) {
                $player->user->update([
                    'is_active' => false,
                ]);
            }
        }, 3);


        return redirect()
            ->route('players.index')
            ->with(
                'success',
                'Pemain berhasil dinonaktifkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | NORMALISASI INPUT
    |--------------------------------------------------------------------------
    */

    private function normalizeInput(
        Request $request
    ): void {

        $email = Str::lower(
            trim(
                (string) $request->input('email', '')
            )
        );

        $request->merge([
            'name' => trim(
                (string) $request->input('name', '')
            ),

            'email' => $email === ''
                ? null
                : $email,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | PASSWORD DEFAULT
    |--------------------------------------------------------------------------
    */

    private function defaultPassword(): string
    {
        $password = config(
            'pb_alfa.player_initial_password'
        );

        if (
            !is_string($password)
            || trim($password) === ''
        ) {
            abort(
                500,
                'Password default belum dikonfigurasi.'
            );
        }

        return $password;
    }


    /*
    |--------------------------------------------------------------------------
    | HAK AKSES PENGELOLAAN PEMAIN
    |--------------------------------------------------------------------------
    */

    private function ensureCanModify(
        Request $request,
        Player $player
    ): void {

        $user = $request->user();

        // Hanya Admin dan Pengelola.

        abort_unless(
            $user->canManage(),
            403
        );

        // Administrator memiliki akses edit penuh.

        if ($user->isAdmin()) {
            return;
        }

        /*
         * Pengelola tidak dapat mengubah
         * profil akun administrator.
         */

        abort_if(
            $player->user?->role === 'admin',
            403,
            'Data Admin hanya dapat diubah oleh Admin.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PENANGANAN EMAIL DUPLIKAT
    |--------------------------------------------------------------------------
    */

    private function handleDuplicateEmail(
        QueryException $exception
    ): void {

        if (
            (string) $exception->getCode() === '23000'
            && (int) (
                $exception->errorInfo[1] ?? 0
            ) === 1062
        ) {
            throw ValidationException::withMessages([
                'email' => 'Email sudah digunakan.',
            ]);
        }

        throw $exception;
    }
}
