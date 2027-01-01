@once

<dialog id="player-profile-dialog" class="pp-dialog" aria-labelledby="pp-dialog-title">

    {{-- HEADER MODAL --}}

    <header class="pp-header">

        <span id="pp-dialog-title">
            PB ALFA / PLAYER PROFILE
        </span>

        <button type="button" class="pp-close" data-profile-close aria-label="Tutup profil" autofocus>

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                aria-hidden="true">

                <path d="M6 6l12 12M18 6L6 18" />

            </svg>

        </button>

    </header>


    {{-- LOADING / ERROR --}}

    <div id="pp-status" class="pp-status" role="status" aria-live="polite">

        Memuat profil pemain...

    </div>


    {{-- CONTENT --}}

    <div id="pp-content" hidden>

        <div class="pp-overview">


            {{-- KOLOM KIRI: IDENTITAS --}}

            <section class="pp-identity">

                <div class="pp-avatar" id="pp-avatar" aria-hidden="true">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                        stroke-linejoin="round">

                        <circle cx="12" cy="8" r="4" />

                        <path d="M4 21v-2a8 8 0 0 1 16 0v2" />

                    </svg>

                </div>

                <h2 id="pp-title"></h2>

                <span class="pp-gender" id="pp-gender">
                </span>


                <div class="pp-score-group">

                    <strong class="pp-score" id="pp-score">

                        —

                    </strong>

                    <span>POIN</span>

                </div>


                <div class="pp-identity-divider"></div>


                <span class="pp-season" id="pp-season">
                </span>

                <strong class="pp-rank" id="pp-rank">
                </strong>

            </section>


            {{-- KOLOM KANAN: STATISTIK --}}

            <div class="pp-statistics">


                {{-- BARIS 1: MUSIM AKTIF --}}

                <section class="pp-stat-section">

                    <h3 id="pp-current-title">Statistik Musim Ini</h3>

                    <div class="pp-stat-grid" id="pp-current-stats">
                    </div>

                    <div class="pp-summary">

                        <span id="pp-current-total"></span>

                        <strong id="pp-current-rate"></strong>

                    </div>

                    <div class="pp-progress" id="pp-current-progress" aria-hidden="true">
                    </div>

                </section>


                {{-- BARIS 2: KESELURUHAN --}}

                <section class="pp-stat-section">

                    <h3>Statistik Keseluruhan</h3>

                    <div class="pp-stat-grid" id="pp-lifetime-stats">
                    </div>

                    <div class="pp-summary">

                        <span id="pp-lifetime-total"></span>

                        <strong id="pp-lifetime-rate"></strong>

                    </div>

                    <div class="pp-progress" id="pp-lifetime-progress" aria-hidden="true">
                    </div>

                </section>

            </div>

        </div>


        {{-- PRESTASI --}}

        <section class="pp-achievement-section">

            <div class="pp-section-heading">

                <h3>Prestasi & Penghargaan</h3>

                <span id="pp-achievement-count">
                    0 Prestasi
                </span>

            </div>

            <div class="pp-achievements" id="pp-achievements">
            </div>

        </section>


        {{-- RIWAYAT MUSIM --}}

        <details class="pp-history-details" id="pp-history-details">

            <summary>

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">

                    <path d="M3 12a9 9 0 1 0 3-6.7" />

                    <path d="M3 4v6h6M12 7v5l3 2" />

                </svg>

                <span>Riwayat Musim</span>

                <svg class="pp-history-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                    <path d="m6 9 6 6 6-6" />

                </svg>

            </summary>

            <div class="pp-table-wrap">

                <table class="pp-table">

                    <thead>
                        <tr>
                            <th>Musim</th>
                            <th>Rank</th>
                            <th>Poin</th>
                        </tr>
                    </thead>

                    <tbody id="pp-history"></tbody>

                </table>

            </div>

        </details>

    </div>

</dialog>


@push('styles')

