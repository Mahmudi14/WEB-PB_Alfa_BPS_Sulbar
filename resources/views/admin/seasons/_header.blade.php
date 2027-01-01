@once
@push('styles')
<style>
    .pb-season-page {
        display: grid;
        gap: 14px;
        min-width: 0
    }

    .pb-season-page>* {
        min-width: 0
    }

    .pb-season-hero {
        position: relative;
        isolation: isolate;
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 12px;
        min-height: 96px;
        box-sizing: border-box;
        padding: 12px 22px;
        border-radius: 15px;
        overflow: hidden;
        color: #fff;
        background: linear-gradient(115deg, #17263d 0%, #253b58 58%, #37466b 100%)
    }

    .pb-season-hero::after {
        content: '';
        position: absolute;
        inset: auto 0 0;
        height: 3px;
        background: linear-gradient(90deg, #4b9bd4, #a5b4fc 68%, #6073a1)
    }

    .pb-season-hero__copy {
        min-width: 0
    }

    .pb-season-hero__eyebrow {
        display: block;
        color: #b9d9fc;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .09em;
        line-height: 1.4
    }

    .pb-season-hero h2 {
        margin: 4px 0;
        color: #fff;
        font-size: clamp(23px, 3vw, 32px);
        font-weight: 900;
        line-height: 1.12;
        letter-spacing: -.04em;
        overflow-wrap: anywhere
    }

    .pb-season-hero h2 span {
        color: #b8caff
    }

    .pb-season-hero p {
        margin: 0;
        color: #d5e0ef;
        font-size: 11px;
        line-height: 1.4;
        overflow-wrap: anywhere
    }

    .pb-season-hero__actions {
        display: flex;
        align-items: center;
        gap: 12px
    }

    .pb-season-hero__decoration {
        width: 46px;
        height: 46px;
        color: #8298c5;
        opacity: .55;
        flex-shrink: 0
    }

    .pb-season-hero__button {
        display: inline-flex;
        gap: 7px;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        box-sizing: border-box;
        padding: 8px 12px;
        border-radius: 9px;
        background: #e0e9ff;
        color: #203b68;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        border: 1px solid #c4d5ff;
        white-space: nowrap
    }

    .pb-season-hero__button--back {
        color: #fff;
        background: rgba(255, 255, 255, .08);
        border-color: #8b9bb6
    }

    .pb-season-hero__button[disabled] {
        background: #46556f;
        color: #d5e0ef;
        border-color: #697991;
        cursor: not-allowed
    }

    .pb-season-hero__button svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0
    }

    .pb-season-hero__button:focus-visible,
    .pb-season-tab:focus-visible {
        outline: 3px solid #4b9bd4;
        outline-offset: 2px
    }

    .pb-season-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px
    }

    .pb-season-metric {
        min-width: 0;
        display: grid;
        gap: 4px;
        padding: 14px;
        background: #fff;
        border: 1px solid #e0e7f0;
        border-radius: 12px
    }

    .pb-season-metric small {
        font-size: 11px;
        font-weight: 700;
        color: #536783
    }

    .pb-season-metric strong {
        font-size: clamp(18px, 2.2vw, 26px);
        line-height: 1.15;
        color: #263b59;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere
    }

    .pb-season-card {
        padding: 16px;
        display: grid;
        gap: 12px;
        min-width: 0
    }

    .pb-season-card h3 {
        margin: 0;
        font-size: 16px;
        color: #263b59
    }

    .pb-season-card p {
        margin: 0;
        color: #536783;
        font-size: 12px;
        line-height: 1.6
    }

    .pb-season-card__head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap
    }

    .pb-season-note {
        padding: 12px 14px;
        border: 1px solid #d8e0f1;
        border-radius: 10px;
        background: #edf1fa;
        color: #40536e;
        font-size: 12px;
        line-height: 1.6;
        overflow-wrap: anywhere
    }

    .pb-season-note--warn {
        background: #fff8eb;
        border-color: #f1dfb7;
        color: #805817
    }

    .pb-season-table-wrap {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow-x: auto;
        overscroll-behavior-inline: contain
    }

    .pb-season-table {
        width: 100%;
        min-width: 640px;
        border-collapse: collapse
    }

    .pb-season-table th,
    .pb-season-table td {
        text-align: left;
        padding: 10px 9px;
        vertical-align: middle;
        border-bottom: 1px solid #e7edf3;
        font-size: 12px;
        line-height: 1.45
    }

    .pb-season-table th {
        color: #536783;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        background: #f3f6fa;
        text-transform: uppercase;
        letter-spacing: .03em
    }

    .pb-season-table td strong {
        color: #263b59
    }

    .pb-season-table tbody tr:last-child td {
        border-bottom: 0
    }

    .pb-season-table .pb-nowrap {
        white-space: nowrap
    }

    .pb-season-table .pb-num {
        text-align: right;
        white-space: nowrap;
        font-variant-numeric: tabular-nums
    }

    .pb-season-table .pb-empty {
        text-align: center;
        padding: 24px;
        color: #74899b
    }

    .pb-season-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 8px;
        border-radius: 7px;
        background: #edf1f5;
        color: #536783;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap
    }

    .pb-season-status--active {
        background: #eaf7ee;
        color: #257c4b
    }

    .pb-season-tabs {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 4px;
        background: #e5edf4;
        padding: 4px;
        border-radius: 11px
    }

    .pb-season-tab {
        text-decoration: none;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 6px 3px;
        font-size: 12px;
        font-weight: 800;
        color: #536783;
        border-radius: 8px;
        overflow-wrap: anywhere
    }

    .pb-season-tab[aria-current=page] {
        background: #1769aa;
        color: white
    }

    .pb-season-identity {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        background: #edf1fa;
        border: 1px solid #d8e0f1;
        border-radius: 12px;
        padding: 14px
    }

    .pb-season-identity h3 {
        margin: 0 0 4px;
        color: #263b59;
        font-size: 21px;
        overflow-wrap: anywhere
    }

    .pb-season-identity p {
        margin: 0;
        color: #536783;
        font-size: 12px
    }

    .pb-season-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px
    }

    .pb-season-fields>.adm-field {
        min-width: 0
    }

    .pb-season-fields .adm-input {
        width: 100%;
        min-width: 0;
        box-sizing: border-box
    }

    .pb-season-full {
        grid-column: 1/-1
    }

    .pb-season-field {
        padding: 10px;
        background: #f5f7fa;
        border-radius: 8px;
        min-width: 0
    }

    .pb-season-field small {
        display: block;
        color: #536783;
        font-size: 11px;
        margin-bottom: 4px
    }

    .pb-season-field strong {
        font-size: 13px;
        color: #263b59;
        overflow-wrap: anywhere
    }

    .pb-season-points {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px
    }

    .pb-season-point {
        min-width: 0;
        background: #edf1fa;
        color: #405a93;
        border-radius: 9px;
        padding: 12px;
        display: grid;
        gap: 6px
    }

    .pb-season-point--win {
        background: #eef8f1;
        color: #21693e
    }

    .pb-season-point--draw {
        background: #fff7e8;
        color: #8d5d18
    }

    .pb-season-point--loss {
        background: #fff0f0;
        color: #a23d48
    }

    .pb-season-point strong {
        font-size: clamp(16px, 2vw, 25px);
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere
    }

    .pb-season-point label,
    .pb-season-point small {
        font-size: 12px;
        font-weight: 700
    }

    .pb-season-point input {
        width: 100%;
        min-width: 0;
        box-sizing: border-box
    }

    .pb-season-buttons {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap
    }

    .pb-season-buttons .adm-btn {
        min-height: 42px
    }

    .pb-season-scroll-hint {
        display: none;
        font-size: 11px;
        color: #74899b
    }

    .pb-season-award {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #e7edf3
    }

    .pb-season-award:last-child {
        border: 0
    }

    .pb-season-award__number {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        display: grid;
        place-items: center;
        background: #edf1fa;
        color: #405a93;
        font-weight: 800;
        flex-shrink: 0
    }

    .pb-season-award strong {
        display: block;
        color: #263b59;
        overflow-wrap: anywhere
    }

    .pb-season-award small {
        display: block;
        color: #536783;
        font-size: 11px;
        overflow-wrap: anywhere
    }

    @media(max-width:760px) {
        .pb-season-scroll-hint {
            display: block
        }

        .pb-season-card {
            padding: 12px
        }

        .pb-season-tabs {
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }

        .pb-season-summary {
            gap: 6px
        }

        .pb-season-metric {
            padding: 10px
        }

        .pb-season-fields {
            gap: 8px
        }
    }

    @media(max-width:600px) {
        .pb-season-hero {
            padding: 10px 12px;
            border-radius: 12px;
            gap: 6px
        }

        .pb-season-hero__eyebrow {
            font-size: 8px
        }

        .pb-season-hero h2 {
            font-size: clamp(19px, 5.5vw, 25px)
        }

        .pb-season-hero p {
            font-size: 10px
        }

        .pb-season-hero__decoration {
            display: none
        }

        .pb-season-hero__button {
            padding: 8px;
            min-height: 44px;
            min-width: 44px
        }

        .pb-season-hero__button-text {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip-path: inset(50%);
            white-space: nowrap
        }

        .pb-season-buttons {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }

        .pb-season-buttons .adm-btn {
            justify-content: center
        }

        .pb-season-point {
            padding: 9px
        }

        .pb-season-point input {
            padding: 8px 5px;
            font-size: 12px
        }
    }

    @media(max-width:360px) {
        .pb-season-fields {
            grid-template-columns: 1fr
        }

        .pb-season-metric small {
            font-size: 10px
        }

        .pb-season-point {
            padding: 7px
        }

        .pb-season-point label {
            font-size: 10px
        }
    }
