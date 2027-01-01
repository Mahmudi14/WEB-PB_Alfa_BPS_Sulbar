@extends('layouts.app')

@section('title', 'Beranda - PB Alfa BPS Sulbar')

@push('styles')

<link rel="stylesheet" href="{{ asset('assets/css/ranking-tabs.css') }}?v=1">

<link rel="stylesheet" href="{{ asset('assets/css/home-v3.css') }}?v=6">
<link rel="stylesheet" href="{{ asset('assets/css/home-champions.css') }}?v=4">

<script>
    // Hide the initial avatars before first paint; fall back to static content
    // when the deferred script is unavailable.
    document.documentElement.classList.add('pb-champ-pending');
    document.addEventListener('DOMContentLoaded', function () {
        document.documentElement.classList.remove('pb-champ-pending');
    }, { once: true });
</script>

<style>
    /*
    |--------------------------------------------------------------------------
    | PODIUM PLAYER PROFILE TRIGGER
    |--------------------------------------------------------------------------
    |
    | Mempertahankan tampilan card podium existing.
    |
    */

    button.nova-podium__player[data-player-profile-url] {
        appearance: none;
        -webkit-appearance: none;
        font-family: inherit;
        text-align: center;
        cursor: pointer;
    }

    button.nova-podium__player[data-player-profile-url]:hover {
        border-color: #80BCE4;
    }

    button.nova-podium__player[data-player-profile-url]:hover strong {
        color: #1769AA;
    }

    button.nova-podium__player[data-player-profile-url]:focus-visible {
        outline: 2px solid #1769AA;
        outline-offset: 3px;
    }

    /* Informasi musim dan statistik kartu ranking Beranda saja. */
    .nova-ranking .nova-ranking__season {
        position: relative;
        z-index: 2;
        display: grid;
        justify-items: center;
        gap: 4px;
        margin: -12px auto 20px;
        text-align: center;
        line-height: 1.4;
    }

    .nova-ranking .nova-ranking__season strong {
        color: #1769AA;
        font-size: 15px;
        font-weight: 850;
        overflow-wrap: anywhere;
    }

    .nova-ranking .nova-ranking__season span,
    .nova-ranking .nova-ranking__season small {
        color: #567088;
        font-size: 11px;
        font-weight: 600;
    }

    .nova-ranking .nova-podium__player .nova-ranking__player-stat {
        color: #567088;
        font-weight: 600;
        font-size: 10px;
        line-height: 1.35;
        font-variant-numeric: tabular-nums;
    }

    /* Popup pengumuman hanya pada Beranda. Native dialog berada di top layer. */
    .pb-home-announcement {
        box-sizing: border-box;
        width: min(560px, calc(100% - 32px));
        max-width: none;
        max-height: calc(100vh - 32px);
        max-height: calc(100dvh - 32px);
        padding: 0;
        margin: auto;
        border: 1px solid #47627d;
        border-radius: 16px;
        background: #102d49;
        color: #fff;
        box-shadow: 0 24px 80px #07192f80;
        overflow: auto;
        overscroll-behavior: contain;
    }

    .pb-home-announcement:not([open]) {
        display: none;
    }

    .pb-home-announcement::backdrop {
        background: rgba(5, 18, 34, .76);
        backdrop-filter: blur(3px);
    }

    html:has(.pb-home-announcement[open]) {
        overflow: hidden;
    }

    .pb-home-announcement__bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 12px 8px 16px;
    }

    .pb-home-announcement__title {
        margin: 0;
        line-height: 1.4;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .08em;
        color: #fff;
    }

    .pb-home-announcement__close {
        display: grid;
        place-items: center;
        flex: 0 0 36px;
        width: 36px;
        height: 36px;
        padding: 0;
        border: 1px solid #ffffff45;
        border-radius: 9px;
        color: #fff;
        background: #ffffff12;
        cursor: pointer;
    }

    .pb-home-announcement__close:hover {
        background: #ffffff25;
    }

    .pb-home-announcement__close:focus-visible {
        outline: 2px solid #f3a13a;
        outline-offset: 2px;
    }

    .pb-home-announcement__image {
        display: block;
        width: 100%;
        height: auto;
        max-height: calc(100vh - 92px);
        max-height: calc(100dvh - 92px);
        object-fit: contain;
        background: #102d49;
    }

    @media (max-width: 480px) {
        .pb-home-announcement {
            width: calc(100% - 24px);
            border-radius: 12px;
        }
    }
