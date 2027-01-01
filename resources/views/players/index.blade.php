@extends('layouts.app')

@section('title', 'Ranking Pemain - PB Alfa')

@push('styles')

<link rel="stylesheet" href="{{ asset('assets/css/players.css') }}?v=2">

<link rel="stylesheet" href="{{ asset('assets/css/ranking-tabs.css') }}?v=1">

<style>
    /* ==================================================
   CUSTOM SEASON DROPDOWN
================================================== */

    .rank-season {
        position: relative;
        z-index: 20;
        width: min(100%, 500px);
        min-width: 0;
        margin: 0 auto;
    }


    /* ==================================================
   DROPDOWN TRIGGER
================================================== */

    .rank-season__trigger {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        min-width: 0;
        padding: 11px 14px;
        border: 1.5px solid #D5E3EF;
        border-radius: 14px;
        background: linear-gradient(120deg, #FFFFFF, #EDF5FB);
        color: #173B5A;
        cursor: pointer;
        list-style: none;
        box-shadow: 0 3px 12px rgba(23, 59, 90, .04);

        transition:
            border-color .2s ease,
            box-shadow .2s ease,
            background .2s ease;
    }

    .rank-season__trigger::-webkit-details-marker {
        display: none;
    }

    .rank-season__trigger::marker {
        content: "";
    }

    .rank-season__trigger:hover {
        border-color: #9BBED9;
    }

    .rank-season[open] .rank-season__trigger {
        border-color: #1769AA;
        background: #F4F9FD;
        box-shadow: 0 0 0 3px rgba(23, 105, 170, .08);
    }

    .rank-season__trigger:focus-visible {
        outline: 2px solid #1769AA;
        outline-offset: 3px;
    }


    /* ==================================================
   ICON KALENDER
================================================== */

    .rank-season__icon {
        display: grid;
        place-items: center;
        flex: 0 0 42px;
        width: 42px;
        height: 42px;
        border-radius: 10px;

        background:
            linear-gradient(135deg, #1769AA, #124C7C);

        color: #FFFFFF;
        box-shadow: 0 3px 9px rgba(23, 105, 170, .16);
    }

    .rank-season__icon svg {
        width: 22px;
        height: 22px;
    }


    /* ==================================================
   LABEL DAN NAMA MUSIM
================================================== */

    .rank-season__identity {
        display: grid;
        flex: 1;
        gap: 4px;
        min-width: 0;
        text-align: left;
    }

    .rank-season__label {
        color: #638098;
        font-size: 9px;
        font-weight: 850;
        letter-spacing: .10em;
        line-height: 1.3;
    }

    .rank-season__name {
        display: block;
        color: #173B5A;
        font-size: 17px;
        font-weight: 900;
        line-height: 1.25;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }


    /* ==================================================
   PANAH DROPDOWN
================================================== */

    .rank-season__arrow {
        display: grid;
        place-items: center;
        flex: 0 0 30px;
        width: 30px;
        height: 30px;
        margin-left: auto;
        border: 1px solid #D5E3EF;
        border-radius: 8px;
        background: #E4EFF8;
        color: #1769AA;
    }

    .rank-season__arrow svg {
        width: 16px;
        height: 16px;
        transition: transform .2s ease;
    }

    .rank-season[open] .rank-season__arrow svg {
        transform: rotate(180deg);
    }


    /* ==================================================
   PANEL CUSTOM DROPDOWN
================================================== */

    .rank-season__menu {
        position: absolute;
        top: calc(100% + 7px);
        right: 0;
        left: 0;
        z-index: 21;

        display: grid;
        gap: 4px;
        max-height: 250px;
        padding: 6px;

        overflow-y: auto;
        overscroll-behavior: contain;

        border: 1px solid #D5E3EF;
        border-radius: 13px;
        background: #FFFFFF;

        box-shadow:
            0 12px 32px rgba(9, 37, 67, .16),
            0 3px 8px rgba(9, 37, 67, .06);

        animation: rank-season-dropdown .16s ease;
    }

    .rank-season:not([open]) .rank-season__menu {
        display: none;
    }

    @keyframes rank-season-dropdown {

        from {
            opacity: 0;
            transform: translateY(-5px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }

    }


    /* ==================================================
   PILIHAN MUSIM
================================================== */

    .rank-season__option {
        display: flex;
        align-items: center;
        gap: 10px;

        min-width: 0;
        min-height: 43px;
        padding: 10px 12px;

        border: 1px solid transparent;
        border-radius: 8px;

        background: #FFFFFF;
        color: #173B5A;

        font-size: 13px;
        font-weight: 700;
        line-height: 1.4;
        text-decoration: none;

        transition:
            background .15s ease,
            color .15s ease,
            border-color .15s ease;
    }

    .rank-season__option:hover {
        background: #F0F6FB;
        color: #1769AA;
        text-decoration: none;
    }

    .rank-season__option.is-selected {
        border-color: #D2E5F3;
        background: #E8F2FA;
        color: #1769AA;
        font-weight: 850;
    }

    .rank-season__option:focus-visible {
        outline: 2px solid #1769AA;
        outline-offset: -2px;
    }

    .rank-season__option-name {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .rank-season__check {
        flex: 0 0 18px;
        width: 18px;
        height: 18px;
        color: #1769AA;
    }


    /* ==================================================
   KETERANGAN MUSIM RANKING
================================================== */

    .rank-season-caption {
        display: block;
        margin-top: 5px;
        color: #74899B;
        font-size: 11px;
        font-weight: 650;
    }


    /* ==================================================
   RESPONSIVE MOBILE
================================================== */

    @media (max-width: 480px) {

        .rank-season__trigger {
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
        }

        .rank-season__icon {
            flex-basis: 37px;
            width: 37px;
            height: 37px;
            border-radius: 9px;
        }

        .rank-season__icon svg {
            width: 20px;
            height: 20px;
        }

        .rank-season__label {
            font-size: 8px;
        }

        .rank-season__name {
            font-size: 16px;
        }

        .rank-season__arrow {
            flex-basis: 26px;
            width: 26px;
            height: 26px;
        }

        .rank-season__arrow svg {
            width: 14px;
            height: 14px;
        }

        .rank-season__menu {
            padding: 5px;
            border-radius: 11px;
        }

        .rank-season__option {
            min-height: 42px;
            padding: 10px;
            font-size: 12px;
        }

        .rank-season-caption {
            font-size: 10px;
        }

    }

    @media (prefers-reduced-motion: reduce) {

        .rank-season__menu {
            animation: none;
        }

        .rank-season__arrow svg {
            transition: none;
        }

    }

    /* ==================================================
       RESPONSIVE PLAYER RANKING
       Laptop: musim dan tab sejajar.
       Mobile: satu kolom, dengan jarak lebih rapat.
    ================================================== */

    .site-main .player-page {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        align-items: stretch;
        gap: 12px;
        width: 100%;
        min-width: 0;
    }

    .site-main .player-page>.rank-season {
        width: 100%;
        max-width: none;
        min-width: 0;
        margin: 0;
    }

    .site-main .player-page .rank-season__trigger {
        box-sizing: border-box;
        width: 100%;
        min-height: 56px;
        gap: 10px;
        padding: 7px 12px;
        border-radius: 12px;
    }

    .site-main .player-page .rank-season__icon {
        flex: 0 0 36px;
        width: 36px;
        height: 36px;
        border-radius: 8px;
    }

    .site-main .player-page .rank-season__icon svg {
        width: 20px;
        height: 20px;
    }

    .site-main .player-page .rank-season__identity {
        gap: 3px;
    }

    .site-main .player-page .rank-season__label {
        font-size: 9px;
        line-height: 1.2;
    }

    .site-main .player-page .rank-season__name {
        font-size: 16px;
        line-height: 1.25;
    }

    .site-main .player-page .rank-season__arrow {
        flex-basis: 27px;
        width: 27px;
        height: 27px;
    }

    .site-main .player-page>.ranking-tabs--players {
        box-sizing: border-box;
        width: 100%;
        max-width: none;
        min-width: 0;
        min-height: 56px;
        margin: 0;
        padding: 5px;
        gap: 5px;
        border-radius: 12px;
    }

    .site-main .player-page .ranking-tabs__button {
        min-height: 44px;
        padding: 5px 10px;
        gap: 3px;
        border-radius: 8px;
    }

    .site-main .player-page .ranking-tabs__button span {
        font-size: 13px;
        line-height: 1.2;
    }

    .site-main .player-page .ranking-tabs__button small {
        font-size: 9px;
        line-height: 1.2;
    }

    .site-main .player-page .player-toolbar {
        gap: 10px;
    }

    .site-main .player-page .player-search input {
        height: 44px;
        min-height: 44px;
        font-size: 12px;
        border-radius: 10px;
    }

    .site-main .player-page .player-add {
        height: 44px;
        min-height: 44px;
        border-radius: 10px;
    }

    .site-main .player-page .player-board {
        padding: 15px;
        border-radius: 14px;
    }

    .site-main .player-page .player-board__heading {
        margin-bottom: 12px;
    }

    .site-main .player-page .player-board__heading h2 {
        margin: 4px 0 0;
        font-size: clamp(19px, 2.5vw, 24px);
        line-height: 1.2;
    }

    .site-main .player-page .rank-season-caption {
        margin-top: 4px;
    }

    .site-main .player-page .player-list {
        gap: 7px;
    }

    /* Laptop / desktop */
    @media (min-width: 768px) {
        .site-main .player-page {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .site-main .player-page>.player-hero,
        .site-main .player-page>.player-toolbar,
        .site-main .player-page>.player-board {
            grid-column: 1 / -1;
        }

        .site-main .player-page>.rank-season {
            grid-column: 1;
        }

        .site-main .player-page>.ranking-tabs--players {
            grid-column: 2;
        }

        .site-main .player-page .rank-season__trigger {
            height: 100%;
        }

        .site-main .player-page .player-row {
            min-height: 60px;
            padding: 8px 12px;
        }

        .site-main .player-page .player-avatar {
            width: 38px;
            height: 38px;
        }

        .site-main .player-page .player-avatar svg {
            width: 23px;
            height: 23px;
        }

        .site-main .player-page .player-row__score {
            font-size: 21px;
        }
    }

    /* Tablet / mobile */
    @media (max-width: 767px) {
        .site-main .player-page {
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }

        .site-main .player-page>.player-hero,
        .site-main .player-page>.rank-season,
        .site-main .player-page>.ranking-tabs--players,
        .site-main .player-page>.player-toolbar,
        .site-main .player-page>.player-board {
            grid-column: 1 / -1;
        }

        .site-main .player-page .rank-season__trigger {
            min-height: 52px;
            padding: 6px 10px;
        }

        .site-main .player-page .rank-season__icon {
            flex-basis: 33px;
            width: 33px;
            height: 33px;
        }

        .site-main .player-page .rank-season__icon svg {
            width: 18px;
            height: 18px;
        }

        .site-main .player-page .rank-season__name {
            font-size: 15px;
        }

        .site-main .player-page>.ranking-tabs--players {
            min-height: 52px;
            padding: 4px;
        }

        .site-main .player-page .ranking-tabs__button {
            min-height: 42px;
        }

        .site-main .player-page .player-board {
            padding: 12px;
        }
    }

    /* HP */
    @media (max-width: 600px) {
        .site-main .player-page .player-toolbar {
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }

        .site-main .player-page .player-add {
            order: -1;
            width: 100%;
            min-height: 42px;
            height: 42px;
        }

        .site-main .player-page .player-search {
            width: 100%;
            min-width: 0;
        }

        .site-main .player-page .player-search input {
            width: 100%;
            height: 43px;
            min-height: 43px;
        }
    }

    @media (max-width: 480px) {
        .site-main .player-page .player-board {
            padding: 10px 8px;
            border-radius: 12px;
        }

        .site-main .player-page .player-board__heading {
            margin-bottom: 10px;
        }

        .site-main .player-page .player-board__heading h2 {
            font-size: 18px;
        }

        .site-main .player-page .player-list {
            gap: 6px;
        }

        .site-main .player-page .player-row {
            min-height: 55px;
            padding: 7px 6px;
        }

        .site-main .player-page .player-row__info {
            min-width: 0;
        }

        .site-main .player-page .player-row__name {
            overflow-wrap: anywhere;
        }
    }

    @media (max-width: 360px) {
        .site-main .player-page .rank-season__label {
            font-size: 8px;
        }

        .site-main .player-page .rank-season__name {
            font-size: 14px;
        }

        .site-main .player-page .ranking-tabs__button span {
            font-size: 12px;
        }

        .site-main .player-page .ranking-tabs__button small {
            font-size: 8px;
        }

        .site-main .player-page .player-row__stats {
            gap: 2px 5px;
        }
    }
</style>

@endpush


@section('content')

@php

$viewer = auth()->user();

$canManage = !$isArchived
&& ($viewer?->canManage() ?? false);

$isAdmin = $viewer?->role === 'admin';

$isMen = $selectedGender === 'L';

@endphp


<div class="player-page">

    {{-- HEADER RANKING --}}

    <header class="player-hero">

        <div>

            <span class="player-eyebrow">
                PB ALFA / PLAYER RANKING
            </span>

            <h1>
                RANKING <span>PEMAIN.</span>
            </h1>

            <p>

                Menang
                {{ sprintf('%+d', $rankingPoints['win']) }}

                ·

                Seri
                {{ sprintf('%+d', $rankingPoints['draw']) }}

                ·

                Kalah
                {{ sprintf('%+d', $rankingPoints['loss']) }}

            </p>

        </div>

        <span class="player-hero__decoration" aria-hidden="true">

            #1

        </span>

    </header>


    {{-- CUSTOM DROPDOWN MUSIM --}}

    <details class="rank-season" id="rank-season-dropdown">


        {{-- TOMBOL DROPDOWN --}}

        <summary class="rank-season__trigger" id="rank-season-trigger" aria-controls="rank-season-menu">


            {{-- ICON KALENDER --}}

            <span class="rank-season__icon" aria-hidden="true">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                    stroke-linejoin="round">

                    <rect x="3" y="5" width="18" height="16" rx="3" />

                    <path d="M16 3v4M8 3v4M3 10h18" />

                    <path d="M8 14h2M14 14h2M8 17h2" />

                </svg>

            </span>


            {{-- NAMA MUSIM TERPILIH --}}

            <span class="rank-season__identity">

                <span class="rank-season__label">

                    COMPETITION SEASON

                </span>

                <strong class="rank-season__name">

                    {{ ($selectedSeason?->name ?? 'Belum ada musim') }}

                </strong>

            </span>


            {{-- PANAH --}}

            <span class="rank-season__arrow" aria-hidden="true">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="m6 9 6 6 6-6" />

                </svg>

            </span>

        </summary>


        {{-- DAFTAR PILIHAN MUSIM --}}

        <div class="rank-season__menu" id="rank-season-menu" aria-label="Daftar musim kompetisi">

            @foreach($seasons as $season)

            @php

            $seasonSelected =
            $selectedSeason?->id === $season->id;

            @endphp

            <a href="{{ route('players.index', [
                        'season' => $season->id,
                        'gender' => $selectedGender,
                    ]) }}" class="rank-season__option {{ $seasonSelected
                        ? 'is-selected'
                        : '' }}" data-season-option @if($seasonSelected) aria-current="page" @endif>


                <span class="rank-season__option-name">

                    {{ $season->name }}

                </span>


                @if($seasonSelected)

                <svg class="rank-season__check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                    <path d="m5 12 4 4L19 6" />

                </svg>

                @endif

            </a>

            @endforeach

        </div>

    </details>


    {{-- TAB RANKING PUTRA DAN PUTRI --}}

    <div class="ranking-tabs ranking-tabs--players" role="tablist" aria-label="Kategori ranking pemain">

        <button type="button" class="ranking-tabs__button {{ $isMen ? 'is-active' : '' }}" id="rank-tab-men" role="tab"
            data-rank-tab="L" aria-controls="rank-player-list" aria-selected="{{ $isMen ? 'true' : 'false' }}"
            tabindex="{{ $isMen ? '0' : '-1' }}">

            <span>MEN</span>

            <small>PUTRA</small>

        </button>

        <button type="button" class="ranking-tabs__button {{ !$isMen ? 'is-active' : '' }}" id="rank-tab-women"
            role="tab" data-rank-tab="P" aria-controls="rank-player-list"
            aria-selected="{{ !$isMen ? 'true' : 'false' }}" tabindex="{{ !$isMen ? '0' : '-1' }}">

            <span>WOMEN</span>

            <small>PUTRI</small>

        </button>

    </div>


    {{-- PENCARIAN --}}

    <div class="player-toolbar">

        <div class="player-search">

            <label for="rank-live-input" class="player-sr-only">

                Cari pemain

            </label>

            <input id="rank-live-input" type="search" placeholder="{{ $isMen
                    ? 'Cari pemain putra...'
                    : 'Cari pemain putri...' }}" autocomplete="off" spellcheck="false">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">

                <circle cx="11" cy="11" r="7" />

                <path d="m20 20-4-4" />

            </svg>

        </div>


        @if($canManage)

        <a href="{{ route('players.create') }}" class="player-add">

            <span aria-hidden="true">+</span>

            Tambah Pemain

        </a>

        @endif

    </div>


    {{-- RANKING PEMAIN --}}

    <section class="player-board">

        <div class="player-board__heading">

            <div>

                <span class="player-eyebrow player-eyebrow--green">

                    OFFICIAL PLAYER RANKING

                </span>

                <h2 id="rank-category-title">

                    {{ $isMen
                    ? 'Ranking Putra'
                    : 'Ranking Putri' }}

                </h2>

                <small class="rank-season-caption">

                    {{ ($selectedSeason?->name ?? 'Belum ada musim') }}

                </small>

            </div>

            <span class="player-board__count" id="rank-result-count">

                {{ $players
                ->where('gender', $selectedGender)
                ->count() }}

                pemain

            </span>

        </div>


        {{-- INFORMASI SEKTOR TANPA PERTANDINGAN --}}

        @if($isArchived)

        @foreach(['L', 'P'] as $category)

        @if(!($hasPlayedByGender[$category] ?? false))

        <div class="player-empty" data-season-no-champion="{{ $category }}" style="margin-bottom: 15px;" role="status"
            @if($selectedGender !==$category) hidden @endif>

            <strong>

                Tidak Ada Juara
                {{ $category === 'L'
                ? 'Putra'
                : 'Putri' }}

            </strong>

            <p>

                Tidak terdapat pemain berperingkat
                yang mengikuti pertandingan pada
                {{ ($selectedSeason?->name ?? 'Belum ada musim') }}.

            </p>

        </div>

        @endif

        @endforeach

        @endif


        {{-- DAFTAR PEMAIN --}}

        <div class="player-list" id="rank-player-list" role="tabpanel" aria-labelledby="{{ $isMen
                ? 'rank-tab-men'
                : 'rank-tab-women' }}" tabindex="0">

            @foreach($players as $player)

            @php

            $position = (int) $player->rank_position;

            $rankClass = match ($position) {

            1 => 'player-row--gold',

            2 => 'player-row--silver',

            3 => 'player-row--bronze',

            default => '',

            };


            if (
            $isArchived
            && (int) $player->played_count === 0
            ) {

            $rankClass = '';

            }


            $linkedRole = $player->user?->role;


            $isOwnPlayer =
            $player->user_id !== null
            && (int) $player->user_id
            === (int) $viewer?->id;


            $canEdit = $canManage && (

            $isAdmin

            || $linkedRole !== 'admin'

            );


            $canDelete = $canEdit
            && !$isOwnPlayer
            && $linkedRole !== 'admin';


            $nameClass =
            mb_strlen($player->name) > 28

            ? 'player-row--long-name'

            : '';


            $profileUrl = route(
            'players.profile.show',
            ['player' => $player->id]
            );

            @endphp


            <article
                class="player-row {{ $rankClass }} {{ $nameClass }} {{ ($canEdit || $canDelete) ? 'player-row--actions' : '' }}"
                data-player-name="{{ $player->name }}" data-player-gender="{{ $player->gender }}"
                aria-label="Peringkat {{ $position }}, {{ $player->name }}, skor {{ $player->total_score }}"
                @if($player->gender !== $selectedGender)
                hidden
                @endif>


                {{-- PERINGKAT --}}

                <span class="player-row__rank">

                    {{ $position }}

                </span>


                {{-- AVATAR / PROFIL --}}

                <button type="button" class="player-avatar {{ $player->gender === 'P'
                            ? 'player-avatar--female'
                            : 'player-avatar--male' }}" data-player-profile-url="{{ $profileUrl }}"
                    data-player-profile-name="{{ $player->name }}" aria-label="Lihat profil {{ $player->name }}"
                    aria-haspopup="dialog" title="Lihat profil pemain">


                    @if($player->gender === 'P')

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">

                        <path d="M6 11V8a6 6 0 0 1 12 0v3" />

                        <circle cx="12" cy="9" r="4" />

                        <path d="M5 21c0-4 3-7 7-7s7 3 7 7" />

                        <path d="M6 11c-1 2-1 4-2 5M18 11c1 2 1 4 2 5" />

                    </svg>

                    @else

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">

                        <circle cx="12" cy="8" r="4" />

                        <path d="M4 21v-2a8 8 0 0 1 16 0v2" />

                    </svg>

                    @endif

                </button>


                {{-- INFORMASI PEMAIN --}}

                <div class="player-row__info">

                    <button type="button" class="player-row__name" data-player-profile-url="{{ $profileUrl }}"
                        data-player-profile-name="{{ $player->name }}" aria-label="Lihat profil {{ $player->name }}"
                        aria-haspopup="dialog" title="Lihat profil pemain">

                        {{ $player->name }}

                    </button>


                    <div class="player-row__stats">

                        <span>

                            <b>{{ $player->wins }}</b>

                            Menang

                        </span>

                        <span>

                            <b>{{ $player->draws }}</b>

                            Seri

                        </span>

                        <span>

                            <b>{{ $player->losses }}</b>

                            Kalah

                        </span>

                    </div>

                </div>


                {{-- TOTAL POIN --}}

                <strong class="player-row__score">

                    {{ $player->total_score }}

                </strong>


                {{-- AKSI PEMAIN --}}

                @if($canEdit || $canDelete)

                <div class="player-row__actions">


                    {{-- EDIT PEMAIN --}}

                    @if($canEdit)

                    <a href="{{ route('players.edit', $player->id) }}" class="player-action player-action--edit"
                        aria-label="Edit {{ $player->name }}" title="Edit pemain">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                            <path d="M12 20h9" />

                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z" />

                        </svg>

                    </a>

                    @endif


                    {{-- HAPUS PEMAIN --}}

                    @if($canDelete)

                    <form method="POST" action="{{ route('players.destroy', $player->id) }}" data-single-submit
                        data-confirm="Hapus pemain {{ $player->name }}?">

                        @csrf

                        @method('DELETE')

                        <button type="submit" class="player-action player-action--delete"
                            aria-label="Hapus {{ $player->name }}" title="Hapus pemain">

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                                <path d="M3 6h18" />

                                <path d="M8 6V4h8v2" />

                                <path d="M5 6l1 15h12l1-15" />

                                <path d="M10 10v7M14 10v7" />

                            </svg>

                        </button>

                    </form>

                    @endif

                </div>

                @endif

            </article>

            @endforeach

        </div>


        {{-- DATA KOSONG --}}

        <div class="player-empty" id="rank-live-empty" @if( $players ->where('gender', $selectedGender)
            ->count() > 0
            )
            hidden
            @endif>

            <strong>

                {{ $isMen
                ? 'Belum ada pemain putra.'
                : 'Belum ada pemain putri.' }}

            </strong>

            <p id="rank-empty-description">

                {{ $isArchived

                ? 'Tidak terdapat data ranking pada kategori musim ini.'

                : 'Daftar pemain akan tampil di sini.' }}

            </p>

        </div>


        {{-- PAGINATION --}}

        <nav class="player-pagination" id="rank-live-pagination" aria-label="Halaman ranking" hidden>

            <button type="button" id="rank-page-prev">

                ← Sebelumnya

            </button>

            <span id="rank-page-info"></span>

            <button type="button" id="rank-page-next">

                Berikutnya →

            </button>

        </nav>

    </section>