<style>
    /* ==================================================
   PLAYER PROFILE TRIGGER
================================================== */

    button.player-row__name[data-player-profile-url] {
        appearance: none;
        background: transparent;
        border: 0;
        padding: 0;
        font-family: inherit;
        text-align: left;
        width: fit-content;
        max-width: 100%;
        cursor: pointer;
    }

    button.player-row__name[data-player-profile-url]:hover {
        color: #1769AA;
        text-decoration: underline;
    }

    button.player-avatar[data-player-profile-url] {
        padding: 0;
        cursor: pointer;
    }

    button[data-player-profile-url]:focus-visible {
        outline: 2px solid #1769AA;
        outline-offset: 3px;
    }


    /* ==================================================
   MODAL
================================================== */

    .pp-dialog {
        position: fixed;
        inset: 0;
        width: min(610px, calc(100% - 24px));
        max-width: 610px;
        max-height: 90vh;
        max-height: 90dvh;
        margin: auto;
        padding: 0;
        border: 1px solid #D5E1EA;
        border-radius: 18px;
        overflow-y: auto;
        overscroll-behavior: contain;
        background: #FFFFFF;
        color: #173B5A;
        font-family: inherit;
        box-shadow: 0 24px 80px rgba(9, 37, 67, .25);
    }

    .pp-dialog:not([open]) {
        display: none;
    }

    .pp-dialog::backdrop {
        background: rgba(9, 37, 67, .65);
        backdrop-filter: blur(4px);
    }

    .pp-dialog *,
    .pp-dialog *::before,
    .pp-dialog *::after {
        box-sizing: border-box;
    }

    .pp-dialog [hidden] {
        display: none !important;
    }


    /* ==================================================
   HEADER
================================================== */

    .pp-header {
        position: sticky;
        top: 0;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 16px;
        background: #103856;
        color: #A5DFB1;
        border-bottom: 1px solid rgba(255, 255, 255, .10);
    }

    .pp-header>span {
        font-size: 10px;
        font-weight: 850;
        letter-spacing: .1em;
    }

    .pp-close {
        display: grid;
        place-items: center;
        width: 29px;
        height: 29px;
        padding: 5px;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 8px;
        background: rgba(255, 255, 255, .08);
        color: #FFFFFF;
        cursor: pointer;
    }

    .pp-close:hover {
        background: rgba(255, 255, 255, .20);
    }

    .pp-close svg {
        width: 17px;
        height: 17px;
    }


    /* ==================================================
   LAYOUT DUA KOLOM
================================================== */

    .pp-overview {
        display: grid;
        grid-template-columns:
            minmax(0, .85fr) minmax(0, 1.35fr);
        align-items: stretch;
    }


    /* ==================================================
   KOLOM KIRI: IDENTITAS
================================================== */

    .pp-identity {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-width: 0;
        padding: 20px 14px;
        text-align: center;

        background:
            radial-gradient(circle at 0 0,
                rgba(104, 180, 73, .16),
                transparent 65%),
            linear-gradient(150deg, #103856, #092543);

        color: #FFFFFF;
    }

    .pp-avatar {
        display: grid;
        place-items: center;
        width: 66px;
        height: 66px;
        margin-bottom: 4px;
        border: 3px solid rgba(255, 255, 255, .5);
        border-radius: 50%;
        background: #EDF5FB;
        color: #1769AA;
    }

    .pp-avatar.is-female {
        background: #F7EEFA;
        color: #9762AA;
    }

    .pp-avatar svg {
        width: 34px;
        height: 34px;
    }

    .pp-identity h2 {
        margin: 0;
        max-width: 100%;
        color: #FFFFFF;
        font-size: 17px;
        font-weight: 850;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .pp-gender {
        color: #BCD1E2;
        font-size: 11px;
    }

    .pp-score-group {
        display: grid;
        justify-items: center;
        gap: 3px;
        max-width: 100%;
        margin: 7px 0;
    }

    .pp-score {
        color: #FFA93E;
        font-size: 34px;
        font-weight: 900;
        line-height: 1.1;
        letter-spacing: -.04em;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere;
        max-width: 100%;
    }

    .pp-score-group>span {
        color: #BCD1E2;
        font-size: 9px;
        font-weight: 750;
        letter-spacing: .15em;
    }

    .pp-identity-divider {
        width: 75%;
        height: 1px;
        margin: 3px 0;
        background: rgba(255, 255, 255, .15);
    }

    .pp-season {
        color: #BCD1E2;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .pp-rank {
        color: #FFFFFF;
        font-size: 12px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }


    /* ==================================================
   KOLOM KANAN: STATISTIK
================================================== */

    .pp-statistics {
        display: grid;
        grid-template-rows: auto auto;
        align-content: center;
        gap: 13px;
        min-width: 0;
        padding: 16px;
        background: #FFFFFF;
    }

    .pp-stat-section {
        display: grid;
        gap: 9px;
        min-width: 0;
    }

    .pp-stat-section+.pp-stat-section {
        padding-top: 13px;
        border-top: 1px solid #E2EAF1;
    }

    .pp-stat-section h3 {
        margin: 0;
        color: #173B5A;
        font-size: 13px;
        font-weight: 850;
        line-height: 1.3;
    }


    /* ==================================================
   CARD STATISTIK
================================================== */

    .pp-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 6px;
    }

    .pp-stat {
        display: grid;
        justify-items: center;
        align-content: center;
        gap: 4px;
        min-width: 0;
        padding: 9px 4px;
        border: 1px solid #E2EAF1;
        border-radius: 8px;
        background: #F4F8FC;
        text-align: center;
    }

    .pp-stat strong {
        max-width: 100%;
        font-size: 23px;
        line-height: 1.05;
        font-weight: 900;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere;
    }

    .pp-stat span {
        color: #74899B;
        font-size: 10px;
        font-weight: 700;
    }

    .pp-stat--win strong {
        color: #318A53;
    }

    .pp-stat--draw strong {
        color: #C58013;
    }

    .pp-stat--loss strong {
        color: #C54B4B;
    }


    /* ==================================================
   TOTAL LAGA DAN WIN RATE
================================================== */

    .pp-summary {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 4px;
        color: #74899B;
        font-size: 10px;
    }

    .pp-summary strong {
        color: #318A53;
        font-weight: 800;
    }

    .pp-progress {
        display: flex;
        height: 5px;
        border-radius: 10px;
        background: #E2EAF1;
        overflow: hidden;
    }

    .pp-bar--win {
        background: #318A53;
    }

    .pp-bar--draw {
        background: #EAA12A;
    }

    .pp-bar--loss {
        background: #C54B4B;
    }


    /* ==================================================
   PRESTASI
================================================== */

    .pp-achievement-section {
        display: grid;
        gap: 10px;
        padding: 14px 16px;
        border-top: 1px solid #E2EAF1;
    }

    .pp-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
    }

    .pp-section-heading h3 {
        margin: 0;
        color: #173B5A;
        font-size: 14px;
        font-weight: 850;
    }

    .pp-section-heading>span {
        color: #74899B;
        font-size: 10px;
        font-weight: 700;
    }

    .pp-achievements {
        display: grid;
        gap: 6px;
        max-height: 190px;
        overflow-y: auto;
        overscroll-behavior: contain;
    }

    .pp-achievement {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 8px 10px;
        border: 1px solid #F3DFBC;
        border-radius: 9px;
        background: #FFF8ED;
    }

    .pp-medal {
        display: grid;
        place-items: center;
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        border-radius: 8px;
        background: #FCEACD;
        font-size: 19px;
    }

    .pp-achievement-text {
        display: grid;
        gap: 3px;
        min-width: 0;
    }

    .pp-achievement-text strong {
        color: #173B5A;
        font-size: 12px;
        font-weight: 800;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .pp-achievement-text small {
        color: #74899B;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .pp-empty {
        margin: 0;
        padding: 13px 10px;
        border: 1px dashed #D5E1EA;
        border-radius: 8px;
        background: #F4F8FC;
        color: #74899B;
        font-size: 11px;
        text-align: center;
    }


    /* ==================================================
   RIWAYAT MUSIM - COLLAPSIBLE
================================================== */

    .pp-history-details {
        padding: 0 16px 12px;
    }

    .pp-history-details summary {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 9px 0;
        border-top: 1px solid #E2EAF1;
        color: #74899B;
        font-size: 11px;
        font-weight: 700;
        list-style: none;
        cursor: pointer;
    }

    .pp-history-details summary::-webkit-details-marker {
        display: none;
    }

    .pp-history-details summary svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .pp-history-details summary>span {
        flex: 1;
    }

    .pp-history-arrow {
        transition: transform .2s ease;
    }

    .pp-history-details[open] .pp-history-arrow {
        transform: rotate(180deg);
    }

    .pp-table-wrap {
        overflow-x: auto;
        border: 1px solid #E2EAF1;
        border-radius: 8px;
    }

    .pp-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
    }

    .pp-table th,
    .pp-table td {
        padding: 8px 10px;
        border-bottom: 1px solid #E2EAF1;
        text-align: left;
    }

    .pp-table th {
        background: #F4F8FC;
        color: #74899B;
        font-weight: 700;
    }

    .pp-table td {
        color: #173B5A;
        font-weight: 650;
    }

    .pp-table th:nth-child(n+2),
    .pp-table td:nth-child(n+2) {
        text-align: right;
    }

    .pp-table tr:last-child td {
        border-bottom: 0;
    }

    .pp-table tr.is-active {
        background: #EFF9F1;
    }


    /* ==================================================
   LOADING DAN ERROR
================================================== */

    .pp-status {
        padding: 25px 16px;
        color: #74899B;
        font-size: 12px;
        text-align: center;
    }

    .pp-status.is-error {
        color: #B64747;
    }


    /* ==================================================
   RESPONSIVE MOBILE
================================================== */

    @media (max-width: 480px) {

        .pp-dialog {
            width: calc(100% - 16px);
            border-radius: 13px;
        }

        .pp-header {
            padding: 9px 12px;
        }

        .pp-overview {
            grid-template-columns:
                minmax(0, .85fr) minmax(0, 1.3fr);
        }

        .pp-identity {
            padding: 13px 8px;
            gap: 6px;
        }

        .pp-avatar {
            width: 52px;
            height: 52px;
        }

        .pp-avatar svg {
            width: 27px;
            height: 27px;
        }

        .pp-identity h2 {
            font-size: 13px;
        }

        .pp-score {
            font-size: 27px;
        }

        .pp-gender,
        .pp-season {
            font-size: 10px;
        }

        .pp-rank {
            font-size: 10px;
        }

        .pp-statistics {
            padding: 11px 9px;
            gap: 10px;
        }

        .pp-stat-section {
            gap: 7px;
        }

        .pp-stat-section+.pp-stat-section {
            padding-top: 10px;
        }

        .pp-stat-section h3 {
            font-size: 11px;
        }

        .pp-stat-grid {
            gap: 4px;
        }

        .pp-stat {
            padding: 8px 2px;
        }

        .pp-stat strong {
            font-size: 18px;
        }

        .pp-stat span {
            font-size: 9px;
        }

        .pp-summary {
            font-size: 9px;
        }

        .pp-achievement-section {
            padding: 12px;
        }

        .pp-achievements {
            max-height: 165px;
        }

        .pp-history-details {
            padding: 0 12px 9px;
        }

        .pp-section-heading h3 {
            font-size: 13px;
        }

    }