</style>

@endpush


@section('content')

<div class="nova-home">

    {{-- Ikon kok SVG yang dipakai berulang --}}

    <svg class="nova-svg-defs" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">

        <defs>

            <symbol id="nova-shuttle" viewBox="0 0 80 110">

                <path d="M31 83 7 19Q3 8 16 12L38 77Z" fill="#C9E8FC" stroke="white" stroke-width="2" />

                <path d="M38 81 25 10Q25 2 36 9L44 77Z" fill="#E9F8FF" stroke="white" stroke-width="2" />

                <path d="M45 81 43 7Q48 0 54 10L52 79Z" fill="white" stroke="white" stroke-width="2" />

                <path d="M52 84 66 17Q75 11 76 24L59 86Z" fill="#C9E8FC" stroke="white" stroke-width="2" />

                <path d="M31 78Q46 71 60 79L56 91Q45 97 35 90Z" fill="#F4F9FF" />

                <path d="M35 90Q46 97 56 91L54 101Q46 109 39 101Z" fill="#F39222" />

                <path d="M20 37Q45 27 68 41M27 58Q45 51 63 61" stroke="#80BCE4" stroke-width="1.4" />

            </symbol>

        </defs>

    </svg>


    {{-- HERO --}}

    <section class="nova-hero">

        <div class="nova-hero__mesh" aria-hidden="true">
        </div>


        <div class="nova-hero__copy">

            <span class="nova-eyebrow nova-eyebrow--glass">

                <span class="nova-live-dot"></span>

                PB ALFA · BPS SULAWESI BARAT

            </span>


            <h1>

                SATU<br>

                <span class="nova-hero__outline">
                    LAPANGAN.
                </span><br>

                <span class="nova-hero__accent">
                    SEJUTA CERITA.
                </span>

            </h1>


            <p>

                Bukan sekadar mengejar kemenangan.
                Setiap reli membawa semangat, sportivitas,
                dan kebersamaan yang tak terlupakan.

            </p>


            <div class="nova-hero__actions">

                <a class="nova-btn nova-btn--orange" href="#ranking">

                    Jelajahi Ranking

                    <span aria-hidden="true">
                        ↗
                    </span>

                </a>


                <a class="nova-btn nova-btn--glass" href="{{ route('matches.index') }}">

                    Lihat Pertandingan

                    <span aria-hidden="true">
                        →
                    </span>

                </a>

            </div>


            <div class="nova-hero__keywords">

                <span>PLAY HARD</span>

                <i></i>

                <span>STAY SOLID</span>

                <i></i>

                <span>GROW TOGETHER</span>

            </div>

        </div>


        {{-- PODIUM JUARA RESMI MUSIM TERAKHIR --}}
        <div class="nova-hero__scene pb-champ-stage" data-champ-hero>
            <div class="pb-champ-stage__top">
                <span>PB ALFA / SEASON AWARDS</span>
            </div>
            <div class="pb-champ-stage__heading">
                <span class="pb-champ-stage__eyebrow">THE CHAMPIONS STAGE</span>
                <h2>CHAMPIONS<span>.</span></h2>
                <p class="pb-champ-stage__season">{{ $champions['season']?->name ?? 'Menanti Juara Musim' }}</p>
            </div>
            @php
            $heroGenders = collect(['L' => 'Putra', 'P' => 'Putri'])->filter(fn ($label, $g) =>
            $champions['podium']->contains('gender', $g));
            $firstHeroGender = $heroGenders->keys()->first();
            @endphp
            @if($heroGenders->isNotEmpty())
            <div class="pb-champ-stage__categories" aria-label="Kategori juara musim">
                @foreach($heroGenders as $g => $label)
                <button type="button" data-champ-gender="{{ $g }}"
                    aria-pressed="{{ $g === $firstHeroGender ? 'true' : 'false' }}">{{ $label }}</button>
                @endforeach
            </div>
            @foreach($heroGenders as $g => $label)
            <div class="pb-champ-stage__podium" data-champ-panel="{{ $g }}"
                aria-label="Juara {{ $label }} {{ $champions['season']->name }}" @if($g !==$firstHeroGender) hidden
                @endif>
                @foreach([2, 1, 3] as $position)
                @php
                $champion = $champions['podium']->first(fn ($c) => $c['gender'] === $g && $c['rank'] === $position);
                @endphp
                <div class="pb-champ-lane pb-champ-rank--{{ $position }}">
                    @if($champion)
                    <button type="button" class="pb-champ-lane__identity" data-champ-reveal="{{ $position }}"
                        data-player-profile-url="{{ route('players.profile.show', ['player' => $champion['player_id']]) }}"
                        data-player-profile-name="{{ $champion['name'] }}" aria-haspopup="dialog"
                        aria-label="Lihat profil {{ $champion['name'] }}, juara {{ $position }}, {{ $label }}, {{ $champion['points'] }} poin">
                        @if($position === 1)
                        <svg class="pb-champ-crown" viewBox="0 0 32 20" fill="currentColor" aria-hidden="true">
                            <path d="M1 3l8 6 7-8 7 8 8-6-4 15H5Z" />
                            <path d="M5 19h22v1H5z" />
                        </svg>
                        @endif
                        <span class="pb-champ-avatar" aria-hidden="true">
                            <span>{{ $champion['initials'] }}</span>
                            @if($champion['photo_url'])<img src="{{ $champion['photo_url'] }}" alt=""
                                decoding="async">@endif
                        </span>
                        <strong title="{{ $champion['name'] }}">{{ $champion['name'] }}</strong>
                        <span class="pb-champ-lane__points">{{ number_format($champion['points'], 0, ',', '.') }}
                            <small>POIN</small></span>
                    </button>
                    @else
                    <div class="pb-champ-lane__empty">Belum ada juara</div>
                    @endif
                    <div class="pb-champ-lane__block" aria-hidden="true"><span>{{ $position
                            }}</span><small>JUARA</small></div>
                </div>
                @endforeach
            </div>
            @endforeach
            <div class="pb-champ-stage__footer">
                <span>PLAY HARD · STAY SOLID</span>
            </div>
            @else
            <div class="pb-champ-stage__empty">
                <svg viewBox="0 0 80 64" fill="none" aria-hidden="true">
                    <path
                        d="M25 5h30v19c0 12-6 18-15 18s-15-6-15-18V5ZM25 11H12v9c0 9 6 13 15 13M55 11h13v9c0 9-6 13-15 13M40 42v13M25 58h30"
                        stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <strong>{{ $champions['season'] ? 'Belum ada juara resmi' : 'Podium menanti para juara' }}</strong>
                <p>{{ $champions['season'] ? 'Belum ada prestasi juara yang tercatat untuk musim ini.' : 'Juara akan
                    tampil setelah musim pertama resmi berakhir.' }}</p>
            </div>
            @endif
        </div>
        <span class="nova-hero__corner" aria-hidden="true">01 / CHAMPIONS STAGE</span>

    </section>


    {{-- TENTANG KAMI --}}

    <section class="nova-about" id="tentang">

        <span class="nova-section-number" aria-hidden="true">

            01

        </span>


        <svg class="nova-float-shuttle nova-float-shuttle--about" aria-hidden="true" viewBox="0 0 80 110">

            <use href="#nova-shuttle"></use>

        </svg>


        <div class="nova-about__intro">

            <span class="nova-eyebrow nova-eyebrow--light">

                THE SPIRIT OF PB ALFA

            </span>


            <h2>

                LEBIH DARI<br>

                <em>SEKADAR MAIN.</em>

            </h2>


            <span class="nova-about__rule"></span>

        </div>


        <div class="nova-about__body">

            <h3>

                {{ $siteSettings?->about_title
                ?? 'Tentang Kami' }}

            </h3>


            <p>

                {{ $siteSettings?->about_text
                ?? 'Informasi klub belum tersedia.' }}

            </p>


            <div class="nova-about__values">

                <div>

                    <span class="nova-about__value-symbol nova-blue">

                        01

                    </span>

                    <strong>Sportivitas</strong>

                </div>


                <div>

                    <span class="nova-about__value-symbol nova-green">

                        02

                    </span>

                    <strong>Kebersamaan</strong>

                </div>


                <div>

                    <span class="nova-about__value-symbol nova-orange">

                        03

                    </span>

                    <strong>Semangat</strong>

                </div>

            </div>

        </div>

    </section>


    {{-- PODIUM RANKING --}}

    <section class="nova-ranking" id="ranking">

        <span class="nova-section-number" aria-hidden="true">

            02

        </span>


        <svg class="nova-float-shuttle nova-float-shuttle--ranking" aria-hidden="true" viewBox="0 0 80 110">

            <use href="#nova-shuttle"></use>

        </svg>


        <div class="nova-heading nova-heading--center">

            <span class="nova-eyebrow nova-eyebrow--green">

                LEADERBOARD · PB ALFA

            </span>


            <h2>

                HALL OF <span>CHAMPIONS.</span>

            </h2>


            <p>

                Setiap pertandingan membentuk cerita.
                Setiap poin menentukan posisi.

            </p>

        </div>


        {{-- INFORMASI MUSIM RANKING --}}
        @php
        $homeRankingSeason = $rankingPage['selectedSeason'];
        @endphp
        <div class="nova-ranking__season">
            @if($homeRankingSeason)
            <strong>{{ $homeRankingSeason->name }}</strong>

            @else
            <strong>Belum ada musim</strong>
            @endif
        </div>

        {{-- PILIHAN KATEGORI PODIUM --}}

        <div class="ranking-tabs ranking-tabs--home" role="tablist" aria-label="Kategori podium ranking">


            {{-- PUTRA --}}

            <button type="button" class="ranking-tabs__button is-active" id="home-rank-tab-L" data-home-rank-tab="L"
                role="tab" aria-controls="home-podium-L" aria-selected="true" tabindex="0">

                <span>MEN</span>

                <small>PUTRA</small>

            </button>


            {{-- PUTRI --}}

            <button type="button" class="ranking-tabs__button" id="home-rank-tab-P" data-home-rank-tab="P" role="tab"
                aria-controls="home-podium-P" aria-selected="false" tabindex="-1">

                <span>WOMEN</span>

                <small>PUTRI</small>

            </button>

        </div>


        {{-- PODIUM PUTRA DAN PUTRI --}}

        @foreach(['L', 'P'] as $gender)

        <div class="nova-podium" id="home-podium-{{ $gender }}" data-home-rank-panel="{{ $gender }}" role="tabpanel"
            aria-labelledby="home-rank-tab-{{ $gender }}" tabindex="0" @if($gender==='P' ) hidden @endif>


            @foreach([2, 1, 3] as $position)

            @php

            $rankedPlayers = $topPlayers

            ->where('gender', $gender)

            ->where('rank_position', $position);

            @endphp


            <div class="nova-podium__lane nova-podium__lane--{{ $position }}">


                <div class="nova-podium__identity">


                    {{-- MEDALI PODIUM --}}

                    <div class="nova-podium__medal">

                        {{ $position === 1
                        ? '★'
                        : '◆' }}

                    </div>


                    {{-- LABEL PERINGKAT --}}

                    <span class="nova-podium__label">

                        RANK {{ $position }}

                    </span>


                    {{-- PLAYER CARD --}}

                    @forelse($rankedPlayers as $player)

                    <button type="button" class="nova-podium__player" data-player-profile-url="{{ route(
                                        'players.profile.show',
                                        ['player' => $player->id]
                                    ) }}" data-player-profile-name="{{ $player->name }}"
                        aria-label="Lihat profil {{ $player->name }}" aria-haspopup="dialog"
                        title="Lihat profil pemain">


                        <strong>

                            {{ $player->name }}

                        </strong>


                        <span>

                            {{ $player->total_score }}
                            POIN

                        </span>


                        @php
                        $homePlayed = (int) $player->played_count;
                        $homeWinRate = $homePlayed > 0
                        ? number_format((int) $player->wins * 100 / $homePlayed, 1, ',', '.') . '%'
                        : '—';
                        @endphp
                        <small class="nova-ranking__player-stat">Win Rate {{ $homeWinRate }}</small>
                        <small class="nova-ranking__player-stat">Total Laga {{ $homePlayed }}</small>

                    </button>

                    @empty


                    {{-- PODIUM KOSONG --}}

                    <div class="nova-podium__player nova-podium__player--empty">

                        <strong>

                            Belum ada

                        </strong>

                        <span>—</span>

                    </div>

                    @endforelse

                </div>


                {{-- BALOK PODIUM --}}

                <div class="nova-podium__block">

                    <span>

                        {{ $position }}

                    </span>

                </div>

            </div>

            @endforeach

        </div>

        @endforeach


        {{-- INFORMASI POIN RANKING --}}

        <div class="nova-ranking__bottom">

            <p>

                @php

                $rankingPoints =
                $rankingPage['rankingPoints'];

                @endphp


                <span>

                    {{ $rankingPoints['win'] > 0
                    ? '+' . $rankingPoints['win']
                    : $rankingPoints['win'] }}

                    Menang

                </span>


                <span>

                    {{ $rankingPoints['draw'] > 0
                    ? '+' . $rankingPoints['draw']
                    : $rankingPoints['draw'] }}

                    Seri

                </span>


                <span>

                    {{ $rankingPoints['loss'] > 0
                    ? '+' . $rankingPoints['loss']
                    : $rankingPoints['loss'] }}

                    Kalah

                </span>

            </p>


            <a href="{{ route('players.index') }}" class="nova-text-link">

                Lihat Semua Peringkat ↗

            </a>

        </div>

    </section>


    {{-- JUARA MUSIM DARI MASA KE MASA --}}
    <section class="pb-champ-legacy" id="champions-legacy" data-champ-legacy>
        <span class="nova-section-number" aria-hidden="true">03</span>
        <div class="nova-heading nova-heading--center">
            <span class="nova-eyebrow nova-eyebrow--light">PB ALFA · HALL OF FAME</span>
            <h2>CHAMPIONS <span>LEGACY.</span></h2>
            <p>Juara pertama Putra dan Putri dari masa ke masa.</p>
        </div>
        @if($champions['legacy']->isNotEmpty())
        <div class="pb-legacy-stage" data-legacy-stage aria-label="Koleksi juara musim">
            @foreach($champions['legacy'] as $champion)
            <button type="button" class="pb-legacy-card pb-champ-rank--{{ $champion['rank'] }}" data-legacy-card
                data-player-profile-url="{{ route('players.profile.show', ['player' => $champion['player_id']]) }}"
                data-player-profile-name="{{ $champion['name'] }}" aria-haspopup="dialog"
                aria-label="Lihat profil {{ $champion['name'] }}, juara {{ $champion['rank'] }} {{ $champion['gender'] === 'L' ? 'Putra' : 'Putri' }}, {{ $champion['season_name'] }}, {{ $champion['points'] }} poin">
                <span class="pb-legacy-card__season" title="{{ $champion['season_name'] }}">{{ $champion['season_name']
                    }}</span>
                <span class="pb-legacy-card__medal">{{ [1 => 'GOLD', 2 => 'SILVER', 3 => 'BRONZE'][$champion['rank']] }}
                    · {{ $champion['rank'] }}</span>
                <span class="pb-champ-avatar" aria-hidden="true">
                    <span>{{ $champion['initials'] }}</span>
                    @if($champion['photo_url'])<img src="{{ $champion['photo_url'] }}" alt="" loading="lazy"
                        decoding="async">@endif
                </span>
                <strong class="pb-legacy-card__name" title="{{ $champion['name'] }}">{{ $champion['name'] }}</strong>
                <span class="pb-legacy-card__rank">JUARA {{ $champion['rank'] }} · {{ $champion['gender'] === 'L' ?
                    'PUTRA' : 'PUTRI' }}</span>
                <span class="pb-legacy-card__points">{{ number_format($champion['points'], 0, ',', '.') }}<small>POIN
                        AKHIR</small></span>
                <span class="pb-legacy-card__brand">PB ALFA · SEASON AWARDS</span>
            </button>
            @endforeach
        </div>
        <div class="pb-legacy-controls" data-legacy-controls hidden>
            <button type="button" data-legacy-prev aria-label="Juara sebelumnya">‹</button>
            <span data-legacy-counter>1 / {{ $champions['legacy']->count() }}</span>
            <button type="button" data-legacy-next aria-label="Juara berikutnya">›</button>
        </div>
        @else
        <p class="pb-legacy-empty">Belum ada juara musim yang diarsipkan.</p>
        @endif
    </section>

    {{-- GALERI --}}

    <section class="nova-gallery">

        <span class="nova-section-number" aria-hidden="true">

            04

        </span>


        <svg class="nova-float-shuttle nova-float-shuttle--gallery" aria-hidden="true" viewBox="0 0 80 110">

            <use href="#nova-shuttle"></use>

        </svg>


        <div class="nova-heading">

            <span class="nova-eyebrow nova-eyebrow--light">

                CAPTURED MOMENTS

            </span>


            <h2>

                BEYOND <span>THE COURT.</span>

            </h2>


            <p>

                Momen latihan, pertandingan,
                dan kebersamaan PB Alfa.

            </p>

        </div>


        <div class="nova-gallery__grid">


            {{-- GAMBAR GALERI --}}

            @foreach($galleryImages as $image)

            <a class="nova-gallery__tile" href="{{ asset(
                        'storage/' . $image->image_path
                    ) }}" target="_blank" rel="noopener noreferrer" title="{{ $image->caption
                        ?: 'Galeri PB Alfa' }}">


                <img src="{{ asset(
                            'storage/' . $image->image_path
                        ) }}" alt="{{ $image->caption
                            ?: 'Kegiatan PB Alfa' }}" loading="lazy" decoding="async">


                <span class="nova-gallery__overlay">

                    {{ $image->caption
                    ?: 'PB Alfa Moments' }}

                    <span aria-hidden="true">

                        ↗

                    </span>

                </span>

            </a>

            @endforeach


            {{-- PLACEHOLDER GALERI --}}

            @for($i = $galleryImages->count(); $i < 6; $i++) <div class="nova-gallery__tile nova-gallery__tile--empty">

                <svg viewBox="0 0 80 110" aria-hidden="true">

                    <use href="#nova-shuttle"></use>

                </svg>


                <span>

                    Belum ada gambar

                </span>


                <small>

                    PB ALFA MOMENTS

                </small>

        </div>

        @endfor

