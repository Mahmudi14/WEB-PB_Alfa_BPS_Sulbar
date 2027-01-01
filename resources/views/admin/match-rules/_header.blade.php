@once
@push('styles')
<style>
    .pb-rules-page {
        min-width: 0;
        display: grid;
        gap: 14px;
    }

    .pb-rules-page .pb-rules-hero {
        position: relative;
        isolation: isolate;
        box-sizing: border-box;
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 12px;
        width: 100%;
        min-width: 0;
        min-height: 96px;
        padding: 12px 22px;
        border-radius: 15px;
        overflow: hidden;
        color: #fff;
        background: linear-gradient(115deg, #17263d 0%, #253b58 58%, #37466b 100%);
    }

    .pb-rules-page .pb-rules-hero::after {
        content: '';
        position: absolute;
        inset: auto 0 0;
        height: 3px;
        background: linear-gradient(90deg, #4b9bd4, #a5b4fc 68%, #6073a1);
    }

    .pb-rules-page .pb-rules-hero__copy {
        min-width: 0;
    }

    .pb-rules-page .pb-rules-hero__eyebrow {
        display: block;
        color: #b9d9fc;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .09em;
        line-height: 1.4;
    }

    .pb-rules-page .pb-rules-hero h2 {
        margin: 4px 0;
        color: #fff;
        font-size: clamp(23px, 3vw, 32px);
        font-weight: 900;
        line-height: 1.12;
        letter-spacing: -.04em;
        overflow-wrap: anywhere;
    }

    .pb-rules-page .pb-rules-hero h2 span {
        color: #b8caff;
    }

    .pb-rules-page .pb-rules-hero p {
        margin: 0;
        color: #d5e0ef;
        font-size: 11px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .pb-rules-page .pb-rules-hero__decoration {
        position: absolute;
        z-index: -1;
        right: 170px;
        top: 50%;
        transform: translateY(-50%);
        width: 76px;
        height: 76px;
        color: #c8d6ff;
        opacity: .13;
        pointer-events: none;
    }

    .pb-rules-page .pb-rules-hero__action {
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

    .pb-rules-page .pb-rules-hero__action:hover {
        background: #fff;
        color: #203b68;
    }

    .pb-rules-page .pb-rules-hero__action--back {
        background: #ffffff10;
        color: #fff;
        border-color: #8b9bb6;
    }

    .pb-rules-page .pb-rules-hero__action--back:hover {
        background: #ffffff26;
        color: #fff;
    }

    .pb-rules-page .pb-rules-hero__action:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 3px;
    }

    .pb-rules-page .pb-rules-hero__action svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .pb-rules-page .pb-rules-card {
        min-width: 0;
        padding: 20px;
        border-radius: 14px;
    }

    .pb-rules-page .pb-rules-heading {
        margin-bottom: 14px;
    }

    .pb-rules-page .pb-rules-heading h3 {
        margin: 0 0 4px;
        font-size: 18px;
        color: #173b5a;
        line-height: 1.3;
    }

    .pb-rules-page .pb-rules-heading p {
        margin: 0;
        color: #63778b;
        font-size: 12px;
        line-height: 1.5;
    }

    .pb-rules-page .pb-rules-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .pb-rules-page .pb-rules-point {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 9px;
        min-width: 0;
        padding: 15px;
        border: 1px solid var(--rule-border);
        background: var(--rule-bg);
        border-radius: 12px;
        color: var(--rule-text);
    }

    .pb-rules-page .pb-rules-point--win {
        --rule-bg: #eef8f1;
        --rule-border: #d2e8da;
        --rule-text: #21693e;
    }

    .pb-rules-page .pb-rules-point--draw {
        --rule-bg: #fff7e8;
        --rule-border: #f1dfb7;
        --rule-text: #8d5d18;
    }

    .pb-rules-page .pb-rules-point--loss {
        --rule-bg: #fff0f0;
        --rule-border: #efd6d6;
        --rule-text: #a23d48;
    }

    .pb-rules-page .pb-rules-point__label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 800;
    }

    .pb-rules-page .pb-rules-point__icon {
        display: inline-grid;
        place-items: center;
        width: 29px;
        height: 29px;
        flex: 0 0 29px;
        border-radius: 8px;
        background: #ffffffb0;
    }

    .pb-rules-page .pb-rules-point__icon svg {
        width: 17px;
        height: 17px;
    }

    .pb-rules-page .pb-rules-point__value {
        font-size: clamp(24px, 3vw, 32px);
        line-height: 1.2;
        font-weight: 850;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere;
    }

    .pb-rules-page .pb-rules-point small {
        color: var(--rule-text);
        font-size: 11px;
        line-height: 1.4;
    }

    .pb-rules-page .pb-rules-info {
        padding: 14px 16px;
        background: #edf1fa;
        color: #40536e;
        border: 1px solid #d8e0f1;
        border-radius: 11px;
    }

    .pb-rules-page .pb-rules-info h4 {
        margin: 0 0 6px;
        font-size: 13px;
        color: #263b59;
    }

    .pb-rules-page .pb-rules-info p {
        margin: 0;
        font-size: 12px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .pb-rules-page .pb-rules-info p+p {
        margin-top: 7px;
    }

    .pb-rules-page .pb-rules-form {
        display: grid;
        gap: 14px;
    }

    .pb-rules-page .pb-rules-form .adm-field {
        min-width: 0;
        margin: 0;
    }

    .pb-rules-page .pb-rules-form .adm-input {
        box-sizing: border-box;
        width: 100%;
        min-width: 0;
        min-height: 44px;
        font-size: 16px;
        font-variant-numeric: tabular-nums;
    }

    .pb-rules-page .pb-rules-form .adm-field-error {
        color: #a23d48;
        overflow-wrap: anywhere;
    }

    .pb-rules-page .pb-rules-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .pb-rules-page .pb-rules-actions .adm-btn {
        min-height: 44px;
    }

    @media (max-width: 900px) {
        .pb-rules-page .pb-rules-grid {
            gap: 8px;
        }

        .pb-rules-page .pb-rules-point {
            padding: 12px;
        }
    }

    @media (max-width: 600px) {
        .pb-rules-page {
            gap: 10px;
        }

        .pb-rules-page .pb-rules-hero {
            min-height: 96px;
            padding: 10px 12px;
            gap: 8px;
            border-radius: 12px;
        }

        .pb-rules-page .pb-rules-hero h2 {
            font-size: clamp(19px, 5.5vw, 25px);
            margin: 3px 0;
        }

        .pb-rules-page .pb-rules-hero__eyebrow {
            font-size: 8px;
            letter-spacing: .065em;
        }

        .pb-rules-page .pb-rules-hero p {
            font-size: 10px;
        }

        .pb-rules-page .pb-rules-hero__decoration {
            display: none;
        }

        .pb-rules-page .pb-rules-hero__action {
            width: 44px;
            min-width: 44px;
            min-height: 44px;
            padding: 0;
            box-sizing: border-box;
        }

        .pb-rules-page .pb-rules-hero__action-label {
            display: none;
        }

        .pb-rules-page .pb-rules-hero__action svg {
            width: 18px;
            height: 18px;
        }

        .pb-rules-page .pb-rules-card {
            padding: 13px;
            border-radius: 12px;
        }

        .pb-rules-page .pb-rules-heading {
            margin-bottom: 10px;
        }

        .pb-rules-page .pb-rules-heading h3 {
            font-size: 16px;
        }

        .pb-rules-page .pb-rules-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .pb-rules-page .pb-rules-grid--read .pb-rules-point {
            grid-template-columns: minmax(0, 1fr) minmax(0, 45%);
            align-items: center;
            gap: 4px 8px;
        }

        .pb-rules-page .pb-rules-grid--read .pb-rules-point__value {
            grid-column: 2;
            grid-row: 1 / span 2;
            text-align: right;
            font-size: 25px;
        }

        .pb-rules-page .pb-rules-grid--read .pb-rules-point small {
            grid-column: 1;
        }

        .pb-rules-page .pb-rules-actions {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 8px;
        }

        .pb-rules-page .pb-rules-actions .adm-btn {
            width: 100%;
            white-space: normal;
            text-align: center;
        }

        .pb-rules-page .pb-rules-info {
            padding: 12px;
        }
    }
</style>
@endpush
@endonce

<header class="pb-rules-hero">
    <div class="pb-rules-hero__copy">
        <span class="pb-rules-hero__eyebrow">PB ALFA / MATCH MANAGEMENT / RULES{{ $editing ? ' / EDIT' : '' }}</span>
        <h2>{{ $editing ? 'EDIT ATURAN' : 'ATURAN' }} <span>PERTANDINGAN.</span></h2>
        <p>{{ $editing ? 'Perbarui aturan poin musim berjalan.' : 'Ketentuan perolehan poin Ranking Global PB Alfa.' }}
        </p>
    </div>
    <svg class="pb-rules-hero__decoration" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M4 6h16M4 12h16M4 18h16" />
        <circle cx="8" cy="6" r="2" fill="#253b58" />
        <circle cx="16" cy="12" r="2" fill="#253b58" />
        <circle cx="10" cy="18" r="2" fill="#253b58" />
    </svg>
    @if($editing || \App\Models\Season::activeOrNull())
    <a href="{{ route($editing ? 'admin.match-rules.index' : 'admin.match-rules.edit') }}"
        class="pb-rules-hero__action {{ $editing ? 'pb-rules-hero__action--back' : '' }}"
        aria-label="{{ $editing ? 'Kembali ke aturan pertandingan' : 'Edit Aturan' }}"
        title="{{ $editing ? 'Kembali' : 'Edit Aturan' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
            stroke-linejoin="round" aria-hidden="true">
            @if($editing)
            <path d="m12 19-7-7 7-7M5 12h14" />
            @else
            <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z" />
            @endif
        </svg>
        <span class="pb-rules-hero__action-label">{{ $editing ? 'Kembali' : 'Edit Aturan' }}</span>
    </a>
    @endif
</header>