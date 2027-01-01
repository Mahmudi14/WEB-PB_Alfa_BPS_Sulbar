@extends('layouts.admin')

@section('title', 'Detail Musim - Admin PB Alfa')
@section('page_title', 'Detail Musim')

@section('content')
@php
$seasonTabs = [
'detail' => 'Detail',
'ranking' => 'Ranking',
'pertandingan' => 'Pertandingan',
'prestasi' => 'Prestasi',
];

$genderOptions = [
'L' => 'Putra',
'P' => 'Putri',
];

$seasonFields = [
'Tanggal Mulai' => $season->starts_on?->format('d/m/Y') ?? 'Riwayat awal',
'Tanggal Akhir' => $season->ends_on?->format('d/m/Y') ?? '—',
'Skor Awal' => $season->initial_score !== null ? number_format($season->initial_score, 0, ',', '.') :
($season->isActive() ? 'Belum ditetapkan' : 'Per pemain'),
'Pemain' => $playerCount . ' pemain',
'Pertandingan Valid' => array_sum($counts) . ' laga',
'Waktu Pembuatan' => $season->created_at?->format('d/m/Y H:i') ?? '—',
'Waktu Pengakhiran' => $season->closed_at?->format('d/m/Y H:i') ?? '—',
];
@endphp

<style>
    .pb-season-card {
        border-radius: 22px;
    }

    .pb-season-table-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .pb-season-table-meta {
        color: #70839a;
        font-size: 13px;
        margin: 0;
    }

    .pb-season-gender-switch {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px;
        border-radius: 16px;
        background: #f3f7fb;
        border: 1px solid #dbe6f2;
    }

    .pb-season-gender-switch .adm-btn {
        min-width: 88px;
        padding-inline: 18px;
        border-radius: 12px;
    }

    .pb-season-scroll-hint {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0 0 10px;
        color: #7d90a6;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .02em;
    }

    .pb-season-table-wrap {
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        border: 1px solid #e3ebf3;
        border-radius: 18px;
        background: #fff;
    }

    .pb-season-table-wrap::-webkit-scrollbar {
        height: 10px;
    }

    .pb-season-table-wrap::-webkit-scrollbar-thumb {
        background: #c9d7e5;
        border-radius: 999px;
    }

    .pb-season-table {
        width: 100%;
        min-width: 860px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .pb-season-table thead th {
        background: #f6f9fc;
        color: #6f8398;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .03em;
        text-transform: uppercase;
        padding: 13px 14px;
        border-bottom: 1px solid #e4edf5;
        white-space: nowrap;
        text-align: left;
    }

    .pb-season-table thead th:first-child {
        border-top-left-radius: 18px;
    }

    .pb-season-table thead th:last-child {
        border-top-right-radius: 18px;
    }

    .pb-season-table tbody td {
        padding: 14px;
        border-bottom: 1px solid #edf2f7;
        color: #243b53;
        font-size: 14px;
        vertical-align: middle;
        background: #fff;
    }

    .pb-season-table tbody tr:nth-child(even) td {
        background: #fbfdff;
    }

    .pb-season-table tbody tr:hover td {
        background: #f7fbff;
    }

    .pb-season-table tbody tr:last-child td {
        border-bottom: none;
    }

    .pb-season-table .pb-col-rank,
    .pb-season-table .pb-col-main,
    .pb-season-table .pb-col-m,
    .pb-season-table .pb-col-s,
    .pb-season-table .pb-col-k,
    .pb-season-table .pb-cell-rank,
    .pb-season-table .pb-cell-main,
    .pb-season-table .pb-cell-m,
    .pb-season-table .pb-cell-s,
    .pb-season-table .pb-cell-k {
        text-align: center;
        width: 72px;
    }

    .pb-season-table .pb-col-player {
        min-width: 240px;
    }

    .pb-season-table .pb-cell-player strong {
        display: inline-block;
        font-size: 15px;
        color: #153b63;
        line-height: 1.35;
    }

    .pb-season-table .pb-col-score,
    .pb-season-table .pb-col-point,
    .pb-season-table .pb-cell-score,
    .pb-season-table .pb-cell-point {
        text-align: center;
        width: 130px;
        white-space: nowrap;
    }

    .pb-season-table--ranking .pb-ranking-number {
        display: inline-block;
        text-align: right;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .pb-season-table--ranking .pb-cell-score .pb-ranking-number {
        width: var(--pb-score-width, 5ch);
    }

    .pb-season-table--ranking .pb-cell-point .pb-ranking-number {
        width: var(--pb-point-width, 5ch);
    }

    .pb-season-table .pb-cell-point strong {
        color: #173f6b;
        font-size: 15px;
    }

    .pb-season-table .pb-col-date,
    .pb-season-table .pb-cell-date,
    .pb-season-table .pb-col-score-match,
    .pb-season-table .pb-cell-score-match,
    .pb-season-table .pb-col-action,
    .pb-season-table .pb-cell-action {
        white-space: nowrap;
    }

    .pb-season-table .pb-col-no,
    .pb-season-table .pb-cell-no {
        width: 70px;
        text-align: center;
    }

    .pb-season-table .pb-col-type {
        min-width: 170px;
    }

    .pb-season-table .pb-col-team {
        min-width: 210px;
    }

    .pb-season-table .pb-cell-type strong {
        color: #123e66;
        display: inline-block;
        margin-bottom: 2px;
    }

    .pb-season-table .pb-cell-type small {
        color: #7a8da3;
        font-size: 12px;
    }

    .pb-season-table .pb-cell-action .adm-btn {
        min-width: 84px;
    }

    .pb-empty {
        text-align: center;
        color: #7a8da3;
        font-weight: 600;
        padding: 28px 16px !important;
    }

    @media (max-width: 900px) {
        .pb-season-table-toolbar {
            align-items: stretch;
        }

        .pb-season-gender-switch {
            width: 100%;
            justify-content: flex-end;
        }
    }

    @media (max-width: 640px) {
        .pb-season-gender-switch {
            width: 100%;
            justify-content: stretch;
        }

        .pb-season-gender-switch .adm-btn {
            flex: 1 1 0;
            min-width: 0;
        }

        .pb-season-table-wrap {
            border-radius: 16px;
        }

        .pb-season-table thead th,
        .pb-season-table tbody td {
            padding: 12px 12px;
        }
    }
</style>

<div class="adm-page pb-season-page">
    @include('admin.seasons._header', [
    'heading' => 'DETAIL',
    'accent' => 'MUSIM.',
    'subheading' => 'DETAIL',
    'description' => 'Informasi dan hasil kompetisi.',
    'actionLabel' => 'Kembali',
    'actionUrl' => route('admin.seasons.index'),
    ])

    @include('admin.seasons._errors')

    <section class="pb-season-identity">
        <div>
            <h3>{{ $season->name }}</h3>
            <p>{{ $season->starts_on?->format('d/m/Y') ?? 'Riwayat awal' }} – {{ $season->ends_on?->format('d/m/Y') ??
                'Sekarang' }}</p>
        </div>

        <span class="pb-season-status {{ $season->isActive() ? 'pb-season-status--active' : '' }}">
            {{ $season->isActive() ? 'Aktif' : ($season->closed_at ? 'Berakhir · Terkunci' : 'Periksa data') }}
        </span>
    </section>

    <nav class="pb-season-tabs" aria-label="Detail musim">
        <?php foreach ($seasonTabs as $key => $label): ?>
        <a href="{{ route('admin.seasons.show', ['season' => $season, 'tab' => $key, 'gender' => $gender]) }}"
            class="pb-season-tab" @if($tab===$key) aria-current="page" @endif>
            {{ $label }}
        </a>
        <?php endforeach; ?>
    </nav>

    @if($tab === 'detail')
    <section class="adm-card pb-season-card">
        <h3>Informasi Musim</h3>

        <div class="pb-season-fields">
            <?php foreach ($seasonFields as $label => $value): ?>
            <div class="pb-season-field">
                <small>{{ $label }}</small>
                <strong>{{ $value }}</strong>
            </div>
            <?php endforeach; ?>
        </div>

        <h3>Aturan Poin Ranking</h3>
        @include('admin.seasons._points', ['editing' => false])
    </section>

    @if($season->isActive() && $season->closed_at === null)
    <section class="adm-card pb-season-card">
        <h3>Koreksi Skor Awal Standar</h3>
        @php
        $expectedStandard = $season->initial_score === null ? 'unset' : (string) $season->initial_score;
        @endphp
        <p>Seluruh pemain, termasuk nonaktif, akan menggunakan skor awal standar yang sama. Nilai individual lama akan
            diselaraskan. Hasil pertandingan dan arsip musim tidak berubah.</p>
        <form method="POST" action="{{ route('admin.seasons.initial-score.update', $season) }}" data-single-submit>
            @csrf
            @method('PATCH')
            <input type="hidden" name="expected_initial_score"
                value="{{ old('expected_initial_score', $expectedStandard) }}">
            <div class="pb-season-fields">
                <div class="adm-field">
                    <label for="season-initial-score">Skor Awal Standar Baru *</label>
                    <input class="adm-input" id="season-initial-score" name="initial_score" type="number" min="-999999"
                        max="999999" step="1" required value="{{ old('initial_score', $season->initial_score ?? 0) }}">
                </div>
                <div class="adm-field">
                    <label>Skor Awal Standar Saat Ini</label>
                    <input class="adm-input" type="text" readonly
                        value="{{ $season->initial_score === null ? 'Belum ditetapkan' : number_format($season->initial_score, 0, ',', '.') }}">
                </div>
            </div>
            <label style="display:flex;align-items:flex-start;gap:8px;margin:12px 0;color:#536783;font-size:13px">
                <input type="checkbox" name="confirm_score_correction" value="1" required>
                <span>Saya memahami bahwa skor awal semua pemain akan disamakan dengan standar baru pada musim
                    aktif.</span>
            </label>
            @if((string) old('expected_initial_score', $expectedStandard) !== $expectedStandard)
            <p class="pb-season-note">Skor standar telah berubah. <a
                    href="{{ route('admin.seasons.show', $season) }}">Muat ulang halaman</a>.</p>
            @endif
            <div class="pb-season-buttons">
                <button class="adm-btn adm-btn--primary" type="submit" @disabled((string) old('expected_initial_score',
                    $expectedStandard) !==$expectedStandard)>Simpan Koreksi Skor</button>
            </div>
        </form>
    </section>
    @endif

    @if($excluded > 0)
    <div class="pb-season-note pb-season-note--warn">
        {{ $excluded }} data pertandingan lama tidak memenuhi kriteria hasil valid. Tidak dihitung dalam ranking musim
        ini dan tidak dihapus otomatis. Untuk arsip lama, ranking tetap mengikuti snapshot saat ditutup.
    </div>
    @endif

    <section class="adm-card pb-season-card">
        <h3>Pengelolaan Musim</h3>

        @if($season->isActive())
        <p>
            Pengakhiran menyimpan ranking akhir dan prestasi. Hasil lama tidak dapat diubah atau dihapus. Jadwal
            turnamen yang belum dimainkan tetap dapat dilanjutkan pada musim baru.
        </p>

        <form method="POST" action="{{ route('admin.seasons.close', $season) }}" class="pb-season-card"
            style="padding:0" data-single-submit>
            @csrf
            @method('PATCH')

            <div class="pb-season-fields">
                <div class="adm-field">
                    <label for="ends_on">Tanggal Berakhir *</label>
                    <input class="adm-input" id="ends_on" name="ends_on" type="date"
                        value="{{ old('ends_on', today()->toDateString()) }}" max="{{ today()->toDateString() }}"
                        @if($season->starts_on) min="{{ $season->starts_on->toDateString() }}" @endif
                    required
                    >
                </div>

                <div class="adm-field">
                    <label for="confirmation">Ketik nama musim untuk konfirmasi *</label>
                    <input class="adm-input" id="confirmation" name="confirmation" value="{{ old('confirmation') }}"
                        placeholder="{{ $season->name }}" maxlength="255" autocomplete="off" required>
                </div>
            </div>

            <div class="pb-season-buttons">
                <button class="adm-btn adm-btn--danger" type="submit">Akhiri Musim</button>
            </div>
        </form>
        @else
        <div class="pb-season-note">
            {{ $season->closed_at ? 'Musim berakhir. Arsip ranking dan hasil bersifat baca saja; tidak ada fitur membuka
            atau menghapus musim.' : 'Status tidak konsisten. Periksa data sebelum melanjutkan.' }}
        </div>
        @endif
    </section>
    @elseif($tab === 'ranking')
    <section class="adm-card pb-season-card">
        <div class="pb-season-table-toolbar">
            <div>
                <h3 style="margin-bottom:6px">{{ $season->isActive() ? 'Ranking Sementara' : 'Ranking Akhir' }}</h3>
                <p class="pb-season-table-meta">
                    {{ $season->isActive() ? 'Poin mengikuti hasil valid musim berjalan.' : 'Data diambil dari snapshot
                    musim, bukan ranking live.' }}
                </p>
            </div>

            <div class="pb-season-gender-switch">
                <?php foreach ($genderOptions as $g => $label): ?>
                <a class="adm-btn {{ $gender === $g ? 'adm-btn--primary' : 'adm-btn--secondary' }}"
                    href="{{ route('admin.seasons.show', ['season' => $season, 'tab' => 'ranking', 'gender' => $g]) }}">
                    {{ $label }}
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <span class="pb-season-scroll-hint">Geser tabel ke samping.</span>

        <div class="pb-season-table-wrap" tabindex="0" aria-label="Ranking musim">
            @php
            $scoreWidth = 1;
            $pointWidth = 1;
            foreach ($ranking as $rankedPlayer) {
            $scoreWidth = max($scoreWidth, strlen(number_format($rankedPlayer->initial_score, 0, ',', '.')));
            $pointWidth = max($pointWidth, strlen(number_format($rankedPlayer->total_score, 0, ',', '.')));
            }
            @endphp
            <table class="pb-season-table pb-season-table--ranking"
                style="--pb-score-width: {{ $scoreWidth }}ch; --pb-point-width: {{ $pointWidth }}ch;">
                <thead>
                    <tr>
                        <th class="pb-col-rank">Rank</th>
                        <th class="pb-col-player">Pemain</th>
                        <th class="pb-col-main">Main</th>
                        <th class="pb-col-m">M</th>
                        <th class="pb-col-s">S</th>
                        <th class="pb-col-k">K</th>
                        <th class="pb-col-score">Skor Awal</th>
                        <th class="pb-col-point">Poin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ranking as $p)
                    <tr>
                        <td class="pb-cell-rank">{{ $p->rank_position }}</td>
                        <td class="pb-cell-player">
                            <strong>{{ $season->isActive() ? $p->name : $p->player_name }}</strong>
                        </td>
                        <td class="pb-cell-main">{{ $p->played_count }}</td>
                        <td class="pb-cell-m">{{ $p->wins }}</td>
                        <td class="pb-cell-s">{{ $p->draws }}</td>
                        <td class="pb-cell-k">{{ $p->losses }}</td>
                        <td class="pb-cell-score"><span class="pb-ranking-number">{{ number_format($p->initial_score, 0,
                                ',', '.') }}</span></td>
                        <td class="pb-cell-point"><strong class="pb-ranking-number">{{ number_format($p->total_score, 0,
                                ',', '.') }}</strong></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="pb-empty">Belum ada ranking untuk sektor ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    @elseif($tab === 'pertandingan')
    <section class="pb-season-summary">
        <?php foreach ($counts as $label => $value): ?>
        <div class="pb-season-metric">
            <small>{{ $label }}</small>
            <strong>{{ $value }}</strong>
        </div>
        <?php endforeach; ?>
    </section>

    <section class="adm-card pb-season-card">
        <h3>Riwayat Pertandingan Musim</h3>
        <p>Hanya hasil valid berdasarkan identitas musim. Jadwal kosong dan BYE tidak termasuk.</p>

        <span class="pb-season-scroll-hint">Geser tabel ke samping.</span>

        <div class="pb-season-table-wrap" tabindex="0" aria-label="Pertandingan musim">
            <table class="pb-season-table">
                <thead>
                    <tr>
                        <th class="pb-col-no">No.</th>
                        <th class="pb-col-date">Tanggal</th>
                        <th class="pb-col-type">Jenis</th>
                        <th class="pb-col-team">Tim A</th>
                        <th class="pb-col-team">Tim B</th>
                        <th class="pb-col-score-match">Skor</th>
                        <th class="pb-col-action">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matches as $m)
                    <tr>
                        <td class="pb-cell-no">{{ $matches->firstItem() + $loop->index }}</td>
                        <td class="pb-cell-date">{{ $m['date']?->format('d/m/Y') }}</td>
                        <td class="pb-cell-type">
                            <strong>{{ $m['type'] }}</strong>
                            @if($m['name'])
                            <br>
                            <small>{{ $m['name'] }}</small>
                            @endif
                        </td>
                        <td>{{ $m['a'] }}</td>
                        <td>{{ $m['b'] }}</td>
                        <td class="pb-cell-score-match">{{ $m['score'] }}</td>
                        <td class="pb-cell-action">
                            <a class="adm-btn adm-btn--secondary" href="{{ $m['url'] }}">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="pb-empty">Belum ada pertandingan valid.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $matches->links() }}
    </section>
    @else
    <section class="adm-card pb-season-card">
        <h3>Prestasi Musim</h3>

        @if($season->isActive())
        <p>
            Prestasi diterbitkan setelah musim diakhiri. Putra dan Putri dihitung terpisah; hanya pemain dengan minimal
            satu pertandingan valid yang berhak menerima prestasi.
        </p>
        @else
        <?php foreach ($genderOptions as $g => $label): ?>
        <h3>{{ $label }}</h3>

        @php
        $genderAwards = $awards->filter(fn ($a) => $names->get($a->player_id)?->gender === $g);
        @endphp

        @forelse($genderAwards as $award)
        <div class="pb-season-award">
            <span class="pb-season-award__number">{{ $award->placement }}</span>
            <div>
                <strong>{{ $names->get($award->player_id)?->player_name ?? 'Pemain' }}</strong>
                <small>{{ $award->title }} · {{ $award->description }}</small>
            </div>
        </div>
        @empty
        <p>Belum ada prestasi tercatat.</p>
        @endforelse
        <?php endforeach; ?>
        @endif
    </section>
    @endif
</div>
@endsection