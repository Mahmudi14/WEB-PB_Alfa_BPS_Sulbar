<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\Season;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PlayerAccountController extends Controller
{
    public function updateRole(Request $request, Player $player)
    {
        $this->authorizeAdmin($request);
        $data = $request->validate([
            'role' => ['required', Rule::in(['pemain', 'pengelola'])],
        ]);

        DB::transaction(function () use ($request, $player, $data) {
            $locked = Player::query()->whereKey($player->id)->lockForUpdate()->firstOrFail();
            $user = $this->lockAccount($request, $locked);
            abort_unless($user, 403, 'Pemain belum memiliki akun.');

            if ($user->role !== $data['role']) {
                $user->role = $data['role'];
                $user->must_change_password = $data['role'] === 'pengelola';
                $this->revokeSessions($user);
                $user->save();
            }
        }, 3);

        return $this->accountPage($player->id, 'Role pemain berhasil diperbarui.');
    }

    public function updateStatus(Request $request, int $player)
    {
        $this->authorizeAdmin($request);
        $data = $request->validate([
            'scope' => ['sometimes', 'required', Rule::in(['membership', 'login'])],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);
        $scope = $data['scope'] ?? 'membership';
        $enable = $data['status'] === 'aktif';

        DB::transaction(function () use ($request, $player, $scope, $enable) {
            // Serialisasi perubahan keanggotaan dengan penutupan musim.
            if ($scope === 'membership') {
                Season::query()->where('active_slot', 1)->lockForUpdate()->first();
            }
            $locked = Player::withTrashed()->whereKey($player)->lockForUpdate()->firstOrFail();
            $user = $this->lockAccount($request, $locked);

            if ($scope === 'login') {
                abort_unless($user, 403, 'Pemain belum memiliki akun.');
                if ($enable && ($locked->trashed() || !$locked->email || $locked->email !== $user->email)) {
                    throw ValidationException::withMessages([
                        'status' => 'Aktifkan keanggotaan dan lengkapi email pemain terlebih dahulu.',
                    ]);
                }
                if ((bool) $user->is_active !== $enable) {
                    $user->is_active = $enable;
                    $this->revokeSessions($user);
                    $user->save();
                }
                return;
            }

            // Status keanggotaan berbeda dengan status akun login.
            if ($enable) {
                if ($locked->trashed()) {
                    $locked->restore();
                    // Login tidak otomatis diaktifkan saat keanggotaan dipulihkan.
                    if ($user) {
                        $user->is_active = false;
                        $this->revokeSessions($user);
                        $user->save();
                    }
                }
            } else {
                if (!$locked->trashed()) {
                    $locked->delete();
                }
                if ($user && $user->is_active) {
                    $user->is_active = false;
                    $this->revokeSessions($user);
                    $user->save();
                }
            }
        }, 3);

        $message = $scope === 'login'
            ? ($enable ? 'Akses login diaktifkan.' : 'Akses login dinonaktifkan. Keanggotaan tetap sama.')
            : ($enable ? 'Keanggotaan aktif. Periksa akses login secara terpisah.' : 'Pemain dinonaktifkan. Riwayat tetap tersimpan.');

        return $this->accountPage($player, $message);
    }

    public function resetPassword(Request $request, Player $player)
    {
        $this->authorizeAdmin($request);
        DB::transaction(function () use ($request, $player) {
            $locked = Player::query()->whereKey($player->id)->lockForUpdate()->firstOrFail();
            $user = $this->lockAccount($request, $locked);
            abort_unless($user, 403, 'Pemain belum memiliki akun.');

            $password = config('pb_alfa.player_initial_password');
            abort_unless(is_string($password) && trim($password) !== '', 500, 'Password default belum dikonfigurasi.');

            $user->password = $password;
            // Pertahankan kebijakan password existing: pengelola wajib mengganti.
            $user->must_change_password = $user->role === 'pengelola';
            $this->revokeSessions($user);
            $user->save();
        }, 3);

        return $this->accountPage($player->id, 'Password direset. Sesi login lama akan ditolak pada request berikutnya.');
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->is_active && $request->user()->isAdmin(), 403);
    }

    private function lockAccount(Request $request, Player $player): ?User
    {
        $user = $player->user()->lockForUpdate()->first();
        if ($user) {
            abort_if((int) $user->id === (int) $request->user()->id || !in_array($user->role, ['pemain', 'pengelola'], true), 403, 'Akun administrator dan akun sendiri dilindungi.');
        }
        return $user;
    }

    private function revokeSessions(User $user): void
    {
        $user->password_version = (int) $user->password_version + 1;
        $user->setRememberToken(Str::random(60));
    }

    private function accountPage(int $playerId, string $message)
    {
        return redirect()->route('admin.players.show', ['player' => $playerId, 'tab' => 'akun'])->with('success', $message);
    }
}
