<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#0A2342">

    {{-- PWA PB Alfa --}}

    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">


    {{-- FAVICON --}}

    @php
    $faviconLogo = ($siteSettings ?? null)?->logo_path;
    @endphp

    <link rel="icon" href="{{ $faviconLogo
        ? asset('storage/' . $faviconLogo)
        : asset('icons/icon-512.png') }}">

    <link rel="apple-touch-icon" href="{{ $faviconLogo
        ? asset('storage/' . $faviconLogo)
        : asset('icons/icon-192.png') }}">


    <meta name="description"
        content="Website PB Alfa BPS Sulawesi Barat: ranking pemain, pertandingan, kas, dan kegiatan klub.">

    <title>@yield('title', 'PB Alfa BPS Sulbar')</title>


    {{-- FONT --}}

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">


    {{-- GLOBAL CSS --}}

    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v=8">

    <link rel="stylesheet" href="{{ asset('assets/css/home-v3.css') }}?v=5">

    @stack('styles')

    {{-- COMPACT MODULE HEADER --}}

    @if(request()->routeIs(
    'players.index',
    'matches.index',
    'tournaments.index',
    'cash.index'
    ))

    <link rel="stylesheet"
        href="{{ asset('assets/css/module-header.css') }}?v={{ filemtime(public_path('assets/css/module-header.css')) }}">

    @endif

    <link rel="stylesheet" href="{{ asset('assets/css/password-toggle.css') }}?v=1">


    {{-- ACCOUNT DROPDOWN CSS --}}

    <style>
        /* ==========================================
           ACCOUNT DROPDOWN
        ========================================== */

        .nova-account {
            position: relative;
            flex-shrink: 0;
            min-width: 0;
        }

        .nova-account__trigger {
            display: flex;
            align-items: center;
            gap: 9px;
            min-height: 44px;
            padding: 7px 10px;
            border: 1px solid rgba(255, 255, 255, .20);
            border-radius: 11px;
            background: rgba(255, 255, 255, .08);
            color: #FFFFFF;
            cursor: pointer;
            list-style: none;
            user-select: none;

            transition:
                background .18s ease,
                border-color .18s ease;
        }

        .nova-account__trigger::-webkit-details-marker {
            display: none;
        }

        .nova-account__trigger::marker {
            content: "";
        }

        .nova-account__trigger:hover,
        .nova-account[open] .nova-account__trigger {
            border-color: rgba(255, 255, 255, .38);
            background: rgba(255, 255, 255, .15);
        }

        .nova-account__trigger:focus-visible {
            outline: 2px solid #80BCE4;
            outline-offset: 3px;
        }


        /* ==========================================
           ICON PROFILE
        ========================================== */

        .nova-account__avatar {
            display: grid;
            place-items: center;
            flex: 0 0 32px;
            width: 32px;
            height: 32px;
            border: 1px solid rgba(255, 255, 255, .30);
            border-radius: 50%;
            background: #E3EFF9;
            color: #1769AA;
        }

        .nova-account__avatar svg {
            width: 19px;
            height: 19px;
        }


        /* ==========================================
           NAMA DAN ROLE
        ========================================== */

        .nova-account__identity {
            display: grid;
            gap: 3px;
            min-width: 0;
            max-width: 125px;
            text-align: left;
        }

        .nova-account__identity strong {
            display: block;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 800;
            line-height: 1.25;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .nova-account__identity small {
            display: block;
            color: #B3CCE2;
            font-size: 9px;
            font-weight: 650;
            line-height: 1.2;
        }


        /* ==========================================
           PANAH DROPDOWN
        ========================================== */

        .nova-account__arrow {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            color: #D5E5F2;
        }

        .nova-account__arrow svg {
            width: 14px;
            height: 14px;
            transition: transform .2s ease;
        }

        .nova-account[open] .nova-account__arrow svg {
            transform: rotate(180deg);
        }


        /* ==========================================
           PANEL DROPDOWN
        ========================================== */

        .nova-account__dropdown {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            z-index: 50;

            display: grid;
            gap: 4px;
            width: 255px;
            max-height: 75vh;
            padding: 7px;

            overflow-y: auto;
            overscroll-behavior: contain;

            border: 1px solid #D5E3EF;
            border-radius: 14px;
            background: #FFFFFF;

            box-shadow:
                0 15px 40px rgba(9, 37, 67, .18),
                0 3px 8px rgba(9, 37, 67, .06);

            animation: nova-account-enter .17s ease;
        }

        .nova-account:not([open]) .nova-account__dropdown {
            display: none;
        }

        @keyframes nova-account-enter {

            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        /* ==========================================
           HEADER IDENTITAS DALAM DROPDOWN
        ========================================== */

        .nova-account__profile {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
            padding: 12px 10px;
            margin-bottom: 3px;
            border: 1px solid #DCE9F3;
            border-radius: 10px;

            background:
                linear-gradient(135deg,
                    #F2F7FC,
                    #E7F1F9);
        }

        .nova-account__profile-avatar {
            display: grid;
            place-items: center;
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            border: 1px solid #C7DFF0;
            border-radius: 50%;
            background: #D5E7F5;
            color: #1769AA;
        }

        .nova-account__profile-avatar svg {
            width: 25px;
            height: 25px;
        }

        .nova-account__profile-text {
            display: grid;
            gap: 4px;
            min-width: 0;
        }

        .nova-account__profile-text strong {
            color: #173B5A;
            font-size: 13px;
            font-weight: 850;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .nova-account__profile-text small {
            color: #638098;
            font-size: 10px;
            font-weight: 650;
            line-height: 1.3;
        }


        /* ==========================================
           MENU ITEM
        ========================================== */

        .nova-account__item {
            display: flex;
            align-items: center;
            gap: 10px;

            width: 100%;
            min-height: 43px;
            padding: 7px 8px;

            border: 1px solid transparent;
            border-radius: 8px;

            background: transparent;
            color: #173B5A;

            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.4;
            text-align: left;
            text-decoration: none;
            cursor: pointer;

            transition:
                background .15s ease,
                border-color .15s ease,
                color .15s ease;
        }

        .nova-account__item:hover,
        .nova-account__item.is-active {
            border-color: #DCE9F3;
            background: #EDF5FB;
            color: #1769AA;
            text-decoration: none;
        }

        .nova-account__item:focus-visible {
            outline: 2px solid #1769AA;
            outline-offset: -2px;
        }

        .nova-account__item-icon {
            display: grid;
            place-items: center;
            flex: 0 0 33px;
            width: 33px;
            height: 33px;
            border-radius: 8px;
            background: #E8F2FA;
            color: #1769AA;
        }

        .nova-account__item-icon svg {
            width: 18px;
            height: 18px;
        }

        .nova-account__item-label {
            flex: 1;
            min-width: 0;
        }

        .nova-account__item-arrow {
            flex-shrink: 0;
            width: 14px;
            height: 14px;
            color: #8CA2B4;
        }


        /* ==========================================
           PEMBATAS MENU
        ========================================== */

        .nova-account__divider {
            height: 1px;
            margin: 3px 7px;
            background: #E2EAF1;
        }


        /* ==========================================
           LOGOUT
        ========================================== */

        .nova-account__logout-form {
            margin: 0;
        }

        .nova-account__item--logout {
            color: #C54B4B;
        }

        .nova-account__item--logout .nova-account__item-icon {
            background: #FDECEC;
            color: #C54B4B;
        }

        .nova-account__item--logout:hover {
            border-color: #F3D7D7;
            background: #FFF1F1;
            color: #B43E3E;
        }

        .nova-account__item--logout:disabled {
            opacity: .55;
            cursor: wait;
        }


        /* ==========================================
           RESPONSIVE TABLET DAN MOBILE
        ========================================== */

        @media (max-width: 1099px) {

            .nova-header__bar--signed-in {
                gap: 9px;
            }

            .nova-header__bar--signed-in .nova-brand {
                min-width: 0;
                flex-shrink: 1;
            }

            .nova-header__bar--signed-in .nav-toggle {
                margin-left: auto;
                flex-shrink: 0;
            }

            .nova-account {
                position: static;
            }

            .nova-account__identity {
                display: none;
            }

            .nova-account__trigger {
                gap: 5px;
                padding: 6px 8px;
            }

            .nova-account__dropdown {
                top: calc(100% + 9px);
                right: 0;
                width: 255px;
                max-width: 100%;
            }

        }


        /* ==========================================
           HP
        ========================================== */

        @media (max-width: 520px) {

            .nova-header__bar--signed-in {
                gap: 7px;
                padding: 9px 10px;
            }

            .nova-header__bar--signed-in .nova-brand {
                gap: 7px;
            }

            .nova-header__bar--signed-in .nova-brand__logo {
                width: 37px;
                height: 37px;
                flex: 0 0 37px;
                border-radius: 11px;
            }

            .nova-header__bar--signed-in .nova-brand__text {
                min-width: 0;
            }

            .nova-header__bar--signed-in .nova-brand__text strong {
                font-size: 13px;
            }

            .nova-header__bar--signed-in .nova-brand__text small {
                font-size: 7px;
                letter-spacing: .045em;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .nova-header__bar--signed-in .nav-toggle {
                min-height: 38px;
                gap: 5px;
                padding: 7px 9px;
                font-size: 10px;
                border-radius: 9px;
            }

            .nova-account__trigger {
                min-height: 38px;
                gap: 4px;
                padding: 5px 7px;
                border-radius: 9px;
            }

            .nova-account__avatar {
                width: 25px;
                height: 25px;
                flex-basis: 25px;
            }

            .nova-account__avatar svg {
                width: 16px;
                height: 16px;
            }

            .nova-account__arrow svg {
                width: 11px;
                height: 11px;
            }

            .nova-account__dropdown {
                top: calc(100% + 7px);
                width: 235px;
                padding: 6px;
                border-radius: 12px;
            }

            .nova-account__profile {
                padding: 10px;
            }

            .nova-account__profile-avatar {
                width: 37px;
                height: 37px;
                flex-basis: 37px;
            }

            .nova-account__profile-avatar svg {
                width: 22px;
                height: 22px;
            }

            .nova-account__item {
                font-size: 11px;
            }

        }


        @media (max-width: 340px) {

            .nova-header__bar--signed-in .nova-brand__text small {
                letter-spacing: 0;
            }

            .nova-header__bar--signed-in .nav-toggle {
                padding: 7px;
            }

            .nova-account__trigger {
                padding: 5px;
            }

        }


        @media (prefers-reduced-motion: reduce) {

            .nova-account *,
            .nova-account__dropdown {
                animation: none !important;
                transition: none !important;
            }

        }

        /* ==========================================
   DESKTOP NAVIGATION ALIGNMENT
========================================== */

        @media (min-width: 1100px) {

            .nova-header__bar--signed-in {
                justify-content: flex-start;
                gap: 12px;
            }

            .nova-header__bar--signed-in .site-nav {
                margin-left: auto;
                flex: 0 0 auto;
                justify-content: flex-end;
            }

            .nova-header__bar--signed-in .nova-account {
                margin-left: 0;
                flex-shrink: 0;
            }

        }

        /* STICKY FOOTER — tetap mengikuti alur halaman */
        body.pb-public-layout {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-height: 100dvh;
        }

        .pb-public-layout>.nova-header,
        .pb-public-layout>.nova-footer {
            flex: 0 0 auto;
        }

        .pb-public-layout>.site-main {
            flex: 1 0 auto;
            min-height: 0;
            min-width: 0;
        }
    </style>

</head>


<body class="pb-public-layout">

    @php

    $branding = $siteSettings ?? null;

    $accountUser = auth()->user();

    $accountRoleLabel = match ($accountUser?->role) {
    'admin' => 'Administrator',
    'pengelola' => 'Pengelola',
    'pemain' => 'Pemain',
    default => 'Pengguna',
    };

    @endphp


    {{-- ==========================================
    HEADER / NAVBAR
    ========================================== --}}

    <header class="nova-header">

        <div class="nova-header__bar {{ $accountUser
            ? 'nova-header__bar--signed-in'
            : '' }}">


            {{-- BRAND / LOGO --}}

            <a href="{{ route('home') }}" class="nova-brand">

                <span class="nova-brand__logo">

                    @if($branding?->logo_path)

                    <img src="{{ asset('storage/' . $branding->logo_path) }}" alt="Logo PB Alfa" width="45" height="45">

                    @else

                    PB

                    @endif

                </span>

                <span class="nova-brand__text">

                    <strong>PB ALFA</strong>

                    <small>BPS SULAWESI BARAT</small>

                </span>

            </a>


            {{-- TOMBOL MENU MOBILE --}}

            <button type="button" class="nav-toggle" data-nav-toggle aria-expanded="false"
                aria-controls="site-navigation">

                <span aria-hidden="true">☰</span>

                Menu

            </button>


            {{-- NAVIGASI UTAMA --}}

            <nav id="site-navigation" class="site-nav" data-nav-links aria-label="Navigasi utama">


                {{-- BERANDA --}}

                <a href="{{ route('home') }}" class="nova-nav-link {{ request()->routeIs('home')
                        ? 'is-active'
                        : '' }}" @if(request()->routeIs('home'))
                    aria-current="page"
                    @endif>

                    Beranda

                </a>


                {{-- PEMAIN --}}

                <a href="{{ route('players.index') }}" class="nova-nav-link {{ request()->routeIs('players.*')
                        ? 'is-active'
                        : '' }}" @if(request()->routeIs('players.*'))
                    aria-current="page"
                    @endif>

                    Pemain

                </a>


                {{-- PERTANDINGAN --}}

                <a href="{{ route('matches.index') }}" class="nova-nav-link {{ request()->routeIs('matches.*')
                        ? 'is-active'
                        : '' }}" @if(request()->routeIs('matches.*'))
                    aria-current="page"
                    @endif>

                    Pertandingan

                </a>


                {{-- TURNAMEN --}}

                <a href="{{ route('tournaments.index') }}" class="nova-nav-link {{ request()->routeIs('tournaments.*')
                        ? 'is-active'
                        : '' }}" @if(request()->routeIs('tournaments.*'))
                    aria-current="page"
                    @endif>

                    Turnamen

                </a>


                {{-- KAS --}}

                <a href="{{ route('cash.index') }}" class="nova-nav-link {{ request()->routeIs('cash.*')
                        ? 'is-active'
                        : '' }}" @if(request()->routeIs('cash.*'))
                    aria-current="page"
                    @endif>

                    Kas

                </a>


                {{-- TOMBOL MASUK UNTUK PENGUNJUNG --}}

                @guest

                <a href="{{ route('login') }}" class="nova-nav-login">

                    Masuk ↗

                </a>

                @endguest

            </nav>


            {{-- ==========================================
            ACCOUNT DROPDOWN
            ========================================== --}}

            @auth

            <details class="nova-account" id="nova-account-dropdown">


                {{-- TOMBOL PEMBUKA DROPDOWN --}}

                <summary class="nova-account__trigger" id="nova-account-trigger"
                    aria-label="Menu akun {{ $accountUser->name }}" aria-controls="nova-account-menu">


                    {{-- ICON PROFIL --}}

                    <span class="nova-account__avatar" aria-hidden="true">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">

                            <circle cx="12" cy="8" r="4" />

                            <path d="M4 21v-2a8 8 0 0 1 16 0v2" />

                        </svg>

                    </span>


                    {{-- NAMA DAN ROLE DESKTOP --}}

                    <span class="nova-account__identity">

                        <strong>

                            {{ $accountUser->name }}

                        </strong>

                        <small>

                            {{ $accountRoleLabel }}

                        </small>

                    </span>


                    {{-- PANAH DROPDOWN --}}

                    <span class="nova-account__arrow" aria-hidden="true">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">

                            <path d="m6 9 6 6 6-6" />

                        </svg>

                    </span>

                </summary>


                {{-- PANEL DROPDOWN --}}

                <div class="nova-account__dropdown" id="nova-account-menu">


                    {{-- INFORMASI AKUN --}}

                    <div class="nova-account__profile">

                        <span class="nova-account__profile-avatar" aria-hidden="true">

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round">

                                <circle cx="12" cy="8" r="4" />

                                <path d="M4 21v-2a8 8 0 0 1 16 0v2" />

                            </svg>

                        </span>

                        <div class="nova-account__profile-text">

                            <strong>

                                {{ $accountUser->name }}

                            </strong>

                            <small>

                                {{ $accountRoleLabel }}

                            </small>

                        </div>

                    </div>


                    {{-- PANEL ADMIN --}}
                    {{-- HANYA UNTUK ADMIN --}}

                    @if($accountUser->isAdmin())

                    <a href="{{ route('admin.index') }}" class="nova-account__item {{ request()->routeIs('admin.*')
                                    && !request()->routeIs('admin.profile.*')
                                    ? 'is-active'
                                    : '' }}">

                        <span class="nova-account__item-icon" aria-hidden="true">

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round">

                                <rect x="3" y="3" width="7" height="7" rx="1.5" />

                                <rect x="14" y="3" width="7" height="7" rx="1.5" />

                                <rect x="3" y="14" width="7" height="7" rx="1.5" />

                                <rect x="14" y="14" width="7" height="7" rx="1.5" />

                            </svg>

                        </span>

                        <span class="nova-account__item-label">

                            Panel Admin

                        </span>

                        <svg class="nova-account__item-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                            <path d="m9 6 6 6-6 6" />

                        </svg>

                    </a>

                    @endif


                    {{-- PROFIL SAYA --}}

                    <a href="{{ $accountUser->isAdmin()
                                ? route('admin.profile.index')
                                : route('profile.index') }}" class="nova-account__item {{ request()->routeIs(
                                'profile.*',
                                'admin.profile.*'
                            ) ? 'is-active' : '' }}" @if(request()->routeIs(
                        'profile.*',
                        'admin.profile.*'
                        ))
                        aria-current="page"
                        @endif>

                        <span class="nova-account__item-icon" aria-hidden="true">

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round">

                                <circle cx="12" cy="8" r="4" />

                                <path d="M4 21v-2a8 8 0 0 1 16 0v2" />

                            </svg>

                        </span>

                        <span class="nova-account__item-label">

                            Profil Saya

                        </span>

                        <svg class="nova-account__item-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                            <path d="m9 6 6 6-6 6" />

                        </svg>

                    </a>


                    {{-- DIVIDER --}}

                    <div class="nova-account__divider" aria-hidden="true">
                    </div>


                    {{-- LOGOUT --}}

                    <form method="POST" action="{{ route('logout') }}" class="nova-account__logout-form"
                        data-single-submit>

                        @csrf

                        <button type="submit" class="nova-account__item nova-account__item--logout">

                            <span class="nova-account__item-icon" aria-hidden="true">

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">

                                    <path d="M10 17l5-5-5-5" />

                                    <path d="M15 12H3" />

                                    <path d="M13 3h5a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-5" />

                                </svg>

                            </span>

                            <span class="nova-account__item-label">

                                Keluar

                            </span>

                        </button>

                    </form>

                </div>

            </details>

            @endauth

        </div>

    </header>


    {{-- ==========================================
    MAIN CONTENT
    ========================================== --}}

    <main class="site-main">

        @if(session('success'))

        <div class="alert-success" role="status">

            {{ session('success') }}

        </div>

        @endif


        @if(session('error'))

        <div class="alert-error" role="alert">

            {{ session('error') }}

        </div>

        @endif


        @yield('content')

    </main>


    {{-- ==========================================
    POPUP GLOBAL
    ========================================== --}}

    <dialog id="pb-dialog" class="pb-dialog" aria-labelledby="pb-dialog-title" aria-describedby="pb-dialog-message">

        <div class="pb-dialog__content">

            <div class="pb-dialog__icon" aria-hidden="true">

                <span id="pb-dialog-symbol">!</span>

            </div>

            <div class="pb-dialog__heading">

                <h2 id="pb-dialog-title">

                    Konfirmasi

                </h2>

                <p id="pb-dialog-message"></p>

            </div>

            <ul id="pb-dialog-errors" hidden></ul>

            <div class="pb-dialog__actions">

                <button type="button" id="pb-dialog-cancel" class="pb-dialog__cancel">

                    Batal

                </button>

                <button type="button" id="pb-dialog-ok" class="pb-dialog__ok">

                    Mengerti

                </button>

            </div>

        </div>

    </dialog>


    {{-- ==========================================
    PESAN VALIDASI LARAVEL
    ========================================== --}}

    @if($errors->any() || session('error'))

    <div id="pb-dialog-server-errors" hidden>

        @if(session('error'))

        <p data-pb-error>

            {{ session('error') }}

        </p>

        @endif

        @foreach($errors->all() as $message)

        <p data-pb-error>

            {{ $message }}

        </p>

        @endforeach

    </div>

    @endif


    {{-- ==========================================
    FOOTER
    ========================================== --}}

    <footer class="nova-footer">

        <strong>

            PB ALFA · BPS SULAWESI BARAT

        </strong>

        <div>

            Bersama di Lapangan, Solid dalam Kebersamaan.

        </div>

        <small>

            &copy; {{ date('Y') }} PB Alfa.

            All Rights Reserved.

        </small>

    </footer>


    {{-- GLOBAL JAVASCRIPT --}}

    <script src="{{ asset('assets/js/site.js') }}?v=8" defer>
    </script>

    <script src="{{ asset('assets/js/password-toggle.js') }}?v=1" defer>
    </script>


    {{-- ==========================================
    ACCOUNT DROPDOWN JAVASCRIPT
    ========================================== --}}

    @auth

    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function () {

                'use strict';

                const account = document.getElementById(
                    'nova-account-dropdown'
                );

                const trigger = document.getElementById(
                    'nova-account-trigger'
                );

                const navigation = document.querySelector(
                    '[data-nav-links]'
                );

                const navToggle = document.querySelector(
                    '[data-nav-toggle]'
                );

                if (!account || !trigger) return;


                /* ==========================================
                   TUTUP ACCOUNT DROPDOWN
                ========================================== */

                function closeAccount(
                    restoreFocus = false
                ) {

                    account.open = false;

                    if (restoreFocus) {

                        trigger.focus({
                            preventScroll: true
                        });

                    }

                }


                /* ==========================================
                   TUTUP NAVIGASI MOBILE
                ========================================== */

                function closeNavigation() {

                    navigation?.classList.remove(
                        'is-open'
                    );

                    navToggle?.setAttribute(
                        'aria-expanded',
                        'false'
                    );

                }


                /* ==========================================
                   ACCOUNT DIBUKA
                ========================================== */

                account.addEventListener(
                    'toggle',
                    function () {

                        if (account.open) {

                            closeNavigation();

                        }

                    }
                );


                /* ==========================================
                   MENU MOBILE DIBUKA
                ========================================== */

                navToggle?.addEventListener(
                    'click',
                    function () {

                        closeAccount();

                    }
                );


                /* ==========================================
                   KLIK DI LUAR DROPDOWN
                ========================================== */

                document.addEventListener(
                    'click',
                    function (event) {

                        if (
                            account.open
                            && !account.contains(event.target)
                        ) {

                            closeAccount();

                        }

                    }
                );


                /* ==========================================
                   TUTUP SAAT FOKUS KELUAR
                ========================================== */

                account.addEventListener(
                    'focusout',
                    function (event) {

                        if (
                            account.open
                            && event.relatedTarget
                            && !account.contains(
                                event.relatedTarget
                            )
                        ) {

                            closeAccount();

                        }

                    }
                );


                /* ==========================================
                   TOMBOL ESCAPE
                ========================================== */

                document.addEventListener(
                    'keydown',
                    function (event) {

                        if (
                            event.key === 'Escape'
                            && account.open
                        ) {

                            event.preventDefault();

                            closeAccount(true);

                        }

                    }
                );


                /* ==========================================
                   PILIH MENU DROPDOWN
                ========================================== */

                account.querySelectorAll('a').forEach(
                    function (link) {

                        link.addEventListener(
                            'click',
                            function () {

                                closeAccount();

                            }
                        );

                    }
                );


                /* ==========================================
                   RESET SAAT KEMBALI KE HALAMAN
                ========================================== */

                window.addEventListener(
                    'pageshow',
                    function (event) {

                        if (event.persisted) {

                            closeAccount();

                            closeNavigation();

                        }

                    }
                );

            }
        );

    </script>

    @endauth


    @stack('scripts')

</body>

</html>