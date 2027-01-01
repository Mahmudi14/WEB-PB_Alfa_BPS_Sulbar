{{-- Komponen header bersama modul pertandingan admin. --}}
@once
@push('styles')
<style>
    .pb-match-admin .pb-admin-hero {
        position: relative;
        isolation: isolate;
        box-sizing: border-box;
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 14px;
        width: 100%;
        min-width: 0;
        min-height: 96px;
        padding: 12px 22px;
        border-radius: 15px;
        overflow: hidden;
        background: linear-gradient(115deg, #17263d 0%, #253b58 58%, #37466b 100%);
        color: #fff;
    }

    .pb-match-admin .pb-admin-hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        inset: auto 0 0;
        height: 3px;
        background: linear-gradient(90deg, #4b9bd4, #a5b4fc 68%, #6073a1);
    }

    .pb-match-admin .pb-admin-hero__copy {
        min-width: 0;
    }

    .pb-match-admin .pb-admin-hero__eyebrow {
        display: block;
        color: #b9d9fc;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .09em;
        line-height: 1.4;
    }

    .pb-match-admin .pb-admin-hero h2 {
        margin: 4px 0;
        color: #fff;
        font-size: clamp(23px, 3vw, 32px);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.12;
        overflow-wrap: anywhere;
    }

    .pb-match-admin .pb-admin-hero h2 span {
        color: #b8caff;
    }

    .pb-match-admin .pb-admin-hero p {
        margin: 0;
        color: #d5e0ef;
        font-size: 11px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .pb-match-admin .pb-admin-hero__decoration {
        position: absolute;
        z-index: -1;
        right: 195px;
        top: 50%;
        transform: translateY(-50%);
        width: 84px;
        height: 84px;
        color: #c8d6ff;
        opacity: .13;
        pointer-events: none;
    }

    .pb-match-admin .pb-admin-hero__add {
        min-height: 40px;
        padding: 9px 14px;
        gap: 7px;
        border: 1px solid #c4d5ff;
        border-radius: 9px;
        background: #e0e9ff;
        color: #203b68;
        font-size: 12px;
        text-align: center;
        text-decoration: none;
    }

    .pb-match-admin .pb-admin-hero__add:hover {
        background: #fff;
        color: #203b68;
    }

    .pb-match-admin .pb-admin-hero__add:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 3px;
    }

    .pb-match-admin .pb-admin-hero__add svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    @media (max-width: 600px) {
        .pb-match-admin .pb-admin-hero {
            min-height: 96px;
            padding: 10px 12px;
            gap: 8px;
            border-radius: 12px;
        }

        .pb-match-admin .pb-admin-hero h2 {
            font-size: clamp(19px, 5.5vw, 25px);
            margin: 3px 0;
        }

        .pb-match-admin .pb-admin-hero__eyebrow {
            font-size: 8px;
            letter-spacing: .065em;
        }

        .pb-match-admin .pb-admin-hero p {
            font-size: 10px;
        }

        .pb-match-admin .pb-admin-hero__decoration {
            display: none;
        }

        .pb-match-admin .pb-admin-hero__add {
            min-height: 44px;
            max-width: 91px;
            padding: 6px 7px;
            gap: 4px;
            font-size: 10px;
            white-space: normal;
        }

        .pb-match-admin .pb-admin-hero__add svg {
            width: 13px;
            height: 13px;
        }
    }


    .pb-match-admin .pb-admin-hero__actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        min-width: 0;
    }

    .pb-match-admin .pb-admin-hero__back {
        border-color: #8b9bb6;
        background: #ffffff10;
        color: #fff;
    }

    .pb-match-admin .pb-admin-hero__back:hover {
        background: #ffffff26;
        color: #fff;
    }

    .pb-match-admin .pb-admin-hero--two-actions .pb-admin-hero__decoration {
        right: 270px;
    }

    @media (max-width: 600px) {
        .pb-match-admin .pb-admin-hero__actions {
            gap: 5px;
        }

        .pb-match-admin .pb-admin-hero--two-actions .pb-admin-hero__add {
            width: 44px;
            min-width: 44px;
            min-height: 44px;
            padding: 0;
        }

        .pb-match-admin .pb-admin-hero--two-actions .pb-admin-hero__add svg {
            width: 18px;
            height: 18px;
        }

        .pb-match-admin .pb-admin-hero--two-actions .pb-admin-hero__action-label {
            display: none;
        }
    }

    .pb-match-admin .pb-admin-hero {
        margin-bottom: 16px;
    }

    .pb-match-admin .pb-admin-hero__actions {
        flex-wrap: nowrap;
    }

    .pb-match-admin .pb-admin-hero__add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
    }

    .pb-match-admin .pb-admin-hero__decoration {
        width: auto;
        height: auto;
        font-size: 64px;
        font-weight: 900;
        font-style: italic;
        line-height: 1;
    }

    .pb-match-admin .pb-admin-hero h2 {
        overflow-wrap: normal;
    }

    .pb-match-admin .pb-admin-hero__locked {
        color: #ffe1b2;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .pb-match-admin .pb-admin-hero__locked svg {
        width: 16px;
        height: 16px;
    }

    @media (max-width: 600px) {
        .pb-match-admin .pb-admin-hero {
            margin-bottom: 12px;
        }

        .pb-match-admin .pb-admin-hero h2 {
            font-size: clamp(16px, 4.8vw, 21px);
        }

        .pb-match-admin .pb-admin-hero__add {
            width: 44px;
            min-width: 44px;
            min-height: 44px;
            padding: 0;
        }

        .pb-match-admin .pb-admin-hero__add svg {
            width: 19px;
            height: 19px;
        }

        .pb-match-admin .pb-admin-hero__action-label {
            display: none;
        }

        .pb-match-admin .pb-admin-hero__locked {
            font-size: 10px;
        }

        .pb-match-admin .pb-admin-hero__locked span {
            display: none;
        }
    }

    /* Form dan detail: hanya tampilan, tidak mengubah input/validasi. */
    .pb-match-admin .adm-match-form-card {
        padding: 18px;
        margin-bottom: 12px;
    }

    .pb-match-admin .adm-match-form-grid,
    .pb-match-admin .adm-match-teams,
    .pb-match-admin .adm-match-score-grid {
        gap: 12px;
    }

    .pb-match-admin .adm-match-team {
        padding: 14px;
    }

    .pb-match-admin .adm-match-team__heading {
        margin-bottom: 12px;
        padding-bottom: 8px;
    }

    .pb-match-admin .adm-match-score-box {
        min-height: 116px;
        padding: 12px;
        border-radius: 10px;
    }

    .pb-match-admin .adm-match-score-box__title {
        margin-bottom: 8px;
    }

    .pb-match-admin .adm-match-score-box__inputs {
        gap: 5px;
    }

    .pb-match-admin .adm-match-score-box__inputs input,
    .pb-match-admin .adm-match-score-box--cock .adm-input {
        height: 44px;
        font-size: 18px;
    }

    .pb-match-admin .adm-match-score-box>small {
        margin-top: 8px;
        text-align: center;
    }

    .pb-match-admin .adm-match-preview {
        margin-top: 12px;
        padding: 10px;
    }

    .pb-match-admin .adm-match-form-actions {
        margin-top: 12px;
    }

    .pb-match-admin .adm-match-detail {
        padding: 18px;
        margin-bottom: 12px;
    }

    .pb-match-admin .adm-match-detail__meta {
        padding-bottom: 12px;
        gap: 8px;
    }

    .pb-match-admin .adm-match-versus {
        padding: 18px 0;
        gap: 10px;
    }

    .pb-match-admin .adm-match-versus__team>span {
        margin-bottom: 7px;
    }

    .pb-match-admin .adm-match-detail__result {
        padding: 12px;
        background: #edf1fa;
    }

    .pb-match-admin .adm-match-detail-grid {
        gap: 12px;
    }

    .pb-match-admin .adm-match-section-card {
        padding: 16px;
    }

    .pb-match-admin .adm-match-score-line {
        padding: 10px 12px;
    }

    .pb-match-admin .adm-match-score-line strong {
        font-size: 18px;
    }

    .pb-match-admin .adm-match-cock-total {
        margin-top: 10px;
    }

    .pb-match-admin .adm-match-cock-total strong {
        font-size: 34px;
    }

    @media(max-width: 600px) {

        .pb-match-admin .adm-match-form-card,
        .pb-match-admin .adm-match-detail,
        .pb-match-admin .adm-match-section-card {
            padding: 12px;
        }

        .pb-match-admin .adm-match-team {
            padding: 10px;
        }

        .pb-match-admin .adm-match-score-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 7px;
        }

        .pb-match-admin .adm-match-score-box {
            min-height: 104px;
            padding: 8px;
        }

        .pb-match-admin .adm-match-score-box--cock {
            grid-column: 1/-1;
        }

        .pb-match-admin .adm-match-score-box__inputs input {
            width: min(64px, 42%);
        }

        .pb-match-admin .adm-match-score-box__inputs>span {
            font-size: 15px;
        }

        .pb-match-admin .adm-match-versus {
            grid-template-columns: minmax(0, 1fr) 32px minmax(0, 1fr);
            gap: 5px;
            padding: 16px 0;
        }

        .pb-match-admin .adm-match-versus__center {
            width: 30px;
            height: 30px;
            font-size: 10px;
        }

        .pb-match-admin .adm-match-versus__team h3 {
            font-size: 13px;
        }

        .pb-match-admin .adm-match-form-actions .adm-btn {
            min-width: 0;
            white-space: normal;
            text-align: center;
        }

        .pb-match-admin .adm-match-locked-info {
            gap: 6px;
        }

        .pb-match-admin .adm-match-locked-info>div {
            padding: 9px;
        }
    }