</style>
@endpush
@endonce
<header class="pb-season-hero">
    <div class="pb-season-hero__copy">
        <span class="pb-season-hero__eyebrow">PB ALFA / SEASON MANAGEMENT{{ isset($subheading) ? ' / '.$subheading : ''
            }}</span>
        <h2>{{ $heading }} <span>{{ $accent }}</span></h2>
        <p>{{ $description }}</p>
    </div>
    <div class="pb-season-hero__actions">
        <svg class="pb-season-hero__decoration" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"
            stroke-linecap="round" aria-hidden="true">
            <rect x="3" y="5" width="18" height="16" rx="3" />
            <path d="M7 3v4m10-4v4M3 10h18M7 15h3m4 0h3M7 18h3" />
        </svg>
        @if($actionDisabled ?? false)
        <button class="pb-season-hero__button" type="button" disabled title="{{ $actionReason ?? 'Belum tersedia' }}"
            aria-label="{{ $actionLabel }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="5" y="11" width="14" height="10" rx="2" />
                <path d="M8 11V7a4 4 0 0 1 8 0v4" />
            </svg><span class="pb-season-hero__button-text">{{ $actionLabel }}</span>
        </button>
        @else
        <a class="pb-season-hero__button {{ ($actionIcon ?? 'back') === 'back' ? 'pb-season-hero__button--back' : '' }}"
            href="{{ $actionUrl }}" aria-label="{{ $actionLabel }}" title="{{ $actionLabel }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">@if(($actionIcon ?? 'back') === 'plus')
                <path d="M12 5v14M5 12h14" />@else
                <path d="m12 19-7-7 7-7m-7 7h14" />@endif
            </svg><span class="pb-season-hero__button-text">{{ $actionLabel }}</span>
        </a>
        @endif
    </div>
</header>