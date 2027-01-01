{{-- Header dan penyesuaian visual modul Keuangan admin. --}}
@once
@push('styles')
<style>
    .pb-ca-admin .pb-ca-hero {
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
        margin-bottom: 14px;
        border-radius: 15px;
        overflow: hidden;
        background: linear-gradient(115deg, #17263d 0%, #253b58 58%, #37466b 100%);
        color: #fff;
    }

    .pb-ca-admin .pb-ca-hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        inset: auto 0 0;
        height: 3px;
        background: linear-gradient(90deg, #4b9bd4, #a5b4fc 68%, #6073a1);
    }

    .pb-ca-admin .pb-ca-hero__copy {
        min-width: 0;
    }

    .pb-ca-admin .pb-ca-hero__eyebrow {
        display: block;
        color: #b9d9fc;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .09em;
        line-height: 1.4;
    }

    .pb-ca-admin .pb-ca-hero h2 {
        margin: 4px 0;
        color: #fff;
        font-size: clamp(23px, 3vw, 32px);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.12;
        overflow-wrap: anywhere;
    }

    .pb-ca-admin .pb-ca-hero h2 span {
        color: #b8caff;
    }

    .pb-ca-admin .pb-ca-hero p {
        margin: 0;
        color: #d5e0ef;
        font-size: 11px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .pb-ca-admin .pb-ca-hero__decoration {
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

    .pb-ca-admin .pb-ca-hero__button {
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

    .pb-ca-admin .pb-ca-hero__button:hover {
        background: #fff;
        color: #203b68;
    }

    .pb-ca-admin .pb-ca-hero__button--secondary {
        border-color: #8b9bb6;
        background: #ffffff10;
        color: #fff;
    }

    .pb-ca-admin .pb-ca-hero__button--secondary:hover {
        background: #ffffff26;
        color: #fff;
    }

    .pb-ca-admin .pb-ca-hero__button:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 3px;
    }

    .pb-ca-admin .pb-ca-hero__button svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .pb-ca-admin .pb-ca-hero__actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .pb-ca-admin .pb-ca-hero__button {
        box-sizing: border-box;
    }

    .pb-ca-admin .adm-ca-summary {
        gap: 12px;
        margin-bottom: 14px;
    }

    .pb-ca-admin .adm-ca-stat {
        min-height: 0;
        padding: 15px 17px;
        gap: 8px;
        border-radius: 13px;
    }

    .pb-ca-admin .adm-ca-stat--balance {
        background: #edf1fa;
        border-color: #d8e0f1;
        color: #263b59;
    }

    .pb-ca-admin .adm-ca-stat--balance .adm-ca-stat__heading>span:first-child,
    .pb-ca-admin .adm-ca-stat--balance>small {
        color: #536783;
    }

    .pb-ca-admin .adm-ca-stat__symbol {
        background: #dce5fa;
        color: #405a93;
    }

    .pb-ca-admin .adm-ca-stat>strong {
        font-size: clamp(20px, 2vw, 27px);
        line-height: 1.25;
        overflow-wrap: anywhere;
    }

    .pb-ca-admin .adm-ca-stat__heading>span:first-child {
        color: #536783;
    }

    .pb-ca-admin .adm-ca-stat>small {
        color: #63778b;
    }

    .pb-ca-admin .adm-ca-review-alert {
        padding: 13px 16px;
        margin-bottom: 14px;
        gap: 10px;
    }

    .pb-ca-admin .adm-ca-panel {
        min-width: 0;
    }

    .pb-ca-admin .adm-ca-panel__header {
        padding: 18px 18px 8px;
    }

    .pb-ca-admin .adm-ca-filters {
        grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr) minmax(0, .8fr) auto;
        gap: 10px;
        padding: 12px 18px 18px;
    }

    .pb-ca-admin .adm-ca-filter-search,
    .pb-ca-admin .adm-ca-filter-actions {
        grid-column: auto;
    }

    .pb-ca-admin .adm-ca-filters .adm-field,
    .pb-ca-admin .adm-ca-filters .adm-select-shell {
        min-width: 0;
    }

    .pb-ca-admin .adm-ca-filters .adm-btn {
        min-height: 44px;
    }

    .pb-ca-admin .adm-ca-table-wrap {
        max-width: 100%;
        overflow-x: auto;
    }

    .pb-ca-admin .adm-ca-table {
        min-width: 850px;
    }

    .pb-ca-admin .adm-ca-table td {
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 12px;
    }

    .pb-ca-admin .adm-ca-table th {
        padding: 10px 12px;
    }

    .pb-ca-admin .adm-ca-table td:first-child,
    .pb-ca-admin .adm-ca-table th:first-child {
        padding-left: 16px;
    }

    .pb-ca-admin .adm-ca-table td:last-child,
    .pb-ca-admin .adm-ca-table th:last-child {
        padding-right: 16px;
    }

    .pb-ca-admin .adm-ca-description {
        line-height: 1.4;
        min-width: 130px;
        white-space: normal;
    }

    .pb-ca-admin .adm-ca-actions {
        gap: 5px;
        flex-wrap: nowrap;
    }

    .pb-ca-admin .adm-ca-actions .adm-player-action {
        min-width: 34px;
        min-height: 34px;
        padding: 6px 9px;
    }

    .pb-ca-admin .adm-ca-actions svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .pb-ca-admin .pb-ca-scroll-hint {
        display: none;
        margin: 0;
        padding: 0 18px 9px;
        font-size: 11px;
        color: #63778b;
    }

    .pb-ca-admin .adm-ca-pagination,
    .pb-ca-admin .adm-ca-panel__footer {
        padding: 12px 18px;
    }

    .pb-ca-admin .adm-ca-detail-hero {
        background: #edf1fa;
        border: 1px solid #d8e0f1;
        color: #263b59;
        padding: 18px;
        margin-bottom: 14px;
        gap: 12px;
    }

    .pb-ca-admin .adm-ca-detail-hero>div>span,
    .pb-ca-admin .adm-ca-detail-hero p {
        color: #536783;
        overflow-wrap: anywhere;
    }

    .pb-ca-admin .adm-ca-detail-hero strong {
        font-size: clamp(23px, 3vw, 32px);
        margin: 6px 0;
    }

    .pb-ca-admin .adm-ca-detail-hero__type {
        background: #dce5fa;
        color: #405a93;
    }

    .pb-ca-admin .adm-ca-detail-grid {
        gap: 14px;
    }

    .pb-ca-admin .adm-ca-detail-grid>.adm-card,
    .pb-ca-admin .adm-ca-form-card {
        min-width: 0;
        padding: 18px;
    }

    .pb-ca-admin .adm-ca-section-head {
        margin-bottom: 16px;
    }

    .pb-ca-admin .adm-ca-detail-list>div {
        padding: 10px 0;
    }

    .pb-ca-admin .adm-ca-form-grid {
        gap: 16px;
    }

    .pb-ca-admin .adm-ca-type-choice>span {
        min-height: 64px;
        padding: 12px;
    }

    .pb-ca-admin .adm-ca-locked-grid {
        gap: 10px;
    }

    .pb-ca-admin .adm-ca-locked-grid>div {
        padding: 12px;
        gap: 4px;
    }

    .pb-ca-admin .adm-ca-info-note {
        margin-top: 16px;
        padding: 12px 14px;
    }

    .pb-ca-admin .adm-ca-form-actions {
        margin-top: 18px;
        padding-top: 16px;
    }

    @media (max-width: 1200px) {
        .pb-ca-admin .adm-ca-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pb-ca-admin .adm-ca-filter-search,
        .pb-ca-admin .adm-ca-filter-actions {
            grid-column: 1 / -1;
        }

        .pb-ca-admin .pb-ca-scroll-hint {
            display: block;
        }
    }

    @media (max-width: 650px) {
        .pb-ca-admin .pb-ca-hero {
            padding: 10px 12px;
            gap: 8px;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .pb-ca-admin .pb-ca-hero h2 {
            font-size: clamp(19px, 5.5vw, 25px);
            margin: 3px 0;
        }

        .pb-ca-admin .pb-ca-hero__eyebrow {
            font-size: 8px;
            letter-spacing: .065em;
        }

        .pb-ca-admin .pb-ca-hero p {
            font-size: 10px;
        }

        .pb-ca-admin .pb-ca-hero__decoration {
            display: none;
        }

        .pb-ca-admin .pb-ca-hero__actions {
            gap: 5px;
        }

        .pb-ca-admin .pb-ca-hero__button {
            width: 44px;
            min-width: 44px;
            min-height: 44px;
            padding: 0;
        }

        .pb-ca-admin .pb-ca-hero__button-label {
            display: none;
        }

        .pb-ca-admin .adm-ca-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .pb-ca-admin .adm-ca-stat--balance {
            grid-column: 1 / -1;
        }

        .pb-ca-admin .adm-ca-stat {
            padding: 10px;
            gap: 5px;
        }

        .pb-ca-admin .adm-ca-stat__heading {
            gap: 4px;
            align-items: flex-start;
        }

        .pb-ca-admin .adm-ca-stat__heading>span:first-child {
            font-size: 9px;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .pb-ca-admin .adm-ca-stat__indicator,
        .pb-ca-admin .adm-ca-stat__symbol {
            width: 24px;
            height: 24px;
            flex-basis: 24px;
        }

        .pb-ca-admin .adm-ca-stat>strong {
            font-size: clamp(14px, 4vw, 20px);
        }

        .pb-ca-admin .adm-ca-stat--balance>strong {
            font-size: 24px;
        }

        .pb-ca-admin .adm-ca-stat>small {
            font-size: 10px;
            line-height: 1.4;
        }

        .pb-ca-admin .adm-ca-panel__header {
            padding: 14px 12px 6px;
        }

        .pb-ca-admin .adm-ca-filters {
            padding: 10px 12px 12px;
            gap: 8px;
        }

        .pb-ca-admin .adm-ca-filter-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pb-ca-admin .pb-ca-scroll-hint {
            padding: 0 12px 8px;
        }

        .pb-ca-admin .adm-ca-pagination,
        .pb-ca-admin .adm-ca-panel__footer {
            padding: 12px;
        }

        .pb-ca-admin .adm-ca-pagination>div {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .pb-ca-admin .adm-ca-pagination .adm-btn {
            min-width: 0;
            white-space: normal;
        }

        .pb-ca-admin .adm-ca-table .adm-player-action {
            min-height: 40px;
            min-width: 40px;
        }

        .pb-ca-admin .adm-ca-detail-grid>.adm-card,
        .pb-ca-admin .adm-ca-form-card,
        .pb-ca-admin .adm-ca-detail-hero {
            padding: 12px;
        }

        .pb-ca-admin .adm-ca-form-grid {
            gap: 12px;
        }

        .pb-ca-admin .adm-ca-type-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .pb-ca-admin .adm-ca-type-choice>span {
            padding: 10px;
            overflow-wrap: anywhere;
        }

        .pb-ca-admin .adm-ca-form-actions .adm-btn {
            min-width: 0;
            white-space: normal;
            text-align: center;
        }
    }
</style>
@endpush
@endonce

<header class="pb-ca-hero">
    <div class="pb-ca-hero__copy">
        <span class="pb-ca-hero__eyebrow">PB ALFA / {{ $heroEyebrow }}</span>
        <h2>{{ $heroTitle }} <span>{{ $heroAccent }}</span></h2>
        <p>{{ $heroDescription }}</p>
    </div>
    <svg class="pb-ca-hero__decoration" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 8V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h13a2 2 0 0 0 2-2v-2M3 8h17" />
        <path d="M16 10h6v6h-6a3 3 0 0 1 0-6zM17 13h.01" />
    </svg>
    <div class="pb-ca-hero__actions">
        @foreach($heroActions as $action)
        <a href="{{ $action['url'] }}"
            class="adm-btn pb-ca-hero__button {{ ($action['secondary'] ?? false) ? 'pb-ca-hero__button--secondary' : '' }}"
            aria-label="{{ $action['label'] }}" title="{{ $action['label'] }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                @switch($action['icon'])
                @case('plus')
                <path d="M12 5v14M5 12h14" /> @break
                @case('edit')
                <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z" /> @break
                @case('detail')
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z" />
                <circle cx="12" cy="12" r="3" /> @break
                @default
                <path d="m12 19-7-7 7-7M5 12h14" />
                @endswitch
            </svg>
            <span class="pb-ca-hero__button-label">{{ $action['label'] }}</span>
        </a>
        @endforeach
    </div>
</header>