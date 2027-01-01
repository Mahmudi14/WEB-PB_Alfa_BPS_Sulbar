@push('styles')
<style>
    .apf-page {
        display: grid;
        gap: 14px;
        min-width: 0;
    }

    .apf-page .adm-page__heading {
        margin-bottom: 0;
    }

    .apf-season {
        display: flex;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
        padding: 15px 18px;
        border-radius: 12px;
        color: #263b59;
        background: #edf1fa;
        border: 1px solid #d8e0f1;
    }

    .apf-season>div {
        min-width: 0;
    }

    .apf-season small {
        display: block;
        color: #536783;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .06em;
    }

    .apf-season strong {
        display: block;
        color: #263b59;
        font-size: 19px;
        overflow-wrap: anywhere;
    }

    .apf-season span {
        color: #536783;
        font-size: 11px;
        text-align: right;
    }

    .apf-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
        gap: 12px;
        align-items: start;
    }

    .apf-page .adm-card {
        min-width: 0;
        padding: 18px;
    }

    .apf-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .apf-fields .adm-field {
        min-width: 0;
        margin: 0;
    }

    .apf-fields .adm-input,
    .apf-fields .adm-select-shell {
        width: 100%;
        min-width: 0;
    }

    .apf-wide {
        grid-column: 1/-1;
    }

    .apf-footer {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px solid #e5edf4;
    }

    .apf-score-auto {
        background: #edf5fb !important;
        color: #174a70 !important;
        font-weight: 800;
        cursor: default;
    }

    .apf-note {
        font-size: 12px;
        line-height: 1.55;
        color: #52718b;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .apf-aside {
        display: grid;
        gap: 10px;
        min-width: 0;
    }

    .apf-aside h3 {
        margin: 0;
        font-size: 15px;
        color: #173b5a;
    }

    .apf-info {
        background: #edf5fb;
        border-radius: 8px;
        padding: 11px;
    }

    .apf-info strong {
        display: block;
        color: #173b5a;
        font-size: 12px;
        margin-bottom: 4px;
    }

    @media(max-width:1000px) {
        .apf-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media(max-width:600px) {
        .apf-page {
            gap: 10px;
        }

        .apf-season {
            padding: 12px;
        }

        .apf-season strong {
            font-size: 17px;
        }

        .apf-page .adm-card {
            padding: 13px;
        }

        .apf-fields {
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
        }

        .apf-footer>* {
            flex: 1 1 0;
            min-width: 0;
            text-align: center;
        }
    }
</style>
@endpush

@php
$cancelUrl = $editing ? route('admin.players.show', $player->id) : route('admin.players.index');
$score = $editing ? $player->initial_score : ($activeSeason?->initial_score ?? 0);
@endphp

<div class="adm-page apf-page pb-admin-hero-scope">
    @include('admin.players._header', [
    'heroTitle' => $editing ? 'EDIT' : 'TAMBAH',
    'heroEyebrow' => $editing ? 'PLAYER EDIT' : 'PLAYER CREATE',
    'heroDescription' => $editing ? 'Perbarui identitas pemain.' : 'Tambahkan anggota PB Alfa.',
    'heroBackUrl' => $cancelUrl,
    'heroEditUrl' => null,
    ])
    <div class="apf-season">
        <div><small>MUSIM BERJALAN</small><strong>{{ ($activeSeason?->name ?? 'Tidak ada musim aktif') }}</strong></div>
        <span>{{ $activeSeason ? 'Skor awal berlaku untuk musim ini' : 'Edit identitas tetap tersedia' }}</span>
    </div>
    @if($errors->any())
    <div class="adm-alert adm-alert--error" role="alert">
        @foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach
    </div>
    @endif
    <div class="apf-layout">
        <section class="adm-card">
            <div class="adm-player-section-title">
                <h3>Informasi Pemain</h3>
                <p>Kolom bertanda * wajib diisi.</p>
            </div>
            <form method="POST"
                action="{{ $editing ? route('admin.players.update', $player->id) : route('admin.players.store') }}"
                data-single-submit>
                @csrf
                @if($editing) @method('PUT') @endif
                {{-- Nilai lama dipertahankan bila musim berubah agar skor tidak terkirim tanpa disadari. --}}
                <input type="hidden" name="season_id" value="{{ old('season_id', ($activeSeason?->id ?? 0)) }}">
                @if((int) old('season_id', ($activeSeason?->id ?? 0)) !== (int) ($activeSeason?->id ?? 0))
                <p class="apf-note">Musim telah berganti. <a
                        href="{{ $editing ? route('admin.players.edit', $player->id) : route('admin.players.create') }}">Buka
                        ulang formulir</a> sebelum menyimpan.</p>
                @endif
                <div class="apf-fields">
                    <div class="adm-field apf-wide">
                        <label for="player-name">Nama Lengkap *</label>
                        <input class="adm-input" id="player-name" name="name" value="{{ old('name', $player?->name) }}"
                            type="text" maxlength="255" required autocomplete="name" placeholder="Nama lengkap pemain">
                        @error('name')<small class="adm-field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="adm-field apf-wide">
                        <label for="player-email">Email {{ $player?->user?->isAdmin() ? '*' : '(opsional)' }}</label>
                        <input class="adm-input" id="player-email" name="email"
                            value="{{ old('email', $player?->email) }}" type="email" maxlength="255"
                            autocomplete="email" placeholder="nama@email.com" @if($player?->user?->isAdmin()) required
                        @endif>
                        <small class="adm-field-help">Tanpa email, pemain tetap bisa bertanding dan memperoleh
                            poin.</small>
                        @error('email')<small class="adm-field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="adm-field">
                        <label for="player-gender">Jenis Kelamin *</label>
                        <div class="adm-select-shell">
                            <select class="adm-select adm-premium-select" data-admin-premium-select name="gender"
                                id="player-gender" required>
                                <option value="L" @selected(old('gender', $player?->gender ?? 'L') === 'L')>Putra /
                                    Laki-laki</option>
                                <option value="P" @selected(old('gender', $player?->gender ?? 'L') === 'P')>Putri /
                                    Perempuan</option>
                            </select>
                        </div>
                        @error('gender')<small class="adm-field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="adm-field">
                        <label for="player-score">Skor Awal Musim</label>
                        <input class="adm-input apf-score-auto" id="player-score" type="text"
                            value="{{ number_format($score, 0, ',', '.') }}" readonly
                            aria-describedby="player-score-note">
                        <small class="adm-field-help" id="player-score-note">
                            @if(!$activeSeason)
                            Tidak ada musim aktif. Skor awal terkunci.
                            @elseif($activeSeason->initial_score === null)
                            Standar musim belum ditetapkan. Koreksi hanya melalui Manajemen Musim.
                            @elseif($editing && (int) $score !== (int) $activeSeason->initial_score)
                            Skor lama berbeda dari standar. Samakan seluruh pemain melalui Manajemen Musim.
                            @else
                            Otomatis mengikuti standar {{ $activeSeason->name }}. Tidak dapat diubah per pemain.
                            @endif
                        </small>
                    </div>
                </div>
                <div class="apf-footer">
                    <a class="adm-btn adm-btn--secondary" href="{{ $cancelUrl }}">Batal</a>
                    <button class="adm-btn adm-btn--primary" type="submit" @disabled((int) old('season_id',
                        ($activeSeason?->id ?? 0)) !== (int) ($activeSeason?->id ?? 0))>{{ $editing ? 'Simpan Perubahan'
                        : 'Simpan
                        Pemain' }}</button>
                </div>
            </form>
        </section>
        <aside class="adm-card apf-aside">
            <h3>Ketentuan Pemain & Akun</h3>
            <div class="apf-info"><strong>Ranking Global</strong>
                <p class="apf-note">Skor awal ditambah atau dikurangi poin dari pertandingan valid musim berjalan. Arsip
                    musim tertutup tidak diubah.</p>
            </div>
            <div class="apf-info"><strong>Akses Login</strong>
                <p class="apf-note">Email baru pada pemain tanpa akun membuat akun dengan role Pemain dan password awal
                    sesuai konfigurasi sistem. Mengosongkan email akun biasa menonaktifkan login tanpa menghapus pemain.
                </p>
            </div>
            @if($editing)
            <div class="apf-info"><strong>Pengaturan Akun</strong>
                <p class="apf-note">Perubahan profil tidak mereset password atau mengubah role. Akses yang nonaktif
                    tidak otomatis diaktifkan.</p>
            </div>
            <a class="adm-btn adm-btn--secondary"
                href="{{ route('admin.players.show', ['player' => $player->id, 'tab' => 'akun']) }}">Buka Akun &
                Akses</a>
            @endif
        </aside>
    </div>
</div>