</style>
@endpush
@endonce
<header class="pb-admin-hero {{ !empty($heroBackUrl) && !empty($heroActionUrl) ? 'pb-admin-hero--two-actions' : '' }}">
    <div class="pb-admin-hero__copy">
        <span class="pb-admin-hero__eyebrow">PB ALFA / {{ $heroEyebrow }}</span>
        <h2>{{ $heroTitle }} <span>{{ $heroAccent ?? 'PERTANDINGAN.' }}</span></h2>
        <p>{{ $heroDescription }}</p>
    </div>
    <span class="pb-admin-hero__decoration" aria-hidden="true">VS</span>
    <div class="pb-admin-hero__actions">
        @if(!empty($heroBackUrl))
        <a href="{{ $heroBackUrl }}" class="adm-btn pb-admin-hero__add pb-admin-hero__back" aria-label="Kembali"
            title="Kembali">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="m12 19-7-7 7-7M5 12h14" />
            </svg>
            <span class="pb-admin-hero__action-label">Kembali</span>
        </a>
        @endif
        @if(!empty($heroActionUrl))
        <a href="{{ $heroActionUrl }}" class="adm-btn pb-admin-hero__add" aria-label="{{ $heroActionLabel }}"
            title="{{ $heroActionLabel }}">
            @if(($heroActionIcon ?? 'plus') === 'edit')
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z" />
            </svg>
            @else
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            @endif
            <span class="pb-admin-hero__action-label">{{ $heroActionLabel }}</span>
        </a>
        @elseif(!empty($heroLocked))
        <span class="pb-admin-hero__locked" role="img" aria-label="Pertandingan terkunci"
            title="Pertandingan terkunci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 11h14v10H5zM8 11V7a4 4 0 0 1 8 0v4" />
            </svg><span>Terkunci</span></span>
        @endif
    </div>
</header>