</style>

@endpush


@push('scripts')

<script>
    (() => {

    'use strict';

    const dialog = document.getElementById(
        'player-profile-dialog'
    );

    if (!dialog) return;

    const $ = id => document.getElementById(id);

    const status = $('pp-status');

    const content = $('pp-content');

    const numbers = new Intl.NumberFormat('id-ID');

    const percentages = new Intl.NumberFormat(
        'id-ID',
        { maximumFractionDigits: 1 }
    );

    let controller = null;

    let requestVersion = 0;

    let lastTrigger = null;


    /* ==================================================
       HELPER
    ================================================== */

    const format = value =>
        value == null || !Number.isFinite(Number(value))
            ? '—'
            : numbers.format(Number(value));

    const set = (id, value) => {
        $(id).textContent = value ?? '';
    };

    function node(tag, className = '', text = '') {

        const el = document.createElement(tag);

        el.className = className;

        el.textContent = text;

        return el;

    }


    /* ==================================================
       RENDER STATISTIK
    ================================================== */

    function renderStats(prefix, stats) {

        const grid = $(prefix + '-stats');

        const progress = $(prefix + '-progress');

        grid.replaceChildren();

        progress.replaceChildren();

        const total = Number(stats.played_count) || 0;

        const items = [
            ['Menang', stats.wins, 'win'],
            ['Seri', stats.draws, 'draw'],
            ['Kalah', stats.losses, 'loss']
        ];


        for (const [label, value, type] of items) {

            const card = node(
                'div',
                'pp-stat pp-stat--' + type
            );

            card.append(
                node('strong', '', format(value)),
                node('span', '', label)
            );

            grid.append(card);


            if (total > 0) {

                const bar = node(
                    'span',
                    'pp-bar--' + type
                );

                bar.style.width = Math.max(
                    0,
                    Math.min(
                        100,
                        (Number(value) || 0) / total * 100
                    )
                ) + '%';

                progress.append(bar);

            }

        }


        set(
            prefix + '-total',
            format(total) + ' laga'
        );

        set(
            prefix + '-rate',
            percentages.format(
                Number(stats.win_rate) || 0
            ) + '% Win Rate'
        );

    }


    /* ==================================================
       RENDER PRESTASI
    ================================================== */

    function renderAchievements(items) {

        const list = $('pp-achievements');

        list.replaceChildren();

        set(
            'pp-achievement-count',
            format(items.length) + ' Prestasi'
        );


        if (!items.length) {

            list.append(
                node(
                    'p',
                    'pp-empty',
                    'Belum ada prestasi yang tercatat.'
                )
            );

            return;

        }


        for (const item of items) {

            const row = node(
                'div',
                'pp-achievement'
            );

            const rank = Number(item.placement);

            const icon = node(
                'span',
                'pp-medal',
                ({
                    1: '🥇',
                    2: '🥈',
                    3: '🥉'
                })[rank] || '🏆'
            );

            icon.setAttribute(
                'aria-hidden',
                'true'
            );

            const text = node(
                'div',
                'pp-achievement-text'
            );

            text.append(
                node(
                    'strong',
                    '',
                    item.title || 'Prestasi'
                )
            );

            if (item.description) {

                text.append(
                    node(
                        'small',
                        '',
                        item.description
                    )
                );

            }

            row.append(icon, text);

            list.append(row);

        }

    }


    /* ==================================================
       RENDER RIWAYAT MUSIM
    ================================================== */

    function renderHistory(items) {

        const tbody = $('pp-history');

        tbody.replaceChildren();


        if (!items.length) {

            const row = node('tr');

            const cell = node(
                'td',
                '',
                'Belum ada riwayat musim.'
            );

            cell.colSpan = 3;

            row.append(cell);

            tbody.append(row);

            return;

        }


        for (const season of items) {

            const row = node(
                'tr',
                season.is_active ? 'is-active' : ''
            );

            row.append(

                node(
                    'td',
                    '',
                    season.name
                        + (
                            season.is_active
                                ? ' (Aktif)'
                                : ''
                        )
                ),

                node(
                    'td',
                    '',
                    season.rank_position == null
                        ? '—'
                        : '#' + format(
                            season.rank_position
                        )
                ),

                node(
                    'td',
                    '',
                    format(season.total_score)
                )

            );

            tbody.append(row);

        }

    }


    /* ==================================================
       RENDER PROFIL
    ================================================== */

    function renderProfile(data) {

        const player = data.player;

        const current = data.current_season;
        set('pp-current-title', current.is_active ? 'Statistik Musim Ini' : (current.season_id ? 'Statistik Musim Terakhir' : 'Belum Ada Musim Aktif'));


        set(
            'pp-title',
            player.name
        );

        set(
            'pp-gender',
            player.gender_label
                + (
                    player.is_active
                        ? ''
                        : ' · Nonaktif'
                )
        );

        set(
            'pp-score',
            format(current.total_score)
        );

        set(
            'pp-season',
            current.name
        );

        set(
            'pp-rank',
            current.rank_position == null

                ? 'Tidak memiliki ranking'

                : (current.is_active ? 'Ranking #' : 'Ranking akhir #')
                    + format(current.rank_position)
                    + (
                        current.gender === 'P'
                            ? ' Putri'
                            : ' Putra'
                    )
        );


        $('pp-avatar').classList.toggle(
            'is-female',
            player.gender === 'P'
        );


        renderStats(
            'pp-current',
            current
        );

        renderStats(
            'pp-lifetime',
            data.lifetime
        );


        renderAchievements(
            Array.isArray(data.achievements)
                ? data.achievements
                : []
        );

        renderHistory(
            Array.isArray(data.season_history)
                ? data.season_history
                : []
        );


        status.hidden = true;

        content.hidden = false;

    }


    /* ==================================================
       BUKA MODAL DAN FETCH DATA
    ================================================== */

    async function openProfile(trigger) {

        if (controller) {

            controller.abort();

        }

        controller = new AbortController();

        const version = ++requestVersion;

        lastTrigger = trigger;


        content.hidden = true;

        status.hidden = false;

        status.classList.remove('is-error');

        status.textContent =
            'Memuat profil pemain...';

        $('pp-history-details').open = false;


        dialog.setAttribute(
            'aria-busy',
            'true'
        );


        if (!dialog.open) {

            dialog.showModal();

        }

        dialog.scrollTop = 0;


        try {

            const response = await fetch(
                trigger.dataset.playerProfileUrl,
                {
                    headers: {
                        Accept: 'application/json'
                    },

                    credentials: 'same-origin',

                    cache: 'no-store',

                    signal: controller.signal
                }
            );


            if (!response.ok) {

                throw new Error(

                    response.status === 404

                        ? 'Profil pemain tidak tersedia.'

                        : response.status === 429

                            ? 'Terlalu banyak permintaan. Coba kembali nanti.'

                            : 'Profil pemain gagal dimuat.'

                );

            }


            const data = await response.json();


            if (
                version !== requestVersion
                || !dialog.open
            ) {

                return;

            }


            renderProfile(data);


        } catch (error) {

            if (
                error.name === 'AbortError'
                || version !== requestVersion
                || !dialog.open
            ) {

                return;

            }


            content.hidden = true;

            status.hidden = false;

            status.classList.add('is-error');

            status.textContent =
                error.message
                || 'Profil gagal dimuat.';


        } finally {

            if (version === requestVersion) {

                dialog.removeAttribute(
                    'aria-busy'
                );

            }

        }

    }


    /* ==================================================
       EVENT PEMBUKA MODAL
    ================================================== */

    document.addEventListener(
        'click',
        event => {

            const trigger = event.target.closest(
                '[data-player-profile-url]'
            );

            if (!trigger) return;

            event.preventDefault();

            openProfile(trigger);

        }
    );


    /* ==================================================
       TOMBOL TUTUP
    ================================================== */

    dialog.querySelector(
        '[data-profile-close]'
    ).addEventListener(
        'click',
        () => dialog.close()
    );


    /* ==================================================
       KLIK DI LUAR MODAL
    ================================================== */

    dialog.addEventListener(
        'click',
        event => {

            if (event.target !== dialog) return;

            const rect =
                dialog.getBoundingClientRect();

            if (
                event.clientX < rect.left
                || event.clientX > rect.right
                || event.clientY < rect.top
                || event.clientY > rect.bottom
            ) {

                dialog.close();

            }

        }
    );


    /* ==================================================
       CLEANUP SAAT MODAL DITUTUP
    ================================================== */

    dialog.addEventListener(
        'close',
        () => {

            if (dialog.open) return;

            requestVersion++;

            controller?.abort();

            controller = null;

            dialog.removeAttribute('aria-busy');

            if (lastTrigger?.isConnected) {

                lastTrigger.focus({
                    preventScroll: true
                });

            }

            lastTrigger = null;

        }
    );

})();

</script>

@endpush

@endonce