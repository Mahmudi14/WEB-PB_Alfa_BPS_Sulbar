{{-- Header dan penyesuaian visual modul Turnamen admin. --}}
@once
@push('styles')
<style>
    .pb-tr-admin .pb-tr-hero {
        position: relative;
        isolation: isolate;
        box-sizing: border-box;
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 12px;
        min-height: 96px;
        width: 100%;
        min-width: 0;
        padding: 12px 22px;
        margin-bottom: 16px;
        border-radius: 15px;
        overflow: hidden;
        background: linear-gradient(115deg, #17263d 0%, #253b58 58%, #37466b 100%);
        color: #fff;
    }

    .pb-tr-admin .pb-tr-hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        inset: auto 0 0;
        height: 3px;
        background: linear-gradient(90deg, #4b9bd4, #a5b4fc 68%, #6073a1);
    }

    .pb-tr-admin .pb-tr-hero__copy {
        min-width: 0;
    }

    .pb-tr-admin .pb-tr-hero__eyebrow {
        display: block;
        color: #b9d9fc;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .09em;
        line-height: 1.4;
    }

    .pb-tr-admin .pb-tr-hero h2 {
        margin: 4px 0;
        color: #fff;
        font-size: clamp(23px, 3vw, 32px);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.12;
        overflow-wrap: anywhere;
    }

    .pb-tr-admin .pb-tr-hero h2 span {
        color: #b8caff;
    }

    .pb-tr-admin .pb-tr-hero p {
        margin: 0;
        color: #d5e0ef;
        font-size: 11px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .pb-tr-admin .pb-tr-hero__decoration {
        position: absolute;
        z-index: -1;
        right: 180px;
        top: 50%;
        transform: translateY(-50%);
        width: 76px;
        height: 76px;
        color: #c8d6ff;
        opacity: .13;
        pointer-events: none;
    }

    .pb-tr-admin .pb-tr-hero__button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 9px 14px;
        border: 1px solid #c4d5ff;
        border-radius: 9px;
        background: #e0e9ff;
        color: #203b68;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
    }

    .pb-tr-admin .pb-tr-hero__button:hover {
        background: #fff;
        color: #203b68;
    }

    .pb-tr-admin .pb-tr-hero__button--secondary {
        border-color: #8b9bb6;
        background: #ffffff10;
        color: #fff;
    }

    .pb-tr-admin .pb-tr-hero__button--secondary:hover {
        background: #ffffff26;
        color: #fff;
    }

    .pb-tr-admin .pb-tr-hero__button:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 3px;
    }

    .pb-tr-admin .pb-tr-hero__button svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .pb-tr-admin .pb-tr-draft-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        margin: 0 0 12px;
    }

    /* Ringkasan, daftar, dan filter: pertahankan struktur dan data existing. */
    .pb-tr-admin .adm-tr-stats {
        gap: 10px;
        margin-bottom: 14px;
    }

    .pb-tr-admin .adm-tr-stat {
        gap: 4px;
        padding: 14px;
    }

    .pb-tr-admin .adm-tr-stat strong {
        font-size: 25px;
        line-height: 1.2;
    }

    .pb-tr-admin .adm-tr-stat>span {
        overflow-wrap: anywhere;
    }

    .pb-tr-admin .adm-tr-panel__head {
        padding: 18px 18px 8px;
    }

    .pb-tr-admin .adm-tr-filters {
        grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr) minmax(0, 1fr) auto auto;
        gap: 10px;
        padding: 12px 18px 18px;
    }

    .pb-tr-admin .adm-tr-filters .adm-field {
        min-width: 0;
    }

    .pb-tr-admin .adm-tr-filters .adm-field:first-child {
        grid-column: auto;
    }

    .pb-tr-admin .adm-tr-filters .adm-input,
    .pb-tr-admin .adm-tr-filters .adm-select-shell {
        width: 100%;
        min-width: 0;
    }

    .pb-tr-admin .adm-tr-list__item {
        gap: 14px;
        padding: 14px 18px;
    }

    .pb-tr-admin .adm-tr-list__meta {
        flex-wrap: wrap;
        gap: 5px;
        margin-bottom: 4px;
    }

    .pb-tr-admin .adm-tr-list__identity {
        gap: 10px;
    }

    .pb-tr-admin .adm-tr-emblem {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
    }

    .pb-tr-admin .adm-tr-list__counts {
        gap: 18px;
    }

    .pb-tr-admin .adm-tr-list__actions .adm-btn {
        min-height: 36px;
        padding: 7px 12px;
    }

    .pb-tr-admin .adm-tr-pagination {
        padding: 14px 18px;
    }

    /* Detail dan form: penyesuaian jarak, bukan perubahan sistem kompetisi. */
    .pb-tr-admin .adm-tr-detail-hero {
        margin-bottom: 14px;
        padding: 16px 18px;
        background: #edf1fa;
        border-color: #d8e0f1;
    }

    .pb-tr-admin .adm-tr-detail-hero>div {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .pb-tr-admin .adm-tr-detail-hero h3 {
        margin: 7px 0 4px;
        font-size: 19px;
    }

    .pb-tr-admin .adm-tr-detail-hero>.adm-pill {
        flex-shrink: 0;
    }

    .pb-tr-admin .adm-tr-detail-grid {
        gap: 12px;
        margin-bottom: 14px;
    }

    .pb-tr-admin .adm-tr-detail-grid>.adm-card,
    .pb-tr-admin .adm-tr-detail-panel,
    .pb-tr-admin .adm-tr-form-card {
        padding: 18px;
    }

    .pb-tr-admin .adm-tr-form-card,
    .pb-tr-admin .adm-tr-detail-panel,
    .pb-tr-admin .adm-tr-champion,
    .pb-tr-admin .pb-lifecycle {
        margin-bottom: 14px;
    }

    .pb-tr-admin .adm-tr-section-title {
        gap: 10px;
        margin-bottom: 16px;
    }

    .pb-tr-admin .adm-tr-section-title>span {
        background: #e5ebfa;
        color: #405a93;
    }

    .pb-tr-admin .adm-tr-definition>div {
        gap: 10px;
        padding: 9px 0;
    }

    .pb-tr-admin .adm-tr-definition dd {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .pb-tr-admin .adm-tr-form-actions {
        flex-wrap: wrap;
        gap: 8px;
    }

    .pb-tr-admin .adm-tr-form-actions .adm-btn {
        min-width: 0;
        white-space: normal;
        text-align: center;
    }

    .pb-tr-admin .adm-table-wrap {
        max-width: 100%;
        overflow-x: auto;
    }

    .pb-tr-admin .adm-tr-standings {
        min-width: 710px;
    }

    @media (min-width: 1201px) {
        .pb-tr-admin .pb-tr-overview-stats {
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }
    }

    @media (max-width: 1200px) {
        .pb-tr-admin .adm-tr-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pb-tr-admin .adm-tr-filters .adm-field:first-child {
            grid-column: 1 / -1;
        }

        .pb-tr-admin .pb-tr-overview-stats> :first-child {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 750px) {
        .pb-tr-admin .adm-tr-list__item {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: 10px;
        }

        .pb-tr-admin .adm-tr-list__identity {
            grid-column: 1 / -1;
        }

        .pb-tr-admin .adm-tr-list__actions {
            justify-content: flex-end;
        }

        .pb-tr-admin .adm-tr-list__counts {
            gap: 12px;
        }
    }

    @media (max-width: 600px) {
        .pb-tr-admin .pb-tr-hero {
            padding: 10px 12px;
            gap: 8px;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .pb-tr-admin .pb-tr-hero h2 {
            font-size: clamp(19px, 5.5vw, 25px);
            margin: 3px 0;
        }

        .pb-tr-admin .pb-tr-hero__eyebrow {
            font-size: 8px;
            letter-spacing: .065em;
        }

        .pb-tr-admin .pb-tr-hero p {
            font-size: 10px;
        }

        .pb-tr-admin .pb-tr-hero__decoration {
            display: none;
        }

        .pb-tr-admin .pb-tr-hero__button {
            width: 44px;
            min-height: 44px;
            padding: 0;
        }

        .pb-tr-admin .pb-tr-hero__button svg {
            width: 19px;
            height: 19px;
        }

        .pb-tr-admin .pb-tr-hero__button-label {
            display: none;
        }

        .pb-tr-admin .pb-tr-draft-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pb-tr-admin .pb-tr-draft-actions .adm-btn {
            min-width: 0;
            text-align: center;
            white-space: normal;
        }

        .pb-tr-admin .adm-tr-stat {
            padding: 10px;
        }

        .pb-tr-admin .adm-tr-stat strong {
            font-size: 21px;
        }

        .pb-tr-admin .adm-tr-panel__head {
            padding: 14px 12px 6px;
        }

        .pb-tr-admin .adm-tr-filters {
            padding: 10px 12px 14px;
            gap: 8px;
        }

        .pb-tr-admin .adm-tr-list__item {
            padding: 12px;
        }

        .pb-tr-admin .adm-tr-list__actions .adm-btn {
            min-height: 40px;
            padding: 6px 9px;
        }

        .pb-tr-admin .adm-tr-list__counts strong {
            font-size: 15px;
        }

        .pb-tr-admin .adm-tr-pagination {
            padding: 12px;
        }

        .pb-tr-admin .adm-tr-detail-hero,
        .pb-tr-admin .adm-tr-detail-grid>.adm-card,
        .pb-tr-admin .adm-tr-detail-panel,
        .pb-tr-admin .adm-tr-form-card {
            padding: 12px;
        }

        .pb-tr-admin .adm-tr-section-title {
            gap: 8px;
            margin-bottom: 12px;
        }

        .pb-tr-admin .adm-tr-section-title>span {
            width: 30px;
            height: 30px;
            flex-basis: 30px;
        }

        .pb-tr-admin .adm-tr-section-title h3 {
            font-size: 15px;
        }
    }

    @media (max-width: 360px) {
        .pb-tr-admin .adm-tr-list__item {
            grid-template-columns: minmax(0, 1fr);
        }

        .pb-tr-admin .adm-tr-list__actions {
            justify-content: stretch;
        }

        .pb-tr-admin .adm-tr-list__actions .adm-btn {
            flex: 1 1 auto;
        }
    }
</style>
@endpush
@endonce

<header class="pb-tr-hero">
    <div class="pb-tr-hero__copy">
        <span class="pb-tr-hero__eyebrow">PB ALFA / {{ $heroEyebrow }}</span>
        <h2>{{ $heroTitle }} <span>{{ $heroAccent }}</span></h2>
        <p>{{ $heroDescription }}</p>
    </div>
    <svg class="pb-tr-hero__decoration" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M8 21h8M12 17v4M7 4h10v7a5 5 0 0 1-10 0zM7 5H4v3a4 4 0 0 0 4 4M17 5h3v3a4 4 0 0 1-4 4" />
    </svg>
    @if(!empty($heroUrl))
    <a href="{{ $heroUrl }}"
        class="adm-btn pb-tr-hero__button {{ ($heroIcon ?? 'back') === 'plus' ? '' : 'pb-tr-hero__button--secondary' }}"
        aria-label="{{ $heroLabel }}" title="{{ $heroLabel }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
            stroke-linejoin="round" aria-hidden="true">
            @if(($heroIcon ?? 'back') === 'plus')
            <path d="M12 5v14M5 12h14" />
            @else
            <path d="m12 19-7-7 7-7M5 12h14" />
            @endif
        </svg>
        <span class="pb-tr-hero__button-label">{{ $heroLabel }}</span>
    </a>
    @endif
</header>