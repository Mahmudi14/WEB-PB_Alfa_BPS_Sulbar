@extends('layouts.admin')

@section('title', 'Detail Pemain - Admin PB Alfa')
@section('page_title', 'Detail Pemain')

@push('styles')
<style>
    /* Scoped: hanya Detail Pemain admin. */
    .adm-player-profile {
        display: grid;
        gap: 14px;
        min-width: 0;
    }

    .adm-player-profile .adm-page__heading {
        margin-bottom: 0;
    }

    .appd-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 20px;
        border-radius: 15px;
        min-width: 0;
        background: #edf1fa;
        color: #263b59;
        border: 1px solid #d8e0f1;
    }

    .appd-identity {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        flex: 1;
    }

    .appd-avatar {
        display: grid;
        place-items: center;
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        border-radius: 14px;
        background: #dce5fa;
        color: #3e5489;
    }

    .appd-avatar svg {
        width: 32px;
        height: 32px;
    }

    .appd-identity__text {
        min-width: 0;
    }

    .appd-identity h3 {
        margin: 0 0 3px;
        color: #263b59;
        font-size: 21px;
        line-height: 1.25;
        overflow-wrap: anywhere;
    }

    .appd-identity p {
        margin: 0;
        font-size: 12px;
        color: #536783;
        overflow-wrap: anywhere;
    }

    .appd-status {
        display: inline-block;
        margin-top: 5px;
        font-size: 11px;
        font-weight: 700;
        color: #207b42;
    }

    .appd-status.is-inactive {
        color: #936014;
    }

    .appd-score {
        flex: 0 1 auto;
        min-width: 0;
        text-align: right;
    }

    .appd-score small {
        display: block;
        color: #536783;
        font-size: 10px;
        font-weight: 700;
    }

    .appd-score strong {
        display: block;
        font-size: clamp(23px, 3vw, 34px);
        color: #263b59;
        line-height: 1.2;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums;
    }

    .appd-score span {
        display: block;
        color: #405a93;
        font-size: 11px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .appd-tabs {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 5px;
        border: 1px solid #dce6ef;
        background: #eaf0f6;
        border-radius: 12px;
        padding: 5px;
    }

    .appd-tabs a {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-align: center;
        min-width: 0;
        min-height: 44px;
        padding: 8px 6px;
        color: #526e85;
        font-size: 12px;
        font-weight: 750;
        line-height: 1.3;
        text-decoration: none;
        border-radius: 8px;
    }

    .appd-tabs a:hover {
        background: #dce9f5;
        color: #1769aa;
    }

    .appd-tabs a[aria-current="page"] {
        background: #1769aa;
        color: #fff;
    }

    .appd-tabs a:focus-visible {
        outline: 2px solid #1769aa;
        outline-offset: 2px;
    }

    .appd-grid {
        display: grid;
        grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr);
        gap: 12px;
        align-items: start;
    }

    .appd-stack {
        display: grid;
        gap: 12px;
        min-width: 0;
    }

    .adm-player-profile .adm-card {
        padding: 17px;
    }

    .adm-player-profile .adm-player-section-title {
        margin-bottom: 12px;
    }

    .adm-player-profile .adm-player-detail__list>div {
        padding: 10px 0;
        gap: 10px;
    }

    .adm-player-profile .adm-player-detail__list dd {
        min-width: 0;
    }

    .appd-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 7px;
    }

    .appd-stat {
        display: grid;
        gap: 4px;
        min-width: 0;
        text-align: center;
        padding: 10px 5px;
        border-radius: 8px;
        background: #eaf2fa;
        color: #1769aa;
    }

    .appd-stat--wins {
        background: #eaf7ee;
        color: #207b42;
    }

    .appd-stat--draws {
        background: #fff3df;
        color: #936014;
    }

    .appd-stat--losses {
        background: #fceeee;
        color: #b34242;
    }

    .appd-stat strong {
        font-size: 22px;
        line-height: 1.15;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums;
    }

    .appd-stat span {
        font-size: 10px;
        font-weight: 650;
    }

    .appd-rate {
        display: flex;
        justify-content: space-between;
        margin: 12px 0 5px;
        color: #597489;
        font-size: 11px;
        gap: 8px;
    }

    .appd-rate strong {
        color: #207b42;
    }

    .appd-progress {
        width: 100%;
        height: 7px;
        accent-color: #318a53;
    }

    .appd-history {
        display: grid;
        gap: 6px;
    }

    .appd-history-row {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(0, .7fr) minmax(0, 1fr) minmax(0, .6fr);
        align-items: center;
        gap: 8px;
        padding: 10px 8px;
        background: #f5f8fb;
        border: 1px solid #e5ecf3;
        border-radius: 7px;
    }

    .appd-history-row>* {
        min-width: 0;
        overflow-wrap: anywhere;
        font-size: 12px;
        color: #25445b;
    }

    .appd-history-row--head {
        background: transparent;
        border: 0;
        padding-block: 4px;
        font-weight: 700;
    }

    .appd-history-row--head>* {
        color: #597489;
        font-size: 11px;
    }

    .appd-history-row> :not(:first-child) {
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    .appd-history-row small {
        display: block;
        color: #597489;
        font-size: 10px;
    }

    .appd-award {
        display: flex;
        gap: 10px;
        align-items: center;
        border-bottom: 1px solid #e8eef4;
        padding: 10px 0;
    }

    .appd-award:last-child {
        border: 0;
    }

    .appd-award-icon {
        display: grid;
        place-items: center;
        flex: 0 0 36px;
        height: 36px;
        border-radius: 9px;
        background: #fff3df;
        color: #936014;
    }

    .appd-award-icon svg {
        width: 22px;
        height: 22px;
    }

    .appd-award>div {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .appd-award strong {
        display: block;
        color: #173b5a;
        font-size: 13px;
    }

    .appd-award p,
    .appd-award small {
        margin: 2px 0;
        font-size: 11px;
        color: #597489;
    }

    .appd-empty {
        color: #597489;
        font-size: 12px;
        padding: 12px 0;
        margin: 0;
    }

    .appd-account-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #e8eef4;
    }

    .appd-account-row:last-child {
        border-bottom: 0;
    }

    .appd-account-row>div {
        min-width: 0;
    }

    .appd-account-row h4 {
        font-size: 13px;
        margin: 0 0 4px;
        color: #173b5a;
    }

    .appd-account-row p {
        font-size: 12px;
        color: #597489;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .appd-account-row form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        flex-shrink: 0;
        max-width: 100%;
    }

    .appd-account-row .adm-select-shell {
        width: 155px;
        max-width: 100%;
    }

    .adm-player-profile .adm-player-detail__status {
        margin-top: 0;
    }

    @media (max-width: 1000px) {
        .appd-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 600px) {
        .adm-player-profile {
            gap: 10px;
        }

        .adm-player-profile .adm-card {
            padding: 12px;
        }

        .appd-hero {
            padding: 13px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .appd-identity {
            flex-basis: 100%;
        }

        .appd-identity h3 {
            font-size: 18px;
        }

        .appd-avatar {
            width: 44px;
            height: 44px;
            flex-basis: 44px;
        }

        .appd-avatar svg {
            width: 26px;
            height: 26px;
        }

        .appd-score {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: 3px 8px;
            flex-basis: 100%;
            text-align: left;
            border-top: 1px solid #d8e0f1;
            padding-top: 9px;
        }

        .appd-score strong {
            font-size: 24px;
            text-align: right;
            grid-row: span 2;
        }

        .appd-tabs a {
            font-size: 11px;
            padding: 7px 4px;
        }

        .appd-stats {
            gap: 4px;
        }

        .appd-stat {
            padding: 9px 3px;
        }

        .appd-stat strong {
            font-size: 18px;
        }

        .appd-stat span {
            font-size: 9px;
        }

        .appd-history-row {
            gap: 5px;
            padding-inline: 5px;
        }

        .appd-history-row>* {
            font-size: 11px;
        }

        .appd-history-row--head>* {
            font-size: 10px;
        }

        .appd-account-row {
            align-items: stretch;
            flex-direction: column;
        }

        .appd-account-row form {
            width: 100%;
        }

        .appd-account-row .adm-select-shell {
            flex: 1 1 120px;
        }

        .appd-account-row .adm-btn {
            flex: 1 1 auto;
        }
    }
</style>
@endpush

@section('content')
@php
$user = $player->user;
$isActive = !$player->trashed();
$isProtected = $user && ($user->role === 'admin' || (int) $user->id === (int) auth()->id());
$canManageAccount = $isActive && $user && !$isProtected && in_array($user->role, ['pemain', 'pengelola'], true);
$roleLabel = match ($user?->role) {
'admin' => 'Admin', 'pengelola' => 'Pengelola', 'pemain' => 'Pemain', default => 'Tanpa Akun',
};
$genderLabel = $player->gender === 'P' ? 'Putri' : 'Putra';
$formatNumber = fn ($number) => $number === null ? '—' : number_format($number, 0, ',', '.');
$loginLabel = !$user ? 'Tanpa akun' : (!$isActive || !$user->is_active || !$player->email ? 'Nonaktif' : 'Aktif');
@endphp

<div class="adm-page adm-player-detail adm-player-profile pb-admin-hero-scope">
    @include('admin.players._header', [
    'heroTitle' => 'DETAIL',
    'heroEyebrow' => 'PLAYER DETAIL',
    'heroDescription' => 'Profil, statistik, dan akun.',
    'heroBackUrl' => route('admin.players.index'),
    'heroEditUrl' => $isActive ? route('admin.players.edit', $player->id) : null,
    ])

    @if($errors->any())
    <div class="adm-alert adm-alert--error" role="alert">
        @foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach
    </div>
    @endif

    <section class="appd-hero" aria-label="Identitas pemain">
        <div class="appd-identity">
            <span class="appd-avatar" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 21v-2a8 8 0 0 1 16 0v2" />
                </svg>
            </span>
            <div class="appd-identity__text">
                <h3>{{ $player->name }}</h3>
                <p>{{ $genderLabel }} · {{ $roleLabel }}</p>
                <span class="appd-status {{ !$isActive ? 'is-inactive' : '' }}">{{ $isActive ? '● Pemain Aktif' : '●
                    Pemain Nonaktif' }}</span>
            </div>
        </div>
        <div class="appd-score">
            <small>POIN · {{ ($activeSeason?->name ?? 'Tidak ada musim aktif') }}</small>
            <strong>{{ $formatNumber($stats?->total_score) }}</strong>
            <span>{{ $stats?->rank_position !== null ? '#' . $stats->rank_position . ' ' . $genderLabel : 'Tidak
                berperingkat' }}</span>
        </div>
    </section>

    {{-- Navigasi GET: bisa dibuka langsung, refresh, dan back tanpa JavaScript. --}}
    <nav class="appd-tabs" aria-label="Bagian detail pemain">
        @foreach(['profil' => 'Profil & Statistik', 'riwayat' => 'Riwayat & Prestasi', 'akun' => 'Akun & Akses'] as $key
        => $label)
        <a href="{{ route('admin.players.show', ['player' => $player->id, 'tab' => $key]) }}" @if($tab===$key)
            aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>

    @if($tab === 'profil')
    <div class="appd-grid">
        <section class="adm-card">
            <div class="adm-player-section-title">
                <h3>Informasi Pemain</h3>
                <p>Identitas dan skor awal musim berjalan.</p>
            </div>
            <dl class="adm-player-detail__list">
                <div>
                    <dt>Nama Lengkap</dt>
                    <dd>{{ $player->name }}</dd>
                </div>
                <div>
                    <dt>Jenis Kelamin</dt>
                    <dd>{{ $player->gender === 'P' ? 'Perempuan' : 'Laki-laki' }}</dd>
                </div>
                <div>
                    <dt>Email</dt>
                    <dd>{{ $player->email ?: 'Belum diisi' }}</dd>
                </div>
                <div>
                    <dt>Musim</dt>
                    <dd>{{ ($activeSeason?->name ?? 'Tidak ada musim aktif') }}</dd>
                </div>
                <div>
                    <dt>Skor Awal Musim</dt>
                    <dd>{{ $formatNumber($player->initial_score) }}</dd>
                </div>
            </dl>
            @unless($isActive)
            <p class="adm-player-detail__note">Pemain nonaktif tidak masuk ranking aktif. Statistik pertandingan yang
                valid tetap dapat dilihat.</p>
            @endunless
        </section>
        <div class="appd-stack">
            @foreach([['title' => $activeSeason ? 'Statistik Musim Berjalan' : 'Belum Ada Musim Aktif', 'subtitle' =>
            ($activeSeason?->name ?? 'Tidak ada musim aktif'), 'data' =>
            $currentStats], ['title' => 'Statistik Sepanjang Masa', 'subtitle' => 'Seluruh pertandingan valid', 'data'
            => $lifetimeStats]] as $group)
            <section class="adm-card">
                <div class="adm-player-section-title">
                    <h3>{{ $group['title'] }}</h3>
                    <p>{{ $group['subtitle'] }}</p>
                </div>
                <div class="appd-stats">
                    @foreach(['wins' => 'Menang', 'draws' => 'Seri', 'losses' => 'Kalah', 'played_count' => 'Bermain']
                    as $key => $label)
                    <div class="appd-stat appd-stat--{{ $key }}"><strong>{{ $formatNumber($group['data'][$key])
                            }}</strong><span>{{ $label }}</span></div>
                    @endforeach
                </div>
                <div class="appd-rate"><span>Win Rate</span><strong>{{ $group['data']['win_rate'] === null ? '—' :
                        number_format($group['data']['win_rate'], 1, ',', '.') . '%' }}</strong></div>
                @if($group['data']['win_rate'] !== null)
                <progress class="appd-progress" value="{{ $group['data']['win_rate'] }}" max="100"
                    aria-label="Win rate {{ $group['title'] }}"></progress>
                @else
                <p class="appd-empty">Belum ada pertandingan valid.</p>
                @endif
            </section>
            @endforeach
        </div>
    </div>
    @elseif($tab === 'riwayat')
    <div class="appd-stack">
        <section class="adm-card">
            <div class="adm-player-section-title">
                <h3>Riwayat Musim</h3>
                <p>Musim berjalan dan snapshot musim yang sudah ditutup.</p>
            </div>
            <div class="appd-history" role="table" aria-label="Riwayat musim pemain">
                <div class="appd-history-row appd-history-row--head" role="row">
                    <span role="columnheader">Musim</span><span role="columnheader">Ranking</span><span
                        role="columnheader">Poin</span><span role="columnheader">Main</span>
                </div>
                @if($activeSeason)
                <div class="appd-history-row" role="row">
                    <span role="cell"><strong>{{ ($activeSeason?->name ?? 'Tidak ada musim aktif')
                            }}</strong><small>Musim berjalan · {{ $genderLabel
                            }}</small></span>
                    <strong role="cell">{{ $stats?->rank_position !== null ? '#' . $stats->rank_position : '—'
                        }}</strong>
                    <strong role="cell">{{ $formatNumber($stats?->total_score) }}</strong>
                    <span role="cell">{{ $currentStats['played_count'] }}</span>
                </div>
                @endif
                @foreach($seasonHistory as $history)
                <div class="appd-history-row" role="row">
                    <span role="cell"><strong>{{ $history->season->name }}</strong><small>{{ $history->gender === 'P' ?
                            'Putri' : 'Putra' }}</small></span>
                    <strong role="cell">{{ $history->rank_position !== null ? '#' . $history->rank_position : '—'
                        }}</strong>
                    <strong role="cell">{{ $formatNumber($history->total_score) }}</strong>
                    <span role="cell">{{ $history->played_count }}</span>
                </div>
                @endforeach
            </div>
            @if($seasonHistory->isEmpty())<p class="appd-empty">Belum ada riwayat musim tertutup.</p>@endif
        </section>
        <section class="adm-card">
            <div class="adm-player-section-title">
                <h3>Prestasi Pemain</h3>
                <p>{{ $achievements->count() }} prestasi tercatat.</p>
            </div>
            @forelse($achievements as $achievement)
            <article class="appd-award">
                <span class="appd-award-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M8 21h8M12 17v4M7 3h10v6a5 5 0 0 1-10 0V3ZM7 5H3v2a4 4 0 0 0 4 4M17 5h4v2a4 4 0 0 1-4 4" />
                    </svg></span>
                <div>
                    <strong>{{ $achievement->title }}</strong>
                    @if($achievement->description)<p>{{ $achievement->description }}</p>@endif
                    @if($achievement->awarded_on)<small>{{
                        \Illuminate\Support\Carbon::parse($achievement->awarded_on)->locale('id')->translatedFormat('d F
                        Y') }}</small>@endif
                </div>
            </article>
            @empty
            <p class="appd-empty">Belum ada prestasi yang tercatat.</p>
            @endforelse
        </section>
    </div>
    @else
    <section class="adm-card">
        <div class="adm-player-section-title">
            <h3>Pengaturan Akun</h3>
            <p>Role, akses login dan keamanan password.</p>
        </div>
        <div class="appd-account-row">
            <div>
                <h4>Role Pengguna</h4>
                <p>{{ $roleLabel }}</p>
            </div>
            @if($canManageAccount)
            <form method="POST" action="{{ route('admin.players.role', $player->id) }}" data-single-submit
                data-confirm="Ubah role akun pemain ini?" data-confirm-title="Ubah Role">
                @csrf @method('PATCH')
                <div class="adm-select-shell"><select aria-label="Role baru" name="role"
                        class="adm-select adm-premium-select" data-admin-premium-select required>
                        <option value="pemain" @selected(old('role', $user->role) === 'pemain')>Pemain</option>
                        <option value="pengelola" @selected(old('role', $user->role) === 'pengelola')>Pengelola</option>
                    </select></div>
                <button type="submit" class="adm-btn adm-btn--primary">Simpan Role</button>
            </form>
            @endif
        </div>
        <div class="appd-account-row">
            <div>
                <h4>Akses Login</h4>
                <p>{{ $loginLabel }}{{ $user ? ' · ' . $user->email : '' }}</p>
                <p>Pengaturan ini tidak mengubah ranking atau status keanggotaan.</p>
            </div>
            @if($canManageAccount && ($user->is_active || ($player->email && $player->email === $user->email)))
            <form method="POST" action="{{ route('admin.players.status', $player->id) }}" data-single-submit
                data-confirm="{{ $user->is_active ? 'Nonaktifkan akses login tanpa mengubah keanggotaan?' : 'Aktifkan kembali akses login pemain?' }}">
                @csrf @method('PATCH')
                <input type="hidden" name="scope" value="login">
                <input type="hidden" name="status" value="{{ $user->is_active ? 'nonaktif' : 'aktif' }}">
                <button type="submit"
                    class="adm-btn {{ $user->is_active ? 'adm-btn--secondary' : 'adm-btn--primary' }}">{{
                    $user->is_active ? 'Nonaktifkan Login' : 'Aktifkan Login' }}</button>
            </form>
            @elseif($isActive && !$isProtected && (!$user || !$player->email || $player->email !== $user->email))
            <a href="{{ route('admin.players.edit', $player->id) }}" class="adm-btn adm-btn--secondary">Lengkapi
                Email</a>
            @endif
        </div>
        <div class="appd-account-row">
            <div>
                <h4>Keamanan Password</h4>
                <p>{{ $user ? (($user->role === 'pengelola' && $user->must_change_password) ? 'Wajib mengganti
                    password.' : 'Reset menggunakan password default sistem.') : 'Belum memiliki akun login.' }}</p>
            </div>
            @if($canManageAccount)
            <form method="POST" action="{{ route('admin.players.reset-password', $player->id) }}" data-single-submit
                data-confirm="Reset password {{ $player->name }} ke password default? Sesi login lama akan terputus."
                data-confirm-title="Konfirmasi Reset Password">
                @csrf
                <button type="submit" class="adm-btn adm-btn--secondary">Reset Password</button>
            </form>
            @endif
        </div>
        @if($isProtected)<p class="adm-player-detail__protected">Akun administrator dan akun sendiri dilindungi dari
            tindakan pengelolaan ini.</p>@endif
    </section>
    <section class="adm-card adm-player-detail__status">
        <div><span class="adm-eyebrow">PLAYER STATUS</span>
            <h3>Status Keanggotaan</h3>
            <p>{{ $isActive ? 'Menonaktifkan pemain akan mengeluarkannya dari ranking aktif dan menonaktifkan akses
                login terkait. Riwayat pertandingan dan prestasi tetap tersimpan.' : 'Aktifkan kembali pemain untuk
                memulihkan ranking. Akses login tetap nonaktif sampai diaktifkan secara terpisah.' }}</p>
            @if($isProtected)<p class="adm-player-detail__protected">Pemain ini tidak dapat dinonaktifkan dari halaman
                ini.</p>@endif
        </div>
        @unless($isProtected)
        <form method="POST" action="{{ route('admin.players.status', $player->id) }}" data-single-submit
            data-confirm="{{ $isActive ? 'Nonaktifkan pemain ' : 'Aktifkan kembali pemain ' }}{{ $player->name }}?"
            data-confirm-title="{{ $isActive ? 'Nonaktifkan Pemain' : 'Aktifkan Pemain' }}">
            @csrf @method('PATCH')
            <input type="hidden" name="scope" value="membership">
            <input type="hidden" name="status" value="{{ $isActive ? 'nonaktif' : 'aktif' }}">
            <button type="submit" class="adm-btn {{ $isActive ? 'adm-btn--danger' : 'adm-btn--primary' }}">{{ $isActive
                ? 'Nonaktifkan Pemain' : 'Aktifkan Kembali' }}</button>
        </form>
        @endunless
    </section>
    @endif
</div>
@endsection