</div>

</section>


{{-- PENUTUP / CTA --}}

<section class="nova-cta">

    <div>

        <span class="nova-eyebrow nova-eyebrow--light">

            READY FOR THE NEXT RALLY?

        </span>


        <h2>

            PERTANDINGAN BERIKUTNYA<br>

            <span>

                MENUNGGU CERITAMU.

            </span>

        </h2>

    </div>


    <a href="{{ route('matches.index') }}" class="nova-btn nova-btn--orange">

        Jelajahi Pertandingan ↗

    </a>

</section>

</div>


{{-- MODAL PROFIL PEMAIN --}}

@include('players._profile-modal')

{{-- PENGUMUMAN: hanya dirender pada Beranda saat aktif dan memiliki gambar. --}}
@if(($siteSettings?->announcement_enabled ?? false) && !empty($siteSettings?->announcement_image_path))
<dialog class="pb-home-announcement" data-home-announcement aria-labelledby="home-announcement-title">
    <div class="pb-home-announcement__bar">
        <h2 class="pb-home-announcement__title" id="home-announcement-title">PB ALFA</h2>
        <button class="pb-home-announcement__close" type="button" data-announcement-close aria-label="Tutup pengumuman"
            autofocus>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" aria-hidden="true">
                <path d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>
    <img class="pb-home-announcement__image" src="{{ asset('storage/' . $siteSettings->announcement_image_path) }}"
        alt="Gambar pengumuman PB Alfa" loading="eager">