</div>


{{-- MODAL PROFIL PEMAIN COMPACT --}}

@include('players._profile-modal')


@endsection


@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

    const $ = id => document.getElementById(id);

    const input = $('rank-live-input');

    const list = $('rank-player-list');

    if (!input || !list) return;


    /* ==================================================
       ELEMEN RANKING
    ================================================== */

    const rows = Array.from(
        list.querySelectorAll('.player-row')
    );

    const tabs = Array.from(
        document.querySelectorAll(
            '.ranking-tabs--players [data-rank-tab]'
        )
    );

    const count = $('rank-result-count');

    const categoryTitle = $('rank-category-title');

    const empty = $('rank-live-empty');

    const emptyDescription = $('rank-empty-description');

    const pagination = $('rank-live-pagination');

    const prev = $('rank-page-prev');

    const next = $('rank-page-next');

    const pageInfo = $('rank-page-info');


    /* ==================================================
       CUSTOM DROPDOWN MUSIM
    ================================================== */

    const seasonDropdown = $('rank-season-dropdown');

    const seasonTrigger = $('rank-season-trigger');

    const seasonOptions = Array.from(
        document.querySelectorAll(
            '[data-season-option]'
        )
    );

    const noChampionNotes = Array.from(
        document.querySelectorAll(
            '[data-season-no-champion]'
        )
    );

    const isArchived = @json($isArchived);

    const initialGender = @json($selectedGender);


    /* ==================================================
       STATE
    ================================================== */

    const pageSize = 20;

    let currentPage = 1;

    let activeGender = initialGender;


    /* ==================================================
       PERBARUI LINK MUSIM SESUAI GENDER
    ================================================== */

    function updateSeasonLinks() {

        seasonOptions.forEach(option => {

            const url = new URL(
                option.href,
                window.location.href
            );

            url.searchParams.set(
                'gender',
                activeGender
            );

            option.href = url.toString();

        });

    }


    /* ==================================================
       TUTUP DROPDOWN
    ================================================== */

    function closeSeasonDropdown(restoreFocus = false) {

        if (!seasonDropdown) return;

        seasonDropdown.open = false;

        if (restoreFocus) {

            seasonTrigger?.focus();

        }

    }


    /* ==================================================
       KLIK PILIHAN MUSIM
    ================================================== */

    seasonOptions.forEach(option => {

        option.addEventListener('click', function (event) {

            /*
             * Jika memilih musim yang sama,
             * tidak perlu reload halaman.
             */

            if (
                option.classList.contains('is-selected')
                && !event.ctrlKey
                && !event.metaKey
                && !event.shiftKey
                && !event.altKey
            ) {

                event.preventDefault();

                closeSeasonDropdown(true);

            }

            /*
             * Jika memilih musim berbeda,
             * browser otomatis mengikuti link.
             *
             * Tidak diperlukan tombol Tampilkan.
             */

        });

    });


    /* ==================================================
       TUTUP SAAT KLIK DI LUAR
    ================================================== */

    document.addEventListener('click', function (event) {

        if (
            seasonDropdown?.open
            && !seasonDropdown.contains(event.target)
        ) {

            closeSeasonDropdown();

        }

    });


    /* ==================================================
       NAVIGASI KEYBOARD DROPDOWN
    ================================================== */

    seasonDropdown?.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape'
                && seasonDropdown.open
            ) {

                event.preventDefault();

                event.stopPropagation();

                closeSeasonDropdown(true);

                return;

            }


            if (
                event.key !== 'ArrowDown'
                && event.key !== 'ArrowUp'
            ) {

                return;

            }


            if (!seasonOptions.length) return;

            event.preventDefault();


            if (!seasonDropdown.open) {

                seasonDropdown.open = true;

                const selected = seasonOptions.find(
                    option =>
                        option.classList.contains('is-selected')
                );

                (selected || seasonOptions[0]).focus();

                return;

            }


            const currentIndex = seasonOptions.indexOf(
                document.activeElement
            );

            let nextIndex;


            if (currentIndex === -1) {

                nextIndex = event.key === 'ArrowDown'

                    ? 0

                    : seasonOptions.length - 1;

            } else {

                const direction =
                    event.key === 'ArrowDown' ? 1 : -1;

                nextIndex = (
                    currentIndex
                    + direction
                    + seasonOptions.length
                ) % seasonOptions.length;

            }

            seasonOptions[nextIndex]?.focus();

        }
    );


    /* ==================================================
       NORMALISASI PENCARIAN
    ================================================== */

    function normalize(value) {

        return String(value)
            .normalize('NFKC')
            .toLocaleLowerCase('id-ID')
            .trim();

    }


    /* ==================================================
       FILTER PEMAIN
    ================================================== */

    function getFilteredRows() {

        const keyword = normalize(input.value);

        return rows.filter(row => {

            const correctGender =
                row.dataset.playerGender === activeGender;

            const correctName = normalize(
                row.dataset.playerName
            ).includes(keyword);

            return correctGender && correctName;

        });

    }


    /* ==================================================
       RENDER RANKING
    ================================================== */

    function render() {

        const filtered = getFilteredRows();

        const totalPages = Math.max(
            1,
            Math.ceil(filtered.length / pageSize)
        );

        currentPage = Math.min(
            currentPage,
            totalPages
        );

        const start =
            (currentPage - 1) * pageSize;

        const visible = new Set(
            filtered.slice(
                start,
                start + pageSize
            )
        );


        rows.forEach(row => {

            row.hidden = !visible.has(row);

        });


        count.textContent =
            filtered.length + ' pemain';


        noChampionNotes.forEach(note => {

            note.hidden =
                note.dataset.seasonNoChampion !== activeGender;

        });


        const hasPlayers = filtered.length > 0;

        empty.hidden = hasPlayers;


        if (!hasPlayers) {

            const isSearching =
                input.value.trim() !== '';

            empty.querySelector('strong').textContent =

                isSearching

                    ? 'Pemain tidak ditemukan.'

                    : activeGender === 'L'

                        ? 'Belum ada pemain putra.'

                        : 'Belum ada pemain putri.';


            emptyDescription.textContent =

                isSearching

                    ? 'Coba gunakan nama lain.'

                    : isArchived

                        ? 'Tidak terdapat data ranking pada kategori musim ini.'

                        : 'Daftar pemain akan tampil di sini.';

        }


        pagination.hidden =
            filtered.length <= pageSize;

        pageInfo.textContent =
            currentPage + ' / ' + totalPages;

        prev.disabled =
            currentPage === 1;

        next.disabled =
            currentPage === totalPages;

    }


    /* ==================================================
       AKTIFKAN TAB GENDER
    ================================================== */

    function activateTab(gender) {

        if (!['L', 'P'].includes(gender)) return;

        activeGender = gender;

        currentPage = 1;

        input.value = '';


        /*
         * Pertahankan gender ketika pengguna
         * berpindah ke musim lainnya.
         */

        updateSeasonLinks();

        closeSeasonDropdown();


        const isMen = gender === 'L';

        input.placeholder = isMen

            ? 'Cari pemain putra...'

            : 'Cari pemain putri...';


        categoryTitle.textContent = isMen

            ? 'Ranking Putra'

            : 'Ranking Putri';


        tabs.forEach(tab => {

            const active =
                tab.dataset.rankTab === gender;

            tab.classList.toggle(
                'is-active',
                active
            );

            tab.setAttribute(
                'aria-selected',
                String(active)
            );

            tab.tabIndex = active ? 0 : -1;


            if (active) {

                list.setAttribute(
                    'aria-labelledby',
                    tab.id
                );

            }

        });


        render();

    }


    /* ==================================================
       EVENT KLIK TAB
    ================================================== */

    tabs.forEach(tab => {

        tab.addEventListener('click', function () {

            activateTab(tab.dataset.rankTab);

        });

    });


    /* ==================================================
       NAVIGASI TAB KEYBOARD
    ================================================== */

    const tabList = document.querySelector(
        '.ranking-tabs--players'
    );

    tabList?.addEventListener('keydown', function (event) {

        if (
            event.key !== 'ArrowLeft'
            && event.key !== 'ArrowRight'
        ) {

            return;

        }

        event.preventDefault();

        const nextGender =
            activeGender === 'L'
                ? 'P'
                : 'L';

        activateTab(nextGender);

        tabs.find(
            tab => tab.dataset.rankTab === nextGender
        )?.focus();

    });


    /* ==================================================
       EVENT PENCARIAN
    ================================================== */

    input.addEventListener('input', function () {

        currentPage = 1;

        render();

    });


    /* ==================================================
       EVENT PAGINATION
    ================================================== */

    prev.addEventListener('click', function () {

        if (currentPage > 1) {

            currentPage--;

            render();

        }

    });


    next.addEventListener('click', function () {

        currentPage++;

        render();

    });


    /* ==================================================
       TAMPILAN AWAL
    ================================================== */

    activateTab(initialGender);

});

</script>

@endpush