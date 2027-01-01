@extends('layouts.app')

@section('title', 'Pertandingan - PB Alfa')

@push('styles')

<link rel="stylesheet" href="{{ asset('assets/css/matches.css') }}?v=8">

<style>
    /* ==========================================
   MATCH SEASON FILTER
========================================== */

    .match-season-filter {
        display: grid;
        flex: 0 1 280px;
        gap: 7px;
        min-width: 0;
    }

    .match-season-filter__label {
        color: #284E6D;
        font-size: 12px;
        font-weight: 750;
    }

    .match-season {
        position: relative;
        z-index: 20;
        min-width: 0;
    }

    .match-season__trigger {
        display: flex;
        align-items: center;
        gap: 9px;
        width: 100%;
        min-width: 0;
        height: 47px;
        padding: 7px 11px;
        border: 1.5px solid #C9DBEA;
        border-radius: 10px;
        background: linear-gradient(120deg, #FFFFFF, #EDF5FB);
        color: #173B5A;
        cursor: pointer;
        list-style: none;
        transition: border-color .15s, box-shadow .15s;
    }

    .match-season__trigger::-webkit-details-marker {
        display: none;
    }

    .match-season__trigger::marker {
        content: "";
    }

    .match-season__trigger:hover {
        border-color: #9BBED9;
    }

    .match-season[open] .match-season__trigger {
        border-color: #1769AA;
        box-shadow: 0 0 0 3px rgba(23, 105, 170, .08);
    }

    .match-season__trigger:focus-visible {
        outline: 2px solid #1769AA;
        outline-offset: 2px;
    }


    /* ICON KALENDER */

    .match-season__icon {
        display: grid;
        place-items: center;
        flex: 0 0 29px;
        width: 29px;
        height: 29px;
        border-radius: 7px;
        background: linear-gradient(135deg, #1769AA, #124C7C);
        color: #FFFFFF;
    }

    .match-season__icon svg {
        width: 17px;
        height: 17px;
    }


    /* NAMA MUSIM */

    .match-season__name {
        flex: 1;
        min-width: 0;
        color: #173B5A;
        font-size: 13px;
        font-weight: 800;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }


    /* PANAH */

    .match-season__arrow {
        display: grid;
        place-items: center;
        flex: 0 0 25px;
        width: 25px;
        height: 25px;
        border: 1px solid #D5E3EF;
        border-radius: 6px;
        background: #E4EFF8;
        color: #1769AA;
    }

    .match-season__arrow svg {
        width: 14px;
        height: 14px;
        transition: transform .2s ease;
    }

    .match-season[open] .match-season__arrow svg {
        transform: rotate(180deg);
    }


    /* ==========================================
   CUSTOM DROPDOWN MENU
========================================== */

    .match-season__menu {
        position: absolute;
        top: calc(100% + 7px);
        left: 0;
        right: 0;
        z-index: 21;
        display: grid;
        gap: 4px;
        max-height: 260px;
        padding: 6px;
        overflow-y: auto;
        overscroll-behavior: contain;
        border: 1px solid #D5E3EF;
        border-radius: 11px;
        background: #FFFFFF;
        box-shadow: 0 12px 32px rgba(9, 37, 67, .16);
        animation: match-season-enter .16s ease;
    }

    .match-season:not([open]) .match-season__menu {
        display: none;
    }

    @keyframes match-season-enter {
        from {
            opacity: 0;
            transform: translateY(-5px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .match-season__option {
        display: flex;
        align-items: center;
        gap: 8px;
        min-height: 40px;
        min-width: 0;
        padding: 10px;
        border: 1px solid transparent;
        border-radius: 7px;
        background: #FFFFFF;
        color: #173B5A;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .match-season__option:hover {
        background: #F0F6FB;
        color: #1769AA;
        text-decoration: none;
    }

    .match-season__option.is-selected {
        border-color: #D2E5F3;
        background: #E8F2FA;
        color: #1769AA;
        font-weight: 850;
    }

    .match-season__option:focus-visible {
        outline: 2px solid #1769AA;
        outline-offset: -2px;
    }

    .match-season__option span {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .match-season__option svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }


    /* ==========================================
   KETERANGAN MUSIM
========================================== */

    .match-season-caption {
        display: block;
        margin-top: 5px;
        color: #74899B;
        font-size: 11px;
        font-weight: 650;
    }


    /* ==========================================
   ICON PERTANDINGAN TERKUNCI
========================================== */

    .match-locked {
        display: grid;
        place-items: center;
        align-self: center;
        justify-self: center;
        width: 36px;
        height: 36px;
        border: 1px solid #E2EAF1;
        border-radius: 8px;
        background: #F4F7FA;
        color: #94A3B8;
    }

    .match-locked svg {
        width: 17px;
        height: 17px;
    }


    /* ==========================================
   RESPONSIVE
========================================== */

    @media (max-width: 600px) {

        .match-toolbar {
            flex-direction: column;
            align-items: stretch;
            gap: 11px;
        }

        .match-season-filter {
            width: 100%;
            flex: none;
        }

        .match-toolbar .match-filter {
            width: 100%;
            flex: none;
        }

        .match-toolbar .match-add {
            order: 0;
            width: 100%;
        }

        .match-locked {
            width: 33px;
            height: 33px;
        }

    }

    @media (prefers-reduced-motion: reduce) {

        .match-season__menu {
            animation: none;
        }

        .match-season__arrow svg {
            transition: none;
        }

    }
</style>

@endpush


@section('content')

@php

$viewer = auth()->user();

$canCreate = $canAddInSelection
&& $viewer
&& $viewer->is_active
&& (
$viewer->canManage()
|| (
$viewer->role === 'pemain'
&& $viewer->player !== null
)
);

$seasonName = $selectedSeason?->name
?? 'Semua Musim';

$seasonUrl = fn ($key) => route(
'matches.index',
['season' => $key]
);

$lastDate = null;

@endphp


<div class="match-page">

    {{-- HEADER --}}

    <header class="match-hero">

        <div>

            <span class="match-eyebrow">
                PB ALFA / MATCH HISTORY
            </span>

            <h1>
                RIWAYAT <span>PERTANDINGAN.</span>
            </h1>

            <p>
                Catatan pertandingan resmi PB Alfa
                BPS Sulawesi Barat.
            </p>

        </div>

        <span class="match-hero__decoration" aria-hidden="true">
            VS
        </span>

    </header>


    {{-- FILTER MUSIM, TANGGAL, DAN TAMBAH --}}

    <div class="match-toolbar">


        {{-- CUSTOM DROPDOWN MUSIM --}}

        <div class="match-season-filter">

            <span class="match-season-filter__label" id="match-season-label">

                Musim

            </span>

            <details class="match-season" id="match-season-dropdown">

                <summary class="match-season__trigger" id="match-season-trigger" aria-controls="match-season-menu"
                    aria-labelledby="match-season-label match-season-name">

                    <span class="match-season__icon" aria-hidden="true">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">

                            <rect x="3" y="5" width="18" height="16" rx="3" />

                            <path d="M16 3v4M8 3v4M3 10h18" />

                            <path d="M8 14h2M14 14h2M8 17h2" />

                        </svg>

                    </span>

                    <strong class="match-season__name" id="match-season-name">

                        {{ $seasonName }}

                    </strong>

                    <span class="match-season__arrow" aria-hidden="true">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">

                            <path d="m6 9 6 6 6-6" />

                        </svg>

                    </span>

                </summary>


                {{-- DAFTAR MUSIM --}}

                <div class="match-season__menu" id="match-season-menu" aria-label="Pilihan musim">

                    @foreach($seasons as $season)

                    @php

                    $selected =
                    (string) $season->id
                    === $seasonKey;

                    @endphp

                    <a href="{{ $seasonUrl($season->id) }}"
                        class="match-season__option {{ $selected ? 'is-selected' : '' }}" @if($selected)
                        aria-current="page" @endif>

                        <span>{{ $season->name }}</span>

                        @if($selected)

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                            <path d="m5 12 4 4L19 6" />

                        </svg>

                        @endif

                    </a>

                    @endforeach


                    {{-- SEMUA MUSIM --}}

                    <a href="{{ $seasonUrl('all') }}"
                        class="match-season__option {{ $seasonKey === 'all' ? 'is-selected' : '' }}"
                        @if($seasonKey==='all' ) aria-current="page" @endif>

                        <span>Semua Musim</span>

                        @if($seasonKey === 'all')

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                            <path d="m5 12 4 4L19 6" />

                        </svg>

                        @endif

                    </a>

                </div>

            </details>

        </div>


        {{-- FILTER TANGGAL --}}

        <form method="GET" action="{{ route('matches.index') }}" class="match-filter">

            <input type="hidden" name="season" value="{{ $seasonKey }}">

            <label for="match-date">

                Tanggal

            </label>

            <div class="match-filter__controls">

                <input id="match-date" type="date" name="tanggal" value="{{ $tanggal ?? '' }}"
                    @if($selectedSeason?->starts_on)
                min="{{ $selectedSeason->starts_on->toDateString() }}"
                @endif

                @if($selectedSeason?->ends_on)
                max="{{ $selectedSeason->ends_on->toDateString() }}"
                @endif
                >

                @if($tanggal)

                <a href="{{ $seasonUrl($seasonKey) }}" class="match-filter__reset">

                    Reset

                </a>

                @endif

            </div>

            <noscript>

                <button type="submit" class="match-filter__apply">

                    Terapkan Tanggal

                </button>

            </noscript>

        </form>


        {{-- TAMBAH PERTANDINGAN --}}

        @if($canCreate)

        <a href="{{ route('matches.create') }}" class="match-add">

            <span aria-hidden="true">+</span>

            Tambah Pertandingan

        </a>

        @endif

    </div>


    {{-- DAFTAR PERTANDINGAN --}}

    <section class="match-board">

        <div class="match-board__heading">

            <div>

                <span class="match-eyebrow match-eyebrow--green">

                    OFFICIAL MATCH RECORDS

                </span>

                <h2>Daftar Pertandingan</h2>

                <small class="match-season-caption">

                    {{ $seasonName }}

                </small>

            </div>

            <span class="match-board__count">

                {{ $matches->total() }} pertandingan

            </span>

        </div>


        <div class="match-list">

            @forelse($matches as $match)

            @php

            $isTournament = in_array(
            $match->history_source ?? null,
            ['liga', 'cup'],
            true
            );

            $dateKey = $match->played_on
            ->toDateString();


            /*
            * NAMA TIM
            */

            $teamA = $match->participants
            ->where('team', 'a')
            ->sortBy('slot')
            ->map(fn ($item) => $item->display_name)
            ->implode(' / ');

            $teamB = $match->participants
            ->where('team', 'b')
            ->sortBy('slot')
            ->map(fn ($item) => $item->display_name)
            ->implode(' / ');


            /*
            * STATUS HASIL
            */

            $hasScores =
            $match->set1_a !== null
            && $match->set1_b !== null
            && $match->set2_a !== null
            && $match->set2_b !== null;

            $isPending =
            !$hasScores
            || $match->result === null;

            $isDraw =
            !$isPending
            && $match->result === 'seri';

            $winnerA =
            !$isPending
            && $match->result === 'a';

            $winnerB =
            !$isPending
            && $match->result === 'b';


            $statusA = $isPending
            ? 'is-pending'
            : (
            $isDraw
            ? 'is-draw'
            : ($winnerA ? 'is-winner' : 'is-loser')
            );

            $statusB = $isPending
            ? 'is-pending'
            : (
            $isDraw
            ? 'is-draw'
            : ($winnerB ? 'is-winner' : 'is-loser')
            );


            /*
            * AKSESIBILITAS
            */

            $statusTextA = $isPending
            ? 'Belum ada hasil'
            : (
            $isDraw
            ? 'Seri'
            : ($winnerA ? 'Menang' : 'Kalah')
            );

            $statusTextB = $isPending
            ? 'Belum ada hasil'
            : (
            $isDraw
            ? 'Seri'
            : ($winnerB ? 'Menang' : 'Kalah')
            );


            /*
            * UKURAN NAMA TIM
            */

            $nameClassA = mb_strlen($teamA) > 28
            ? 'match-team--very-long'
            : (
            mb_strlen($teamA) > 17
            ? 'match-team--long'
            : ''
            );

            $nameClassB = mb_strlen($teamB) > 28
            ? 'match-team--very-long'
            : (
            mb_strlen($teamB) > 17
            ? 'match-team--long'
            : ''
            );


            /*
            * SKOR PERTANDINGAN
            */

            $set1 = (
            $match->set1_a !== null
            && $match->set1_b !== null
            )

            ? $match->set1_a . ' : ' . $match->set1_b

            : '— : —';


            $set2 = (
            $match->set2_a !== null
            && $match->set2_b !== null
            )

            ? $match->set2_a . ' : ' . $match->set2_b

            : '— : —';


            /*
            * HAK AKSES EDIT EXISTING
            */

            $canManageMatch =
            $viewer
            && $viewer->is_active
            && (
            $isTournament

            ? $viewer->canManage()

            : (
            $viewer->canManage()
            || (
            $viewer->role === 'pemain'
            && $viewer->player !== null
            && (int) $match->created_by
            === (int) $viewer->id
            )
            )
            );


            /*
            * PENGUNCIAN MUSIM
            */

            $canOpenEditor =
            $canManageMatch
            && $match->season_editable;

            $showLocked =
            $canManageMatch
            && !$match->season_editable;

            $hasAction =
            $canOpenEditor || $showLocked;


            $editUrl = $isTournament

            ? $match->edit_url

            : route('matches.edit', $match);

            @endphp


            {{-- PEMISAH TANGGAL --}}

            @if($lastDate !== $dateKey)

            <h3 class="match-divider">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">

                    <rect x="3" y="5" width="18" height="16" rx="2" />

                    <path d="M7 3v4M17 3v4M3 10h18" />

                </svg>

                <span>

                    {{ $match->played_on
                    ->locale('id')
                    ->translatedFormat('l, d F Y') }}

                </span>

            </h3>

            @php
            $lastDate = $dateKey;
            @endphp

            @endif


            {{-- KARTU PERTANDINGAN --}}

            <article class="match-row
                    {{ $hasAction ? 'match-row--manage' : '' }}
                    {{ $isPending ? 'match-row--pending' : '' }}">


                {{-- LABEL LIGA / CUP --}}

                @if($isTournament)

                <div class="match-tournament-info">

                    <a href="{{ $match->tournament_url }}"
                        class="match-tournament-badge match-tournament-badge--{{ $match->history_source }}">

                        {{ strtoupper($match->history_source) }}

                    </a>

                    <strong class="match-tournament-name">

                        {{ $match->tournament_name }}

                    </strong>

                    <span class="match-tournament-round">

                        Ronde {{ $match->round_number }}

                    </span>

                </div>

                @endif


                <div class="match-row__teams">


                    {{-- TIM A --}}

                    <div class="match-side match-side--a">

                        <div class="match-team
                                {{ $statusA }}
                                {{ $nameClassA }}">

                            <span class="match-team__label">
                                TIM A
                            </span>

                            <strong>{{ $teamA }}</strong>

                            <span class="match-sr-only">
                                {{ $statusTextA }}
                            </span>

                        </div>

                        <div class="match-set">

                            <small>SET 1</small>

                            <strong>{{ $set1 }}</strong>

                        </div>

                    </div>


                    {{-- VS DAN KOK --}}

                    <div class="match-center">

                        <span class="match-row__vs">
                            VS
                        </span>

                        <div class="match-cock" aria-label="Jumlah kok {{ $match->shuttlecock_count }}">

                            <small>KOK</small>

                            <strong>
                                {{ $match->shuttlecock_count }}
                            </strong>

                        </div>

                    </div>


                    {{-- TIM B --}}

                    <div class="match-side match-side--b">

                        <div class="match-team
                                {{ $statusB }}
                                {{ $nameClassB }}">

                            <span class="match-team__label">
                                TIM B
                            </span>

                            <strong>{{ $teamB }}</strong>

                            <span class="match-sr-only">
                                {{ $statusTextB }}
                            </span>

                        </div>

                        <div class="match-set">

                            <small>SET 2</small>

                            <strong>{{ $set2 }}</strong>

                        </div>

                    </div>


                    {{-- SET TAMBAHAN LIGA/CUP --}}

                    @if($isTournament)

                    @if(
                    $match->set3_a !== null
                    && $match->set3_b !== null
                    )

                    <div class="match-tournament-extra">

                        <span>SET 3</span>

                        <strong>
                            {{ $match->set3_a }}
                            :
                            {{ $match->set3_b }}
                        </strong>

                    </div>

                    @endif

                    @if(
                    $match->jus_a !== null
                    && $match->jus_b !== null
                    )

                    <div class="match-tournament-extra">

                        <span>POIN PENENTU</span>

                        <strong>
                            {{ $match->jus_a }}
                            :
                            {{ $match->jus_b }}
                        </strong>

                    </div>

                    @endif

                    @endif

                </div>


                {{-- TOMBOL EDIT --}}

                @if($canOpenEditor)

                <a href="{{ $editUrl }}" class="match-edit" title="Buka halaman edit pertandingan"
                    aria-label="Edit pertandingan {{ $teamA }} melawan {{ $teamB }}">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">

                        <path d="M12 20h9" />

                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z" />

                    </svg>

                    <span>Edit</span>

                </a>


                {{-- ICON LOCK PERTANDINGAN --}}

                @elseif($showLocked)

                <span class="match-locked" title="{{ $match->lock_reason ?? 'Pertandingan terkunci' }}" role="img"
                    aria-label="{{ $match->lock_reason ?? 'Pertandingan terkunci' }}">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">

                        <rect x="4" y="11" width="16" height="10" rx="2" />

                        <path d="M8 11V7a4 4 0 0 1 8 0v4" />

                        <path d="M12 15v2" />

                    </svg>

                </span>

                @endif

            </article>


            {{-- DATA KOSONG --}}

            @empty

            <div class="match-empty">

                @if($tanggal)

                <strong>

                    Tidak ada pertandingan
                    pada tanggal ini.

                </strong>

                <a href="{{ $seasonUrl($seasonKey) }}">

                    Lihat semua tanggal →

                </a>

                @else

                <strong>

                    Belum ada pertandingan
                    pada {{ $seasonName }}.

                </strong>

                @if($seasonKey !== 'all')

                <a href="{{ $seasonUrl('all') }}">

                    Lihat Semua Musim →

                </a>

                @endif

                @endif

            </div>

            @endforelse

        </div>


        {{-- PAGINATION --}}

        @if($matches->hasPages())

        <nav class="match-pagination" aria-label="Navigasi halaman pertandingan">

            @if($matches->onFirstPage())

            <span class="is-disabled">
                ← Sebelumnya
            </span>

            @else

            <a href="{{ $matches->previousPageUrl() }}">
                ← Sebelumnya
            </a>

            @endif


            <span class="match-pagination__info">

                {{ $matches->currentPage() }}
                /
                {{ $matches->lastPage() }}

            </span>


            @if($matches->hasMorePages())

            <a href="{{ $matches->nextPageUrl() }}">
                Berikutnya →
            </a>

            @else

            <span class="is-disabled">
                Berikutnya →
            </span>

            @endif

        </nav>

        @endif

    </section>

</div>

@endsection


@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

    /*
     * Filter tanggal otomatis.
     */

    const input = document.getElementById('match-date');

    input?.addEventListener('change', function () {

        if (input.reportValidity()) {

            input.form.requestSubmit();

        }

    });


    /*
     * Custom dropdown musim.
     */

    const dropdown = document.getElementById(
        'match-season-dropdown'
    );

    const trigger = document.getElementById(
        'match-season-trigger'
    );

    if (!dropdown || !trigger) return;

    const options = Array.from(
        dropdown.querySelectorAll('.match-season__option')
    );


    function closeDropdown(restoreFocus = false) {

        dropdown.open = false;

        if (restoreFocus) {

            trigger.focus();

        }

    }


    /*
     * Tutup saat klik di luar.
     */

    document.addEventListener('click', function (event) {

        if (
            dropdown.open
            && !dropdown.contains(event.target)
        ) {

            closeDropdown();

        }

    });


    /*
     * Tutup saat fokus keluar.
     */

    dropdown.addEventListener('focusout', function (event) {

        if (
            event.relatedTarget
            && !dropdown.contains(event.relatedTarget)
        ) {

            closeDropdown();

        }

    });


    /*
     * Jika memilih musim yang sama,
     * cukup tutup dropdown.
     */

    options.forEach(option => {

        option.addEventListener('click', function (event) {

            if (
                option.classList.contains('is-selected')
                && !input?.value
                && !event.ctrlKey
                && !event.metaKey
                && !event.shiftKey
                && !event.altKey
            ) {

                event.preventDefault();

                closeDropdown(true);

            }

        });

    });


    /*
     * Navigasi keyboard.
     */

    dropdown.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape'
            && dropdown.open
        ) {

            event.preventDefault();

            closeDropdown(true);

            return;

        }

        if (
            event.key !== 'ArrowDown'
            && event.key !== 'ArrowUp'
        ) {

            return;

        }

        if (!options.length) return;

        event.preventDefault();

        if (!dropdown.open) {

            dropdown.open = true;

            const selected = options.find(
                option => option.classList.contains('is-selected')
            );

            (selected || options[0]).focus();

            return;

        }

        const current = options.indexOf(
            document.activeElement
        );

        let next;

        if (current === -1) {

            next = event.key === 'ArrowDown'
                ? 0
                : options.length - 1;

        } else {

            const direction =
                event.key === 'ArrowDown' ? 1 : -1;

            next = (
                current
                + direction
                + options.length
            ) % options.length;

        }

        options[next]?.focus();

    });

});

</script>

@endpush