</dialog>
<script>
    (() => {
        const dialog = document.querySelector('[data-home-announcement]');
        if (!dialog || typeof dialog.showModal !== 'function') return;
        const image = dialog.querySelector('img');
        const close = () => { if (dialog.open) dialog.close(); };
        dialog.querySelector('[data-announcement-close]').addEventListener('click', close);
        dialog.addEventListener('click', event => {
            if (event.target !== dialog) return;
            const rect = dialog.getBoundingClientRect();
            if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) close();
        });
        // Escape is handled natively by dialog. A missing image must not block the page.
        image.addEventListener('error', close, { once: true });
        if (image.complete && !image.naturalWidth) return;
        try { dialog.showModal(); } catch (error) { /* Keep the page usable. */ }
    })();
</script>
@endif


@endsection


@push('scripts')

<script src="{{ asset('assets/js/home-champions.js') }}?v=6" defer>
</script>


<script>
    document.addEventListener(
    'DOMContentLoaded',
    function () {


    /*
    |--------------------------------------------------------------------------
    | ELEMEN TAB PODIUM
    |--------------------------------------------------------------------------
    */

    const tabList = document.querySelector(
        '.ranking-tabs--home'
    );

    if (!tabList) return;


    const tabs = Array.from(

        tabList.querySelectorAll(
            '[data-home-rank-tab]'
        )

    );


    const panels = Array.from(

        document.querySelectorAll(
            '[data-home-rank-panel]'
        )

    );


    let activeGender = 'L';


    /*
    |--------------------------------------------------------------------------
    | AKTIFKAN TAB
    |--------------------------------------------------------------------------
    */

    function activateTab(gender) {

        if (!['L', 'P'].includes(gender)) {

            return;

        }


        activeGender = gender;


        tabs.forEach(function (tab) {

            const active =

                tab.dataset.homeRankTab === gender;


            tab.classList.toggle(

                'is-active',

                active

            );


            tab.setAttribute(

                'aria-selected',

                String(active)

            );


            tab.tabIndex = active ? 0 : -1;

        });


        panels.forEach(function (panel) {

            panel.hidden =

                panel.dataset.homeRankPanel !== gender;

        });

    }


    /*
    |--------------------------------------------------------------------------
    | EVENT KLIK TAB
    |--------------------------------------------------------------------------
    */

    tabs.forEach(function (tab) {

        tab.addEventListener(
            'click',
            function () {

                activateTab(

                    tab.dataset.homeRankTab

                );

            }
        );

    });


    /*
    |--------------------------------------------------------------------------
    | NAVIGASI KEYBOARD
    |--------------------------------------------------------------------------
    */

    tabList.addEventListener(
        'keydown',
        function (event) {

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


            const activeTab = tabs.find(

                tab =>

                    tab.dataset.homeRankTab

                        === nextGender

            );


            activeTab?.focus();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | TAMPILAN AWAL
    |--------------------------------------------------------------------------
    */

    activateTab('L');

});

</script>

@endpush