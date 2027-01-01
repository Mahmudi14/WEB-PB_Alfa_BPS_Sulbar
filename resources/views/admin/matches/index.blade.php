@extends('layouts.admin')

@section('title', 'Pertandingan - Admin PB Alfa')
@section('page_title', 'Pertandingan')

@push('styles')
<style>
    .pb-match-list .adm-match-panel {
        padding: 0;
        min-width: 0;
    }

    .pb-match-list .adm-match-panel__header {
        padding: 16px 18px 0;
    }

    .pb-match-list .adm-match-panel__header h3 {
        font-size: 18px;
    }

    .pb-match-list .adm-match-filters {
        padding: 12px 18px 16px;
        gap: 8px;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto auto;
    }

    .pb-match-list .adm-match-filters .adm-field {
        min-width: 0;
    }

    .pb-match-list .adm-match-filters .adm-input {
        min-width: 0;
        width: 100%;
    }

    .pb-match-list .adm-match-table-wrap {
        min-width: 0;
        overflow-x: auto;
    }

    .pb-match-list .adm-match-table {
        min-width: 790px;
    }

    .pb-match-list .adm-match-table th,
    .pb-match-list .adm-match-table td {
        padding: 9px 7px;
        vertical-align: middle;
    }

    .pb-match-list .adm-match-table th:first-child,
    .pb-match-list .adm-match-table td:first-child {
        padding-left: 12px;
    }

    .pb-match-list .adm-match-table th:last-child,
    .pb-match-list .adm-match-table td:last-child {
        padding-right: 12px;
    }

    .pb-match-list .adm-match-team-text {
        min-width: 0;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .pb-match-list .adm-match-subline {
        margin-top: 3px;
        overflow-wrap: anywhere;
    }

    .pb-match-list .adm-match-source {
        padding: 4px 7px;
    }

    .pb-match-list .adm-match-table th:nth-child(6),
    .pb-match-list .adm-match-table td:nth-child(6),
    .pb-match-list .adm-match-score-inline {
        white-space: normal;
    }

    .pb-match-list .adm-match-score-inline {
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .pb-match-list .adm-match-actions {
        gap: 4px;
    }

    .pb-match-list .adm-match-actions .adm-player-action {
        display: inline-flex;
        width: 34px;
        min-width: 34px;
        height: 34px;
        padding: 0;
    }

    .pb-match-list .adm-match-actions svg {
        width: 16px;
        height: 16px;
    }

    .pb-match-list .pb-match-lock {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }

    .pb-match-list .pb-match-lock svg {
        width: 13px;
        height: 13px;
    }

    .pb-match-list .adm-match-pagination {
        padding: 12px 18px;
    }

    /* Keep all nine columns on every screen. Only the table may scroll. */
    .pb-match-list,
    .pb-match-list .adm-match-panel {
        min-width: 0;
        max-width: 100%;
    }

    .pb-match-list .adm-match-table-wrap {
        display: block;
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior-x: contain;
        scrollbar-width: thin;
    }

    .pb-match-list .adm-match-table-wrap:focus-visible {
        outline: 2px solid #6d82b8;
        outline-offset: -2px;
    }

    .pb-match-list .adm-match-table {
        display: table;
        width: 100%;
        min-width: 860px;
    }

    .pb-match-list .adm-match-table thead {
        display: table-header-group;
    }

    .pb-match-list .adm-match-table tbody {
        display: table-row-group;
    }

    .pb-match-list .adm-match-table tr {
        display: table-row;
    }

    .pb-match-list .adm-match-table th,
    .pb-match-list .adm-match-table td {
        display: table-cell;
    }

    .pb-match-list .adm-match-table th:nth-child(4),
    .pb-match-list .adm-match-table th:nth-child(5) {
        min-width: 120px;
    }

    .pb-match-list .adm-match-table th:nth-child(6),
    .pb-match-list .adm-match-table td:nth-child(6) {
        min-width: 135px;
    }

    .pb-match-list .adm-match-actions {
        flex-wrap: nowrap;
    }

    .pb-match-list .adm-match-scroll-hint {
        display: none;
    }

    @media (max-width: 1180px) {
        .pb-match-list .adm-match-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pb-match-list .adm-match-scroll-hint {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0 18px 9px;
            font-size: 11px;
            color: #60758c;
        }

        .pb-match-list .adm-match-scroll-hint svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }
    }

    @media (max-width: 600px) {
        .pb-match-list .adm-match-panel__header {
            padding: 12px 10px 0;
        }

        .pb-match-list .adm-match-filters {
            padding: 10px;
            gap: 7px;
        }

        .pb-match-list .adm-match-filters .adm-btn {
            width: 100%;
            min-width: 0;
        }

        .pb-match-list .adm-match-scroll-hint {
            padding: 0 10px 8px;
        }

        .pb-match-list .adm-match-actions .adm-player-action {
            width: 40px;
            min-width: 40px;
            height: 40px;
        }

        .pb-match-list .adm-match-table .adm-pill {
            font-size: 10px;
            padding: 4px 6px;
        }

        .pb-match-list .adm-match-pagination {
            padding: 10px;
        }

        .pb-match-list .adm-match-pagination>div {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pb-match-list .adm-match-pagination .adm-btn {
            min-width: 0;
            white-space: normal;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')

<div class="adm-page adm-match-page pb-match-admin pb-match-list">

    {{-- HEADER --}}

    @include('admin.matches._header', [
    'heroEyebrow' => 'MATCH MANAGEMENT',
    'heroTitle' => 'DATA',
    'heroDescription' => 'Kelola hasil Reguler, Liga, dan Cup.',
    'heroActionUrl' => \App\Models\Season::activeOrNull() ? route('admin.matches.create') : null,
    'heroActionLabel' => 'Tambah Pertandingan',
    ])


    @unless(\App\Models\Season::activeOrNull())
    <div class="adm-card" role="status">Tidak ada musim aktif. Hasil pertandingan hanya dapat dilihat.</div>
    @endunless

    {{-- RIWAYAT PERTANDINGAN --}}

    <section class="adm-card adm-match-panel">

        <div class="adm-match-panel__header">

            <div>
                <h3>Riwayat Pertandingan</h3>

                <p>
                    {{ number_format($matches->total(), 0, ',', '.') }}
                    pertandingan ditemukan
                </p>
            </div>

        </div>


        {{-- FILTER --}}

        <form method="GET" action="{{ route('admin.matches.index') }}" class="adm-match-filters">

            <div class="adm-field">

                <label for="match-filter-date">
                    Tanggal Bermain
                </label>

                <input id="match-filter-date" class="adm-input" type="date" name="tanggal" value="{{ $tanggal }}">

            </div>


            <div class="adm-field">

                <label for="match-filter-source">
                    Sumber Pertandingan
                </label>

                <div class="adm-select-shell">

                    <select id="match-filter-source" name="sumber" class="adm-select adm-premium-select"
                        data-admin-premium-select>

                        <option value="semua" @selected($sumber==='semua' )>
                            Semua Sumber
                        </option>

                        <option value="reguler" @selected($sumber==='reguler' )>
                            Reguler
                        </option>

                        <option value="liga" @selected($sumber==='liga' )>
                            Liga
                        </option>

                        <option value="cup" @selected($sumber==='cup' )>
                            Cup
                        </option>

                    </select>

                </div>

            </div>


            <button class="adm-btn adm-btn--primary" type="submit">
                Terapkan
            </button>

            <a href="{{ route('admin.matches.index') }}" class="adm-btn adm-btn--secondary">
                Reset
            </a>

        </form>


        {{-- TABEL PERTANDINGAN --}}

        <p class="adm-match-scroll-hint" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M3 12h18M7 8l-4 4 4 4m10-8 4 4-4 4" />
            </svg>
            Geser tabel ke samping untuk melihat seluruh kolom.
        </p>
        <div class="adm-table-wrap adm-match-table-wrap" tabindex="0" role="region"
            aria-label="Tabel riwayat pertandingan, dapat digeser ke samping">

            <table class="adm-table adm-match-table" role="table" aria-label="Riwayat pertandingan">

                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">No</th>
                        <th scope="col" role="columnheader">Tanggal</th>
                        <th scope="col" role="columnheader">Jenis</th>
                        <th scope="col" role="columnheader">Tim A</th>
                        <th scope="col" role="columnheader">Tim B</th>
                        <th scope="col" role="columnheader">Skor</th>
                        <th scope="col" role="columnheader">Kok</th>
                        <th scope="col" role="columnheader">Status</th>
                        <th scope="col" role="columnheader">Aksi</th>
                    </tr>
                </thead>

                <tbody role="rowgroup">

                    @forelse($matches as $match)

                    @php
                    $pending = $match['result'] === null;

                    /*
                    * FORMAT SKOR HORIZONTAL
                    *
                    * Reguler / Liga:
                    * 21–18 / 19–21
                    *
                    * Best of Three:
                    * 21–18 / 19–21 / 21–16
                    *
                    * Hanya menampilkan set dengan
                    * skor Tim A dan Tim B lengkap.
                    */

                    $scoreText = collect(
                    $match['scores'] ?? []
                    )
                    ->filter(
                    fn ($set) =>
                    is_array($set)
                    && array_key_exists(0, $set)
                    && array_key_exists(1, $set)
                    && $set[0] !== null
                    && $set[1] !== null
                    )
                    ->map(
                    fn ($set) =>
                    $set[0] . '–' . $set[1]
                    )
                    ->implode(' / ');
                    @endphp

                    <tr role="row" class="pb-match-row">

                        {{-- NOMOR --}}

                        <td role="cell">
                            {{ $matches->firstItem() + $loop->index }}
                        </td>


                        {{-- TANGGAL --}}

                        <td role="cell" class="adm-match-nowrap">
                            {{ $match['date']?->format('d/m/Y') ?? '—' }}
                        </td>


                        {{-- JENIS --}}

                        <td role="cell">

                            <span class="adm-match-source adm-match-source--{{ $match['source'] }}">
                                {{ $match['source_label'] }}
                            </span>

                            @if($match['tournament_name'])

                            <small class="adm-match-subline">
                                {{ $match['tournament_name'] }}
                            </small>

                            @else

                            <small class="adm-match-subline">
                                {{ $match['type_label'] }}
                            </small>

                            @endif

                        </td>


                        {{-- TIM A --}}

                        <td role="cell">


                            <strong class="adm-match-team-text">
                                {{ implode(' / ', $match['team_a']) ?: '—' }}
                            </strong>

                        </td>


                        {{-- TIM B --}}

                        <td role="cell">


                            <strong class="adm-match-team-text">
                                {{ implode(' / ', $match['team_b']) ?: '—' }}
                            </strong>

                        </td>


                        {{-- SKOR HORIZONTAL MINIMALIS --}}

                        <td role="cell" class="adm-match-score-cell">


                            @if($scoreText !== '')

                            <span class="adm-match-score-inline">
                                {{ $scoreText }}
                            </span>

                            @else

                            <span class="adm-match-score-pending">
                                Belum ada skor
                            </span>

                            @endif

                        </td>


                        {{-- JUMLAH KOK --}}

                        <td role="cell" class="adm-match-nowrap">


                            {{ number_format(
                            $match['shuttlecock_count'] ?? 0,
                            0, ',', '.'
                            ) }}

                        </td>


                        {{-- STATUS --}}

                        <td role="cell">

                            <span class="adm-pill {{
                                        $pending
                                            ? 'adm-pill--warning'
                                            : 'adm-pill--success'
                                    }}">

                                {{ $pending ? 'Pending' : 'Selesai' }}

                            </span>

                        </td>


                        {{-- AKSI --}}

                        <td role="cell">

                            <div class="adm-match-actions">

                                <a href="{{ $match['detail_url'] }}" class="adm-player-action adm-player-action--detail"
                                    title="Detail pertandingan" aria-label="Detail pertandingan">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Zm10 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                    </svg>
                                </a>

                                @if($match['edit_url'])
                                <a href="{{ $match['edit_url'] }}" class="adm-player-action adm-player-action--edit"
                                    title="Edit skor dan kok" aria-label="Edit skor dan kok"><svg viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z" />
                                    </svg></a>
                                @else
                                <span class="adm-pill adm-pill--warning pb-match-lock" role="img"
                                    aria-label="Pertandingan terkunci" title="Pertandingan terkunci"><svg
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 11h14v10H5zM8 11V7a4 4 0 0 1 8 0v4" />
                                    </svg><span>Terkunci</span></span>
                                @endif

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr role="row">
                        <td role="cell" colspan="9" class="adm-empty">
                            Tidak ada pertandingan untuk filter ini.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}

        @if($matches->hasPages())

        <nav class="adm-match-pagination" aria-label="Halaman pertandingan">

            <span>
                Halaman {{ $matches->currentPage() }}
                dari {{ $matches->lastPage() }}
            </span>

            <div>

                @if($matches->onFirstPage())

                <span class="adm-btn adm-btn--secondary" aria-disabled="true">
                    Sebelumnya
                </span>

                @else

                <a href="{{ $matches->previousPageUrl() }}" class="adm-btn adm-btn--secondary">
                    Sebelumnya
                </a>

                @endif


                @if($matches->hasMorePages())

                <a href="{{ $matches->nextPageUrl() }}" class="adm-btn adm-btn--secondary">
                    Berikutnya
                </a>

                @else

                <span class="adm-btn adm-btn--secondary" aria-disabled="true">
                    Berikutnya
                </span>

                @endif

            </div>

        </nav>

        @endif

    </section>

</div>

@endsection