@extends('layouts.admin')

@section('title', 'Data Pemain - Admin PB Alfa')
@section('page_title', 'Data Pemain')

@push('styles')
<style>
    /* Banner khusus landing page admin Data Pemain. */
    .adm-players--compact .pb-admin-hero {
        position: relative;
        isolation: isolate;
        box-sizing: border-box;
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 14px;
        width: 100%;
        min-width: 0;
        min-height: 96px;
        padding: 12px 22px;
        border-radius: 15px;
        overflow: hidden;
        background: linear-gradient(115deg, #17263d 0%, #253b58 58%, #37466b 100%);
        color: #fff;
    }

    .adm-players--compact .pb-admin-hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        inset: auto 0 0;
        height: 3px;
        background: linear-gradient(90deg, #4b9bd4, #a5b4fc 68%, #6073a1);
    }

    .adm-players--compact .pb-admin-hero__copy {
        min-width: 0;
    }

    .adm-players--compact .pb-admin-hero__eyebrow {
        display: block;
        color: #b9d9fc;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .09em;
        line-height: 1.4;
    }

    .adm-players--compact .pb-admin-hero h2 {
        margin: 4px 0;
        color: #fff;
        font-size: clamp(23px, 3vw, 32px);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.12;
        overflow-wrap: anywhere;
    }

    .adm-players--compact .pb-admin-hero h2 span {
        color: #b8caff;
    }

    .adm-players--compact .pb-admin-hero p {
        margin: 0;
        color: #d5e0ef;
        font-size: 11px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .adm-players--compact .pb-admin-hero__decoration {
        position: absolute;
        z-index: -1;
        right: 195px;
        top: 50%;
        transform: translateY(-50%);
        width: 84px;
        height: 84px;
        color: #c8d6ff;
        opacity: .13;
        pointer-events: none;
    }

    .adm-players--compact .pb-admin-hero__add {
        min-height: 40px;
        padding: 9px 14px;
        gap: 7px;
        border: 1px solid #c4d5ff;
        border-radius: 9px;
        background: #e0e9ff;
        color: #203b68;
        font-size: 12px;
        text-align: center;
        text-decoration: none;
    }

    .adm-players--compact .pb-admin-hero__add:hover {
        background: #fff;
        color: #203b68;
    }

    .adm-players--compact .pb-admin-hero__add:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 3px;
    }

    .adm-players--compact .pb-admin-hero__add svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    @media (max-width: 600px) {
        .adm-players--compact .pb-admin-hero {
            min-height: 96px;
            padding: 10px 12px;
            gap: 8px;
            border-radius: 12px;
        }

        .adm-players--compact .pb-admin-hero h2 {
            font-size: clamp(19px, 5.5vw, 25px);
            margin: 3px 0;
        }

        .adm-players--compact .pb-admin-hero__eyebrow {
            font-size: 8px;
            letter-spacing: .065em;
        }

        .adm-players--compact .pb-admin-hero p {
            font-size: 10px;
        }

        .adm-players--compact .pb-admin-hero__decoration {
            display: none;
        }

        .adm-players--compact .pb-admin-hero__add {
            min-height: 44px;
            max-width: 91px;
            padding: 6px 7px;
            gap: 4px;
            font-size: 10px;
            white-space: normal;
        }

        .adm-players--compact .pb-admin-hero__add svg {
            width: 13px;
            height: 13px;
        }
    }

    /* Khusus halaman daftar pemain admin. */
    .adm-players--compact {
        display: grid;
        gap: 14px;
        min-width: 0;
    }

    .adm-players--compact .adm-player-summary {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin: 0;
    }

    .adm-players--compact .adm-player-summary__item {
        min-width: 0;
        padding: 13px;
        gap: 5px;
    }

    .adm-players--compact .pb-player-stat-icon {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #e8f2fa;
        color: #1769aa;
    }

    .adm-players--compact .pb-player-stat-icon--active {
        background: #e9f7ed;
        color: #287d4b;
    }

    .adm-players--compact .pb-player-stat-icon--inactive {
        background: #fceced;
        color: #b13944;
    }

    .adm-players--compact .pb-player-stat-icon svg {
        width: 19px;
        height: 19px;
    }

    .adm-players--compact .adm-player-summary__item>strong {
        font-size: 25px;
        overflow-wrap: anywhere;
    }

    .adm-players--compact .adm-player-summary__item>span {
        font-size: 11px;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .adm-players--compact .adm-player-list {
        container-type: inline-size;
        min-width: 0;
    }

    .adm-players--compact .adm-player-list__head {
        padding: 16px 16px 8px;
        gap: 8px;
    }

    .adm-players--compact .pb-player-season {
        font-size: 11px;
        font-weight: 700;
        color: #617a8e;
        overflow-wrap: anywhere;
    }

    .adm-players--compact .adm-player-filters {
        grid-template-columns: minmax(0, 1.5fr) repeat(3, minmax(0, 1fr));
        gap: 9px;
        padding: 10px 16px 14px;
        align-items: end;
    }

    .adm-players--compact .adm-player-search {
        grid-column: auto;
    }

    .adm-players--compact .pb-player-filter-actions {
        grid-column: 1 / -1;
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }

    .adm-players--compact .pb-player-filter-actions .adm-btn {
        min-height: 38px;
        padding: 7px 15px;
    }

    .adm-players--compact .adm-player-table-wrap {
        border-top: 1px solid var(--adm-border);
    }

    .adm-players--compact .adm-player-table {
        width: 100%;
        min-width: 0;
        table-layout: fixed;
    }

    .adm-players--compact .adm-player-table :is(th, td) {
        padding: 9px 8px;
        vertical-align: middle;
    }

    .adm-players--compact .adm-player-table :is(th, td):first-child {
        padding-left: 12px;
    }

    .adm-players--compact .adm-player-table :is(th, td):last-child {
        padding-right: 12px;
    }

    .adm-players--compact .adm-player-table th {
        font-size: 11px;
    }

    .adm-players--compact .pb-col-no {
        width: 47px;
    }

    .adm-players--compact .adm-player-list__number {
        width: auto;
    }

    .adm-players--compact .pb-col-rank {
        width: 76px;
    }

    .adm-players--compact .pb-col-score {
        width: 110px;
    }

    .adm-players--compact .pb-col-role {
        width: 110px;
    }

    .adm-players--compact .pb-col-action {
        width: 101px;
    }

    .adm-players--compact .adm-player-name {
        min-width: 0;
        gap: 8px;
    }

    .adm-players--compact .adm-player-name__avatar {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
    }

    .adm-players--compact .pb-avatar--female {
        background: #fbeaf3;
        color: #a84b80;
    }

    .adm-players--compact .adm-player-name>div {
        min-width: 0;
        white-space: normal;
    }

    .adm-players--compact .adm-player-name strong {
        overflow-wrap: anywhere;
    }

    .adm-players--compact .pb-player-meta {
        color: #617a8e;
        font-size: 10px;
        line-height: 1.4;
    }

    .adm-players--compact .pb-login-status {
        color: #617a8e;
        font-size: 10px;
        display: block;
        margin-top: 3px;
    }

    .adm-players--compact .adm-player-role-tag {
        white-space: normal;
        overflow-wrap: anywhere;
        min-height: 25px;
        padding: 3px 7px;
    }

    .adm-players--compact .adm-player-number {
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .adm-players--compact .adm-player-actions {
        justify-content: flex-end;
        gap: 5px;
    }

    .adm-players--compact .adm-player-action {
        width: 34px;
        height: 34px;
        padding: 0;
    }

    .adm-players--compact .adm-player-action svg {
        width: 16px;
        height: 16px;
    }

    .adm-players--compact .pb-player-mobile-label {
        display: none;
    }

    .adm-players--compact .pb-player-footer {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
    }

    .adm-players--compact .pb-player-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .adm-players--compact .pb-player-pagination .adm-btn {
        padding: 6px 9px;
        min-height: 34px;
        font-size: 11px;
    }

    .adm-players--compact .pb-player-pagination [aria-disabled="true"] {
        opacity: .55;
        cursor: default;
    }

    .adm-players--compact .pb-player-page-info {
        font-size: 11px;
        color: #617a8e;
    }

    @container (max-width: 760px) {
        .adm-players--compact .adm-player-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .adm-players--compact .adm-player-search {
            grid-column: 1 / -1;
        }
    }

    .adm-players--compact .pb-player-filter-fields {
        display: contents;
    }

    .adm-players--compact .pb-player-filter-toggle,
    .adm-players--compact .pb-mobile-rank {
        display: none;
    }

    /* Mobile: daftar berbentuk baris identitas + poin, bukan tabel mini. */
    @container (max-width: 620px) {
        .adm-players--compact .adm-player-list__head {
            flex-direction: row;
            align-items: center;
        }

        .adm-players--compact .pb-player-season {
            text-align: right;
            max-width: 42%;
        }

        .adm-players--compact .adm-player-filters {
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 8px;
        }

        .adm-players--compact .adm-player-search {
            grid-column: 1/-1;
        }

        .adm-players--compact .pb-player-filter-fields {
            grid-column: 1/-1;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .adm-players--compact .pb-player-filter-fields> :last-child {
            grid-column: 1/-1;
        }

        .adm-players--compact .pb-player-filter-toggle {
            display: none;
        }

        .adm-players--compact .pb-filters-ready .adm-player-search {
            grid-column: 1;
        }

        .adm-players--compact .pb-filters-ready .pb-player-filter-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            min-height: 46px;
            padding: 7px 10px;
            border: 1px solid #d7e3ed;
            border-radius: 10px;
            background: #edf5fb;
            color: #1769aa;
            font: inherit;
            font-size: 11px;
            font-weight: 750;
            cursor: pointer;
        }

        .adm-players--compact .pb-player-filter-toggle svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .adm-players--compact .pb-player-filter-toggle:focus-visible {
            outline: 2px solid #1769aa;
            outline-offset: 2px;
        }

        .adm-players--compact .pb-filters-ready:not(.pb-filters-open) .pb-player-filter-fields {
            display: none;
        }

        .adm-players--compact .pb-player-filter-actions .adm-btn {
            flex: 1;
            min-height: 40px;
        }

        .adm-players--compact .adm-player-table-wrap {
            padding: 8px 10px;
            border-top: 1px solid var(--adm-border);
            overflow: visible;
        }

        .adm-players--compact .adm-player-table,
        .adm-players--compact .adm-player-table tbody {
            display: block;
        }

        .adm-players--compact .adm-player-table colgroup {
            display: none;
        }

        .adm-players--compact .adm-player-table thead {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            overflow: hidden;
            clip-path: inset(50%);
            white-space: nowrap;
        }

        .adm-players--compact .adm-player-table tbody tr {
            display: grid;
            grid-template-columns: 24px minmax(0, 1fr) minmax(82px, auto);
            grid-template-areas: 'no identity score''no role actions';
            gap: 5px 7px;
            align-items: center;
            padding: 8px;
            margin: 0 0 5px;
            border: 1px solid #e2eaf1;
            border-left: 2px solid #1769aa;
            border-radius: 8px;
            background: #fff;
        }

        .adm-players--compact .adm-player-table tbody tr:nth-child(even) {
            background: #f7fafc;
        }

        .adm-players--compact .adm-player-table tbody tr:last-child {
            margin-bottom: 0;
        }

        .adm-players--compact .adm-player-table tbody :is(td, td:first-child, td:last-child) {
            min-width: 0;
            padding: 0;
            border: 0;
        }

        .adm-players--compact .pb-cell-no {
            grid-area: no;
            text-align: center;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .adm-players--compact .pb-cell-identity {
            grid-area: identity;
        }

        .adm-players--compact .pb-cell-rank {
            display: none;
        }

        .adm-players--compact .pb-cell-score {
            grid-area: score;
            text-align: right;
        }

        .adm-players--compact .pb-cell-role {
            grid-area: role;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 3px 5px;
        }

        .adm-players--compact .pb-cell-action {
            grid-area: actions;
        }

        .adm-players--compact .adm-player-name__avatar {
            width: 30px;
            height: 30px;
            flex-basis: 30px;
        }

        .adm-players--compact .adm-player-name {
            gap: 6px;
        }

        .adm-players--compact .adm-player-name strong {
            font-size: 12px;
            line-height: 1.3;
        }

        .adm-players--compact .pb-cell-score strong {
            font-size: 15px;
            line-height: 1.25;
        }

        .adm-players--compact .pb-mobile-rank {
            display: block;
            color: #226291;
            font-size: 10px;
            font-weight: 700;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .adm-players--compact .pb-player-mobile-label {
            display: none;
        }

        .adm-players--compact .pb-cell-score .pb-player-mobile-label {
            display: inline;
            font-size: 9px;
            color: #617a8e;
        }

        .adm-players--compact .pb-login-status {
            margin: 0;
            font-size: 9px;
        }

        .adm-players--compact .adm-player-role-tag {
            font-size: 10px;
            min-height: 21px;
            padding: 2px 6px;
        }

        .adm-players--compact .adm-player-actions {
            gap: 4px;
        }

        .adm-players--compact .adm-player-action {
            width: 38px;
            height: 38px;
        }

        .adm-players--compact .adm-player-table tbody tr.pb-player-empty {
            display: block;
            padding: 18px 10px;
            border-left-width: 1px;
        }

        .adm-players--compact .pb-player-empty td {
            display: block;
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .adm-players--compact {
            gap: 10px;
        }

        .adm-players--compact .adm-player-summary {
            gap: 6px;
        }

        .adm-players--compact .adm-player-summary__item {
            padding: 8px;
            gap: 3px;
        }

        .adm-players--compact .adm-player-name__avatar {
            display: none;
        }

        .adm-players--compact .adm-player-summary__item>strong {
            font-size: 20px;
        }

        .adm-players--compact .adm-player-summary__item>span {
            font-size: 10px;
        }

        .adm-players--compact .pb-player-stat-icon {
            width: 28px;
            height: 28px;
        }

        .adm-players--compact .adm-player-list__head,
        .adm-players--compact .adm-player-filters {
            padding-left: 10px;
            padding-right: 10px;
        }

        .adm-players--compact .pb-player-filter-actions .adm-btn {
            flex: 1;
        }
    }
</style>
@endpush

@section('content')
<div class="adm-page adm-players adm-players--compact">
    <header class="pb-admin-hero">
        <div class="pb-admin-hero__copy">
            <span class="pb-admin-hero__eyebrow">PB ALFA / PLAYER MANAGEMENT</span>
            <h2>DATA <span>PEMAIN.</span></h2>
            <p>Kelola pemain, ranking, dan akun.</p>
        </div>
        <svg class="pb-admin-hero__decoration" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.15"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 2 21 6v6c0 5-5 9-9 10-4-1-9-5-9-10V6l9-4Z" />
            <circle cx="12" cy="9" r="2.5" />
            <path d="M7.5 16v-1a4.5 4.5 0 0 1 9 0v1" />
        </svg>
        @if($activeSeason)
        <a href="{{ route('admin.players.create') }}" class="adm-btn pb-admin-hero__add">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            <span>Tambah Pemain</span>
        </a>
        @endif
    </header>

    <section class="adm-player-summary" aria-label="Ringkasan pemain">
        @foreach([
        ['label' => 'Total Pemain', 'count' => $totalCount, 'class' => '', 'path' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0
        0-4 4v2M16 3a4 4 0 0 1 0 8M22 21v-2a4 4 0 0 0-3-3.9'],
        ['label' => 'Pemain Aktif', 'count' => $activeCount, 'class' => '--active', 'path' => 'M16 21v-2a4 4 0 0
        0-4-4H6a4 4 0 0 0-4 4v2m14-10 2 2 4-4'],
        ['label' => 'Nonaktif', 'count' => $inactiveCount, 'class' => '--inactive', 'path' => 'M16 21v-2a4 4 0 0
        0-4-4H6a4 4 0 0 0-4 4v2m14-12 6 6m0-6-6 6'],
        ] as $stat)
        <div class="adm-card adm-player-summary__item">
            <i class="pb-player-stat-icon pb-player-stat-icon{{ $stat['class'] }}" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="9" cy="7" r="4" />
                    <path d="{{ $stat['path'] }}" />
                </svg>
            </i>
            <strong>{{ number_format($stat['count'], 0, ',', '.') }}</strong>
            <span>{{ $stat['label'] }}</span>
        </div>
        @endforeach
    </section>

    <section class="adm-card adm-player-panel adm-player-list">
        <div class="adm-player-list__head">
            <div>
                <h3>Daftar Pemain</h3>
                <p><strong>{{ $players->total() }}</strong> dari {{ $totalCount }} pemain</p>
            </div>
            <span class="pb-player-season">{{ ($activeSeason?->name ?? 'Tidak ada musim aktif') }}</span>
        </div>

        <form method="GET" action="{{ route('admin.players.index') }}" class="adm-player-filters"
            id="pb-admin-player-filter">
            <div class="adm-player-search">
                <label for="player-search">Cari Pemain</label>
                <div class="adm-player-search__control">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>
                    <input id="player-search" type="search" name="q" value="{{ $search }}" maxlength="100"
                        placeholder="Cari nama atau email..." autocomplete="off">
                </div>
            </div>
            <button type="button" class="pb-player-filter-toggle" id="pb-player-filter-toggle"
                aria-controls="pb-player-filter-fields" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    aria-hidden="true">
                    <path d="M4 7h16M7 12h10M10 17h4" />
                </svg>
                Filter{{ ($gender !== '' || $role !== '' || $status !== '') ? ' (' . ((int) ($gender !== '') + (int)
                ($role !== '') + (int) ($status !== '')) . ')' : '' }}
            </button>
            <div class="pb-player-filter-fields" id="pb-player-filter-fields">
                <div class="adm-player-filter">
                    <label for="player-filter-gender">Jenis Kelamin</label>
                    <div class="adm-select-shell">
                        <select id="player-filter-gender" name="gender" class="adm-select adm-premium-select"
                            data-admin-premium-select>
                            <option value="" @selected($gender==='' )>Semua</option>
                            <option value="L" @selected($gender==='L' )>Putra</option>
                            <option value="P" @selected($gender==='P' )>Putri</option>
                        </select>
                    </div>
                </div>
                <div class="adm-player-filter">
                    <label for="player-filter-role">Role</label>
                    <div class="adm-select-shell">
                        <select id="player-filter-role" name="role" class="adm-select adm-premium-select"
                            data-admin-premium-select>
                            @foreach(['' => 'Semua Role', 'admin' => 'Admin', 'pengelola' => 'Pengelola', 'pemain' =>
                            'Pemain', 'tanpa-akun' => 'Tanpa Akun'] as $value => $label)
                            <option value="{{ $value }}" @selected($role===$value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="adm-player-filter">
                    <label for="player-filter-status">Status Pemain</label>
                    <div class="adm-select-shell">
                        <select id="player-filter-status" name="status" class="adm-select adm-premium-select"
                            data-admin-premium-select>
                            <option value="" @selected($status==='' )>Semua Status</option>
                            <option value="aktif" @selected($status==='aktif' )>Aktif</option>
                            <option value="nonaktif" @selected($status==='nonaktif' )>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="pb-player-filter-actions">
                <button type="submit" class="adm-btn adm-btn--primary">Cari</button>
                <a href="{{ route('admin.players.index') }}" class="adm-btn adm-btn--secondary">Reset</a>
            </div>
        </form>

        <div class="adm-table-wrap adm-player-table-wrap">
            <table class="adm-table adm-player-table" role="table" aria-label="Daftar pemain">
                <colgroup>
                    <col class="pb-col-no">
                    <col>
                    <col class="pb-col-rank">
                    <col class="pb-col-score">
                    <col class="pb-col-role">
                    <col class="pb-col-action">
                </colgroup>
                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">No.</th>
                        <th scope="col" role="columnheader">Pemain</th>
                        <th scope="col" role="columnheader">Ranking</th>
                        <th scope="col" role="columnheader">Poin</th>
                        <th scope="col" role="columnheader">Role / Login</th>
                        <th scope="col" role="columnheader">Aksi</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    @forelse($players as $player)
                    @php
                    $isActive = !$player->trashed();
                    $playerRole = $player->user?->role ?? 'tanpa-akun';
                    $roleLabel = match ($playerRole) {
                    'admin' => 'Admin', 'pengelola' => 'Pengelola',
                    'pemain' => 'Pemain', default => 'Tanpa Akun',
                    };
                    $genderLabel = match ($player->gender) { 'L' => 'Putra', 'P' => 'Putri', default => '—' };
                    @endphp
                    <tr role="row">
                        <td role="cell" class="adm-player-list__number pb-cell-no">{{ $players->firstItem() +
                            $loop->index }}</td>
                        <td role="cell" class="pb-cell-identity">
                            <div class="adm-player-name">
                                <span aria-hidden="true"
                                    class="adm-player-name__avatar {{ $player->gender === 'P' ? 'pb-avatar--female' : '' }}">{{
                                    mb_strtoupper(mb_substr($player->name, 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $player->name }}</strong>
                                    <span class="pb-player-meta">{{ $genderLabel }} · <span
                                            class="{{ $isActive ? '' : 'adm-player-list__inactive' }}">{{ $isActive ?
                                            'Aktif' : 'Nonaktif' }}</span></span>
                                </div>
                            </div>
                        </td>
                        <td role="cell" class="pb-cell-rank">
                            <span class="pb-player-mobile-label" aria-hidden="true">Ranking</span>
                            @if($isActive && $player->rank_position !== null)
                            <span class="adm-player-rank" title="Ranking {{ $genderLabel }}">#{{ $player->rank_position
                                }}</span>
                            @else
                            <span class="adm-player-list__muted">—</span>
                            @endif
                        </td>
                        <td role="cell" class="adm-player-number pb-cell-score">
                            <span class="pb-player-mobile-label" aria-hidden="true">Poin</span>
                            @if($isActive && $player->total_score !== null)
                            <strong>{{ number_format($player->total_score, 0, ',', '.') }}</strong>
                            @else
                            <span class="adm-player-list__muted">—</span>
                            @endif
                            <span class="pb-mobile-rank">{{ $isActive && $player->rank_position !== null ? '#' .
                                $player->rank_position . ' ' . $genderLabel : 'Tanpa ranking' }}</span>
                        </td>
                        <td role="cell" class="pb-cell-role">
                            <span class="pb-player-mobile-label" aria-hidden="true">Role / Login</span>
                            <span class="adm-player-role-tag adm-player-role-tag--{{ $playerRole }}">{{ $roleLabel
                                }}</span>
                            @if($player->user)
                            <small class="pb-login-status">{{ $player->user->is_active ? 'Akun aktif' : 'Akun nonaktif'
                                }}</small>
                            @endif
                        </td>
                        <td role="cell" class="pb-cell-action">
                            <div class="adm-player-actions">
                                <a href="{{ route('admin.players.show', $player->id) }}"
                                    class="adm-player-action adm-player-action--detail" title="Detail pemain"
                                    aria-label="Detail {{ $player->name }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </a>
                                @if($isActive)
                                <a href="{{ route('admin.players.edit', $player->id) }}"
                                    class="adm-player-action adm-player-action--edit" title="Edit pemain"
                                    aria-label="Edit {{ $player->name }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z" />
                                    </svg>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr class="pb-player-empty" role="row">
                        <td colspan="6" class="adm-empty" role="cell">Tidak ada pemain yang sesuai dengan pencarian atau
                            filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="adm-player-panel__footer pb-player-footer">
            <p>Menampilkan {{ $players->firstItem() ?? 0 }}–{{ $players->lastItem() ?? 0 }} dari {{ $players->total() }}
                pemain.</p>
            @if($players->hasPages())
            <nav class="pb-player-pagination" aria-label="Halaman daftar pemain">
                @if($players->onFirstPage())
                <span class="adm-btn adm-btn--secondary" aria-disabled="true">← Sebelumnya</span>
                @else
                <a class="adm-btn adm-btn--secondary" href="{{ $players->previousPageUrl() }}">← Sebelumnya</a>
                @endif
                <span class="pb-player-page-info">{{ $players->currentPage() }} / {{ $players->lastPage() }}</span>
                @if($players->hasMorePages())
                <a class="adm-btn adm-btn--secondary" href="{{ $players->nextPageUrl() }}">Berikutnya →</a>
                @else
                <span class="adm-btn adm-btn--secondary" aria-disabled="true">Berikutnya →</span>
                @endif
            </nav>
            @endif
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('pb-admin-player-filter');
        if (!form) return;
        const toggle = document.getElementById('pb-player-filter-toggle');
        if (toggle) {
            form.classList.add('pb-filters-ready');
            toggle.addEventListener('click', function () {
                const expanded = form.classList.toggle('pb-filters-open');
                toggle.setAttribute('aria-expanded', String(expanded));
            });
        }
        form.querySelectorAll('select').forEach(function (select) {
            select.addEventListener('change', function () { form.requestSubmit(); });
        });
    });
</script>
@endpush