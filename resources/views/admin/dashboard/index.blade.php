@extends('layouts.admin')
@section('title', 'Dashboard Admin - PB Alfa')
@section('page_title', 'Dashboard')

@push('styles')
<style>
    .pb-dash {
        display: grid;
        gap: 14px;
        min-width: 0;
        color: #263b59;
    }

    .pb-dash *,
    .pb-dash *::before,
    .pb-dash *::after {
        box-sizing: border-box;
    }

    .pb-dash>*,
    .pb-dash-grid>* {
        min-width: 0;
    }

    .pb-dash a {
        text-decoration: none;
    }

    .pb-dash a:focus-visible {
        outline: 3px solid #4b9bd4;
        outline-offset: 3px;
    }

    .pb-dash-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-height: 96px;
        padding: 12px 22px;
        border-radius: 15px;
        background: linear-gradient(115deg, #17263d, #253b58 58%, #37466b);
        color: white;
    }

    .pb-dash-hero::after {
        content: '';
        position: absolute;
        inset: auto 0 0;
        height: 3px;
        background: linear-gradient(90deg, #4b9bd4, #a5b4fc 68%, #6073a1);
    }

    .pb-dash-hero h2 {
        color: white;
        font-size: clamp(22px, 3vw, 32px);
        line-height: 1.12;
        font-weight: 900;
        letter-spacing: -.04em;
        margin: 4px 0;
    }

    .pb-dash-hero h2 span {
        color: #b8caff;
    }

    .pb-dash-hero small {
        display: block;
        color: #b9d9fc;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .09em;
    }

    .pb-dash-hero p {
        margin: 0;
        color: #d5e0ef;
        font-size: 11px;
        line-height: 1.45;
    }

    .pb-dash-date {
        flex: none;
        font-size: 11px;
        font-weight: 700;
        color: #e1eaff;
        padding: 8px 12px;
        background: #ffffff0d;
        border: 1px solid #ffffff30;
        border-radius: 9px;
    }

    .pb-dash-card {
        padding: 18px;
        border-radius: 14px;
        border: 1px solid #e0e7ef;
        background: #fff;
        box-shadow: 0 3px 14px #17263d05;
    }

    .pb-dash-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .pb-dash-head h3 {
        font-size: 16px;
        line-height: 1.35;
        margin: 3px 0;
        color: #263b59;
    }

    .pb-dash-head p,
    .pb-dash-muted {
        margin: 0;
        font-size: 12px;
        color: #63778b;
        line-height: 1.55;
    }

    .pb-dash-kicker {
        display: block;
        color: #637b98;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .07em;
    }

    .pb-dash-link {
        font-size: 12px;
        font-weight: 800;
        color: #405a93;
        line-height: 1.5;
    }

    .pb-dash-link:hover {
        text-decoration: underline;
    }

    .pb-dash-season {
        display: grid;
        gap: 12px;
    }

    .pb-dash-season .pb-dash-head {
        margin: 0;
    }

    .pb-dash-season h3 {
        font-size: 22px;
        overflow-wrap: anywhere;
    }

    .pb-dash-status {
        font-size: 11px;
        font-weight: 800;
        color: #26764b;
        background: #e9f6ee;
        border-radius: 7px;
        padding: 6px 10px;
        white-space: nowrap;
    }

    .pb-dash-status--inactive {
        color: #8a601f;
        background: #fff2d9;
    }

    .pb-dash-season-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }

    .pb-dash-season-grid>div,
    .pb-dash-money {
        padding: 11px 12px;
        border-radius: 9px;
        background: #f3f6fa;
        min-width: 0;
    }

    .pb-dash-season-grid small,
    .pb-dash-money small {
        display: block;
        color: #63778b;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .pb-dash-season-grid strong {
        display: block;
        font-size: 15px;
        overflow-wrap: anywhere;
    }

    .pb-dash-season-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        border-top: 1px solid #e7edf3;
        padding-top: 12px;
    }

    .pb-dash-points {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .pb-dash-points span {
        font-size: 11px;
        font-weight: 800;
        padding: 6px 9px;
        border-radius: 7px;
        background: #edf1fa;
        color: #405a93;
    }

    .pb-dash-points span:first-child {
        background: #eaf6ee;
        color: #28774d;
    }

    .pb-dash-points span:last-child {
        background: #fbebed;
        color: #a3434c;
    }

    .pb-dash-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
    }

    .pb-dash-stat {
        display: flex;
        flex-direction: column;
        gap: 7px;
        padding: 14px;
        border-radius: 13px;
        border: 1px solid #e0e7ef;
        background: #fff;
        min-width: 0;
        color: #263b59;
    }

    .pb-dash-stat:hover,
    .pb-dash-action:hover,
    .pb-dash-attention a:hover {
        border-color: #9db1cf;
        background: #f7f9fd;
    }

    .pb-dash-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 5px;
    }

    .pb-dash-icon {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        flex: none;
        border-radius: 9px;
        background: #eaf0fa;
        color: #405a93;
    }

    .pb-dash-icon .adm-icon {
        width: 19px;
        height: 19px;
    }

    .pb-dash-icon--players {
        background: #e8f2fb;
        color: #24679b;
    }

    .pb-dash-icon--matches {
        background: #eaf5ee;
        color: #39825d;
    }

    .pb-dash-icon--tournaments {
        background: #fcf1de;
        color: #a16c25;
    }

    .pb-dash-arrow {
        color: #8194af;
        font-size: 16px;
    }

    .pb-dash-stat-label {
        font-size: 12px;
        font-weight: 700;
        color: #536783;
    }

    .pb-dash-stat-value {
        font-size: clamp(19px, 2.1vw, 30px);
        font-weight: 850;
        line-height: 1.18;
        letter-spacing: -.035em;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere;
    }

    .pb-dash-stat-description {
        color: #63778b;
        font-size: 11px;
        line-height: 1.5;
    }

    .pb-dash-stat--cash {
        background: linear-gradient(120deg, #263b59, #405a83);
        border-color: #405a83;
        color: white;
    }

    .pb-dash-stat--cash:hover {
        background: #30496d;
        color: white;
    }

    .pb-dash-stat--cash .pb-dash-stat-label,
    .pb-dash-stat--cash .pb-dash-stat-description,
    .pb-dash-stat--cash .pb-dash-arrow {
        color: #dbe6f6;
    }

    .pb-dash-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr);
        gap: 14px;
        align-items: start;
    }

    .pb-dash-attention {
        display: grid;
        gap: 7px;
    }

    .pb-dash-attention a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 12px;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
        background: #f8fafc;
        color: #40556c;
        font-size: 12px;
        font-weight: 650;
    }

    .pb-dash-attention a>span:first-child {
        flex: 1;
        min-width: 0;
    }

    .pb-dash-attention strong {
        color: #98651d;
        text-align: right;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums;
    }

    .pb-dash-empty {
        padding: 15px;
        border: 1px dashed #d9e3ed;
        border-radius: 10px;
        background: #f8fafc;
        color: #63778b;
        font-size: 12px;
        text-align: center;
        line-height: 1.55;
    }

    .pb-dash-empty--ok {
        background: #eff8f2;
        color: #28774d;
        border-color: #d2e8da;
    }

    .pb-dash-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        padding: 4px;
        background: #edf1f7;
        border-radius: 9px;
    }

    .pb-dash-filters a {
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        min-height: 34px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 800;
        border-radius: 6px;
        color: #536783;
    }

    .pb-dash-filters a[aria-current='true'] {
        background: #405a83;
        color: #fff;
    }

    .pb-dash-chart-legend {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 10px;
        color: #63778b;
        font-size: 11px;
        font-weight: 700;
    }

    .pb-dash-chart-legend span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .pb-dash-chart-legend i {
        width: 9px;
        height: 9px;
        background: #5682ae;
        border-radius: 2px;
    }

    .pb-dash-chart-legend span:last-child i {
        background: #d4a14f;
    }

    .pb-dash-chart-wrap {
        max-width: 100%;
        overflow-x: auto;
        overscroll-behavior-inline: contain;
        padding-bottom: 5px;
    }

    .pb-dash-chart {
        display: grid;
        grid-template-columns: repeat(var(--count), minmax(68px, 1fr));
        gap: 8px;
        min-width: calc(var(--count) * 76px);
        padding: 0 4px;
    }

    .pb-dash-chart-day {
        min-width: 0;
        text-align: center;
    }

    .pb-dash-chart-plot {
        height: 158px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        background: repeating-linear-gradient(to top, #e8eef4 0 1px, transparent 1px 39px);
        border-bottom: 1px solid #dce5ef;
        padding-bottom: 1px;
    }

    .pb-dash-chart-total {
        font-size: 12px;
        font-weight: 800;
        color: #263b59;
        margin-bottom: 5px;
        font-variant-numeric: tabular-nums;
    }

    .pb-dash-chart-stack {
        width: clamp(16px, 70%, 40px);
        display: flex;
        flex-direction: column-reverse;
        overflow: hidden;
        border-radius: 4px 4px 0 0;
    }

    .pb-dash-chart-regular {
        background: #5682ae;
    }

    .pb-dash-chart-tournament {
        background: #d4a14f;
    }

    .pb-dash-chart-label {
        display: block;
        white-space: nowrap;
        margin: 8px 0 4px;
        font-size: 10px;
        font-weight: 700;
        color: #536783;
    }

    .pb-dash-chart-detail {
        display: flex;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
        font-size: 10px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .pb-dash-chart-detail .regular {
        color: #376b9b;
    }

    .pb-dash-chart-detail .tournament {
        color: #8f621d;
    }

    .pb-dash-finance {
        display: grid;
        gap: 10px;
    }

    .pb-dash-finance-pair {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    .pb-dash-money strong {
        font-size: clamp(14px, 1.5vw, 21px);
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere;
        display: block;
    }

    .pb-dash-money--income {
        background: #eaf6ee;
        color: #28774d;
    }

    .pb-dash-money--expense {
        background: #fff4e6;
        color: #9b661f;
    }

    .pb-dash-money--balance strong {
        font-size: clamp(21px, 2.2vw, 28px);
        color: #263b59;
    }

    .pb-dash-money--balance.is-negative strong {
        color: #a3434c;
    }

    .pb-dash-finance-foot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        color: #63778b;
        padding-top: 3px;
    }

    .pb-dash-tournaments {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .pb-dash-tournament {
        display: grid;
        gap: 10px;
        background: #f6f8fb;
        border: 1px solid #e0e7ef;
        border-radius: 10px;
        padding: 13px;
        min-width: 0;
        color: #263b59;
    }

    .pb-dash-tournament:hover {
        border-color: #a5b6cd;
    }

    .pb-dash-tournament-head {
        display: flex;
        gap: 10px;
        justify-content: space-between;
        align-items: flex-start;
    }

    .pb-dash-tournament-head strong {
        font-size: 13px;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .pb-dash-format {
        padding: 4px 7px;
        border-radius: 5px;
        background: #e7eef8;
        color: #405a83;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pb-dash-progress {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        align-items: center;
        font-size: 11px;
        color: #63778b;
    }

    .pb-dash-progress strong {
        color: #405a83;
        white-space: nowrap;
    }

    .pb-dash-progress-bar {
        height: 7px;
        border-radius: 20px;
        background: #dce5f0;
        overflow: hidden;
    }

    .pb-dash-progress-bar span {
        display: block;
        height: 100%;
        background: #405a83;
        border-radius: 20px;
    }

    .pb-dash-actions {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }

    .pb-dash-action {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        padding: 10px;
        border: 1px solid #e0e7ef;
        background: #f6f8fb;
        border-radius: 9px;
        color: #263b59;
        font-size: 12px;
        font-weight: 750;
        line-height: 1.4;
    }

    .pb-dash-action>span:nth-child(2) {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .pb-dash-action[aria-disabled='true'] {
        color: #8291a4;
        background: #f3f5f8;
        cursor: not-allowed;
    }

    .pb-dash-action[aria-disabled='true'] .pb-dash-icon {
        color: #8291a4;
    }

    @media(max-width:1100px) {
        .pb-dash-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pb-dash-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width:650px) {
        .pb-dash {
            gap: 10px;
        }

        .pb-dash-hero {
            padding: 12px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .pb-dash-date {
            padding: 5px 8px;
            font-size: 10px;
        }

        .pb-dash-card {
            padding: 12px;
        }

        .pb-dash-stats {
            gap: 8px;
        }

        .pb-dash-stat {
            padding: 11px;
        }

        .pb-dash-season-grid>div {
            padding: 9px;
        }

        .pb-dash-season-grid strong {
            font-size: 12px;
        }

        .pb-dash-season-grid small {
            font-size: 10px;
        }

        .pb-dash-tournaments {
            grid-template-columns: 1fr;
        }

        .pb-dash-actions {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pb-dash-action {
            padding: 8px;
            font-size: 11px;
        }

        .pb-dash-action .pb-dash-icon {
            width: 28px;
            height: 28px;
        }

        .pb-dash-stat-value {
            font-size: clamp(17px, 4.8vw, 24px);
        }

        .pb-dash-chart {
            min-width: calc(var(--count) * 66px);
            grid-template-columns: repeat(var(--count), minmax(58px, 1fr));
        }

        .pb-dash-head {
            margin-bottom: 12px;
        }
    }
</style>
@endpush

@section('content')
@php
$num = static fn ($n) => number_format((int) $n, 0, ',', '.');
$money = static fn ($n) => ((int) $n < 0 ? '-Rp ' : 'Rp ' ) . number_format(abs((int) $n), 0, ',' , '.' );
    $signed=static fn ($n)=> ($n > 0 ? '+' : '') . $n;
    $statCards = [
    ['label'=>'Pemain Aktif','value'=>$num($playerCount),'description'=>$num($menCount).' Putra · '.$num($womenCount).'
    Putri','route'=>'admin.players.index','icon'=>'users','theme'=>'players'],
    ['label'=>'Laga Musim Ini','value'=>$activeSeason ? $num($matchCount) : '—','description'=>$activeSeason ?
    $num($regularMatchCount).' Reguler · '.$num($tournamentMatchCount).' Turnamen' : 'Belum ada musim
    aktif','route'=>'admin.matches.index','icon'=>'match','theme'=>'matches'],
    ['label'=>'Turnamen Aktif','value'=>$num($tournamentActiveCount),'description'=>$num($activeLeagueCount).' Liga ·
    '.$num($activeCupCount).' Cup','route'=>'admin.tournaments.index','icon'=>'trophy','theme'=>'tournaments'],
    ['label'=>'Saldo Kas','value'=>$money($cashBalance),'description'=>'Akumulasi seluruh
    musim','route'=>'admin.cash.index','icon'=>'wallet','theme'=>'cash'],
    ];
    $attention = [];
    if (!$activeSeason) $attention[] = ['label'=>'Tidak ada musim aktif','value'=>'Buat
    musim','url'=>route('admin.seasons.index')];
    if ($activeSeason && $activeSeason->initial_score === null) $attention[] = ['label'=>'Skor awal standar belum
    ditetapkan','value'=>'Atur skor','url'=>route('admin.seasons.show', $activeSeason)];
    if ($unpaidCount > 0) $attention[] = ['label'=>'Pembayaran kok belum lunas','value'=>$num($unpaidCount).'
    transaksi','url'=>route('admin.cash.index',['jenis'=>'pemasukan','sumber'=>'otomatis'])];
    if ($reviewCount > 0) $attention[] = ['label'=>'Catatan kok perlu ditinjau','value'=>$num($reviewCount).'
    transaksi','url'=>route('admin.cash.index',['sumber'=>'otomatis'])];
    if ($cashBalance < 0) $attention[]=['label'=>'Saldo kas
        negatif','value'=>$money($cashBalance),'url'=>route('admin.cash.index')];
        $actions = [
        ['title'=>'Tambah Pemain','icon'=>'users','route'=>'admin.players.create','enabled'=>$activeSeason &&
        $activeSeason->initial_score !== null],
        ['title'=>'Input Pertandingan','icon'=>'match','route'=>'admin.matches.create','enabled'=>(bool) $activeSeason],
        ['title'=>'Buat Turnamen','icon'=>'trophy','route'=>'admin.tournaments.create','enabled'=>true],
        ['title'=>'Tambah Transaksi','icon'=>'wallet','route'=>'admin.cash.create','enabled'=>true],
        ['title'=>'Manajemen Musim','icon'=>'dashboard','route'=>'admin.seasons.index','enabled'=>true],
        ['title'=>'Pengaturan Website','icon'=>'settings','route'=>'admin.settings.edit','enabled'=>true],
        ];
        $filters = ['7'=>'7 Hari Main','30'=>'30 Hari Main','season'=>'Musim Ini'];
        $chartMax = max(1, (int) $activity->max(fn ($day) => $day['regular'] + $day['tournament']));
        $chartTotal = (int) $activity->sum(fn ($day) => $day['regular'] + $day['tournament']);
        @endphp

        <div class="adm-page pb-dash">
            <header class="pb-dash-hero">
                <div>
                    <small>PB ALFA / ADMINISTRATION</small>
                    <h2>CLUB <span>OVERVIEW.</span></h2>
                    <p>Pusat pemantauan aktivitas dan pengelolaan klub.</p>
                </div>
                <time class="pb-dash-date" datetime="{{ today()->toDateString() }}">{{
                    today()->locale('id')->translatedFormat('d F Y') }}</time>
            </header>

            <section class="adm-card pb-dash-card pb-dash-season" aria-label="Musim kompetisi">
                <div class="pb-dash-head">
                    <div><span class="pb-dash-kicker">CURRENT COMPETITION SEASON</span>
                        <h3>{{ $activeSeason?->name ?? 'Belum Ada Musim Aktif' }}</h3>
                    </div>
                    <span class="pb-dash-status {{ $activeSeason ? '' : 'pb-dash-status--inactive' }}">{{ $activeSeason
                        ? 'Aktif' : 'Tidak aktif' }}</span>
                </div>
                @if($activeSeason)
                <div class="pb-dash-season-grid">
                    <div><small>Tanggal Mulai</small><strong>{{ $activeSeason->starts_on?->format('d/m/Y') ?? 'Riwayat
                            awal' }}</strong></div>
                    <div><small>Durasi</small><strong>{{ $seasonDays === null ? '—' : $num($seasonDays).' hari'
                            }}</strong></div>
                    <div><small>Skor Awal</small><strong>{{ $activeSeason->initial_score === null ? 'Belum ditetapkan' :
                            $num($activeSeason->initial_score) }}</strong></div>
                </div>
                <div class="pb-dash-season-foot">
                    <div class="pb-dash-points" aria-label="Aturan poin ranking"><span>{{ $signed($rankingPoints['win'])
                            }} Menang</span><span>{{ $signed($rankingPoints['draw']) }} Seri</span><span>{{
                            $signed($rankingPoints['loss']) }} Kalah</span></div>
                    <a class="pb-dash-link" href="{{ route('admin.seasons.show',$activeSeason) }}">Detail Musim ↗</a>
                </div>
                @else
                <p class="pb-dash-muted">Buat musim baru untuk melanjutkan pencatatan hasil pertandingan dan ranking.
                    Keuangan dan pengaturan klub tetap dapat dikelola.</p>
                <div><a class="pb-dash-link" href="{{ route('admin.seasons.index') }}">Manajemen Musim ↗</a></div>
                @endif
            </section>

            <section class="pb-dash-stats" aria-label="Statistik utama">
                <?php foreach ($statCards as $card): ?>
                <a href="{{ route($card['route']) }}" class="pb-dash-stat pb-dash-stat--{{ $card['theme'] }}">
                    <div class="pb-dash-stat-top"><span
                            class="pb-dash-icon pb-dash-icon--{{ $card['theme'] }}">@include('admin.partials.nav-icon',['name'=>$card['icon']])</span><span
                            class="pb-dash-arrow" aria-hidden="true">↗</span></div>
                    <span class="pb-dash-stat-label">{{ $card['label'] }}</span>
                    <strong class="pb-dash-stat-value">{{ $card['value'] }}</strong>
                    <span class="pb-dash-stat-description">{{ $card['description'] }}</span>
                </a>
                <?php endforeach; ?>
            </section>

            <section class="adm-card pb-dash-card">
                <div class="pb-dash-head">
                    <div><span class="pb-dash-kicker">ADMIN ATTENTION</span>
                        <h3>Perlu Perhatian</h3>
                    </div>
                </div>
                @if(count($attention))
                <div class="pb-dash-attention">
                    <?php foreach ($attention as $item): ?>
                    <a href="{{ $item['url'] }}"><span>{{ $item['label'] }}</span><strong>{{ $item['value']
                            }}</strong><span aria-hidden="true">›</span></a>
                    <?php endforeach; ?>
                </div>
                @else
                <div class="pb-dash-empty pb-dash-empty--ok">Tidak ada pengingat operasional pada indikator yang
                    dipantau.</div>
                @endif
            </section>

            <div class="pb-dash-grid">
                <section class="adm-card pb-dash-card" id="aktivitas-pertandingan">
                    <div class="pb-dash-head">
                        <div><span class="pb-dash-kicker">MATCH ACTIVITY</span>
                            <h3>Aktivitas Pertandingan</h3>
                            <p>{{ $period === 'season' ? 'Laga valid per bulan pada musim aktif.' : 'Tanggal
                                pertandingan terakhir dari seluruh musim.' }}</p>
                        </div>
                        <nav class="pb-dash-filters" aria-label="Periode grafik">
                            <?php foreach ($filters as $key => $label): ?>
                            <a href="{{ route('admin.index',['period'=>(string)$key]) }}#aktivitas-pertandingan"
                                @if($period===(string)$key) aria-current="true" @endif>{{ $label }}</a>
                            <?php endforeach; ?>
                        </nav>
                    </div>
                    @if($activity->isNotEmpty())
                    <div class="pb-dash-chart-legend"><span><i></i>Reguler</span><span><i></i>Liga &amp;
                            Cup</span><strong>{{ $num($chartTotal) }} laga · {{ $activity->count() }} {{ $period ===
                            'season' ? 'bulan' : 'hari main' }}</strong></div>
                    <div class="pb-dash-chart-wrap" tabindex="0" role="region"
                        aria-label="Grafik aktivitas pertandingan, geser jika diperlukan">
                        <div class="pb-dash-chart" style="--count:{{ $activity->count() }}">
                            <?php foreach ($activity as $day): ?>
                            @php
                            $total = $day['regular'] + $day['tournament'];
                            $height = max(3, 124 * $total / $chartMax);
                            @endphp
                            <div class="pb-dash-chart-day"
                                aria-label="{{ $day['label'] }}: {{ $day['regular'] }} reguler, {{ $day['tournament'] }} turnamen, total {{ $total }} laga">
                                <div class="pb-dash-chart-plot">
                                    <span class="pb-dash-chart-total">{{ $num($total) }}</span>
                                    <div class="pb-dash-chart-stack" style="height:{{ round($height,2) }}px"
                                        aria-hidden="true">
                                        @if($day['regular'] > 0)<div class="pb-dash-chart-regular"
                                            style="flex:{{ $day['regular'] }}"></div>@endif
                                        @if($day['tournament'] > 0)<div class="pb-dash-chart-tournament"
                                            style="flex:{{ $day['tournament'] }}"></div>@endif
                                    </div>
                                </div>
                                <span class="pb-dash-chart-label">{{ $day['label'] }}</span>
                                <div class="pb-dash-chart-detail" aria-hidden="true">@if($day['regular'] > 0)<span
                                        class="regular">R {{ $num($day['regular']) }}</span>@endif
                                    @if($day['tournament'] > 0)<span class="tournament">T {{ $num($day['tournament'])
                                        }}</span>@endif</div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    @else
                    <div class="pb-dash-empty">{{ $period === 'season' && !$activeSeason ? 'Belum ada musim aktif.' :
                        'Belum ada pertandingan pada periode ini.' }}</div>
                    @endif
                </section>

                <section class="adm-card pb-dash-card">
                    <div class="pb-dash-head">
                        <div><span class="pb-dash-kicker">FINANCIAL OVERVIEW</span>
                            <h3>Ringkasan Keuangan</h3>
                            <p>Seluruh transaksi kas aktif.</p>
                        </div><a class="pb-dash-link" href="{{ route('admin.cash.index') }}">Detail ↗</a>
                    </div>
                    <div class="pb-dash-finance">
                        <div class="pb-dash-finance-pair">
                            <div class="pb-dash-money pb-dash-money--income"><small>Total Pemasukan</small><strong>{{
                                    $money($income) }}</strong></div>
                            <div class="pb-dash-money pb-dash-money--expense"><small>Total Pengeluaran</small><strong>{{
                                    $money($expense) }}</strong></div>
                        </div>
                        <div class="pb-dash-money pb-dash-money--balance {{ $cashBalance < 0 ? 'is-negative' : '' }}">
                            <small>Saldo Kas Saat Ini</small><strong>{{ $money($cashBalance) }}</strong></div>
                        <div class="pb-dash-finance-foot"><span>Pembayaran kok belum lunas</span><strong>{{
                                $num($unpaidCount) }} transaksi</strong></div>
                    </div>
                </section>
            </div>

            <section class="adm-card pb-dash-card">
                <div class="pb-dash-head">
                    <div><span class="pb-dash-kicker">TOURNAMENT OVERVIEW</span>
                        <h3>Turnamen Berlangsung</h3>
                        <p>Progres keseluruhan turnamen aktif, termasuk lintas musim.</p>
                    </div><a class="pb-dash-link" href="{{ route('admin.tournaments.index') }}">Lihat Turnamen ↗</a>
                </div>
                @if($tournamentProgress->isNotEmpty())
                <div class="pb-dash-tournaments">
                    <?php foreach ($tournamentProgress as $item): ?>
                    <a href="{{ route('admin.tournaments.show',$item['id']) }}" class="pb-dash-tournament">
                        <div class="pb-dash-tournament-head"><strong>{{ $item['name'] }}</strong><span
                                class="pb-dash-format">{{ $item['format'] === 'liga' ? 'LIGA' : 'CUP' }}</span></div>
                        @if($item['total'] > 0)
                        <div class="pb-dash-progress"><span>Progres pertandingan</span><strong>{{ $num($item['done']) }}
                                / {{ $num($item['total']) }}</strong></div>
                        <div class="pb-dash-progress-bar" role="progressbar" aria-label="Progres {{ $item['name'] }}"
                            aria-valuenow="{{ $item['percent'] }}" aria-valuemin="0" aria-valuemax="100"><span
                                style="width:{{ $item['percent'] }}%"></span></div>
                        <div class="pb-dash-progress"><span>{{ $num($item['remaining']) }} laga tersisa</span><strong>{{
                                $item['percent'] }}% selesai</strong></div>
                        @else
                        <p class="pb-dash-muted">Belum ada laga non-BYE pada bagan.</p>
                        @endif
                    </a>
                    <?php endforeach; ?>
                </div>
                @else
                <div class="pb-dash-empty">Tidak ada turnamen yang sedang berlangsung.</div>
                @endif
            </section>

            <section class="adm-card pb-dash-card">
                <div class="pb-dash-head">
                    <div><span class="pb-dash-kicker">QUICK ACCESS</span>
                        <h3>Akses Cepat</h3>
                        <p>Tindakan pengelolaan klub.</p>
                    </div>
                </div>
                <div class="pb-dash-actions">
                    <?php foreach ($actions as $action): ?>
                    @if($action['enabled'])
                    <a class="pb-dash-action" href="{{ route($action['route']) }}"><span
                            class="pb-dash-icon">@include('admin.partials.nav-icon',['name'=>$action['icon']])</span><span>{{
                            $action['title'] }}</span><span class="pb-dash-arrow" aria-hidden="true">›</span></a>
                    @else
                    <div class="pb-dash-action" aria-disabled="true"><span
                            class="pb-dash-icon">@include('admin.partials.nav-icon',['name'=>$action['icon']])</span><span>{{
                            $action['title'] }}<br><small>Musim belum siap</small></span></div>
                    @endif
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
        @endsection