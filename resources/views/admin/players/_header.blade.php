{{-- Header bersama halaman tambah, edit, dan detail pemain admin. --}}
@once
@push('styles')
<style>
    .pb-admin-hero-scope .pb-admin-hero {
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

    .pb-admin-hero-scope .pb-admin-hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        inset: auto 0 0;
        height: 3px;
        background: linear-gradient(90deg, #4b9bd4, #a5b4fc 68%, #6073a1);
    }

    .pb-admin-hero-scope .pb-admin-hero__copy {
        min-width: 0;
    }

    .pb-admin-hero-scope .pb-admin-hero__eyebrow {
        display: block;
        color: #b9d9fc;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .09em;
        line-height: 1.4;
    }

    .pb-admin-hero-scope .pb-admin-hero h2 {
        margin: 4px 0;
        color: #fff;
        font-size: clamp(23px, 3vw, 32px);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.12;
        overflow-wrap: anywhere;
    }

    .pb-admin-hero-scope .pb-admin-hero h2 span {
        color: #b8caff;
    }

    .pb-admin-hero-scope .pb-admin-hero p {
        margin: 0;
        color: #d5e0ef;
        font-size: 11px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .pb-admin-hero-scope .pb-admin-hero__decoration {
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

    .pb-admin-hero-scope .pb-admin-hero__add {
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

    .pb-admin-hero-scope .pb-admin-hero__add:hover {
        background: #fff;
        color: #203b68;
    }

    .pb-admin-hero-scope .pb-admin-hero__add:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 3px;
    }

    .pb-admin-hero-scope .pb-admin-hero__add svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    @media (max-width: 600px) {
        .pb-admin-hero-scope .pb-admin-hero {
            min-height: 96px;
            padding: 10px 12px;
            gap: 8px;
            border-radius: 12px;
        }

        .pb-admin-hero-scope .pb-admin-hero h2 {
            font-size: clamp(19px, 5.5vw, 25px);
            margin: 3px 0;
        }

        .pb-admin-hero-scope .pb-admin-hero__eyebrow {
            font-size: 8px;
            letter-spacing: .065em;
        }

        .pb-admin-hero-scope .pb-admin-hero p {
            font-size: 10px;
        }

        .pb-admin-hero-scope .pb-admin-hero__decoration {
            display: none;
        }

        .pb-admin-hero-scope .pb-admin-hero__add {
            min-height: 44px;
            max-width: 91px;
            padding: 6px 7px;
            gap: 4px;
            font-size: 10px;
            white-space: normal;
        }

        .pb-admin-hero-scope .pb-admin-hero__add svg {
            width: 13px;
            height: 13px;
        }
    }


    .pb-admin-hero-scope .pb-admin-hero__actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        min-width: 0;
    }

    .pb-admin-hero-scope .pb-admin-hero__back {
        border-color: #8b9bb6;
        background: #ffffff10;
        color: #fff;
    }

    .pb-admin-hero-scope .pb-admin-hero__back:hover {
        background: #ffffff26;
        color: #fff;
    }

    .pb-admin-hero-scope .pb-admin-hero--two-actions .pb-admin-hero__decoration {
        right: 270px;
    }

    @media (max-width: 600px) {
        .pb-admin-hero-scope .pb-admin-hero__actions {
            gap: 5px;
        }

        .pb-admin-hero-scope .pb-admin-hero--two-actions .pb-admin-hero__add {
            width: 44px;
            min-width: 44px;
            min-height: 44px;
            padding: 0;
        }

        .pb-admin-hero-scope .pb-admin-hero--two-actions .pb-admin-hero__add svg {
            width: 18px;
            height: 18px;
        }

        .pb-admin-hero-scope .pb-admin-hero--two-actions .pb-admin-hero__action-label {
            display: none;
        }
    }
</style>
@endpush
@endonce

<header class="pb-admin-hero {{ !empty($heroEditUrl) ? 'pb-admin-hero--two-actions' : '' }}">
    <div class="pb-admin-hero__copy">
        <span class="pb-admin-hero__eyebrow">PB ALFA / {{ $heroEyebrow }}</span>
        <h2>{{ $heroTitle }} <span>PEMAIN.</span></h2>
        <p>{{ $heroDescription }}</p>
    </div>
    <svg class="pb-admin-hero__decoration" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.15"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 2 21 6v6c0 5-5 9-9 10-4-1-9-5-9-10V6l9-4Z" />
        <circle cx="12" cy="9" r="2.5" />
        <path d="M7.5 16v-1a4.5 4.5 0 0 1 9 0v1" />
    </svg>
    <div class="pb-admin-hero__actions">
        <a href="{{ $heroBackUrl }}" class="adm-btn pb-admin-hero__add pb-admin-hero__back" aria-label="Kembali"
            title="Kembali">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="m12 19-7-7 7-7M5 12h14" />
            </svg>
            <span class="pb-admin-hero__action-label">Kembali</span>
        </a>
        @if(!empty($heroEditUrl))
        <a href="{{ $heroEditUrl }}" class="adm-btn pb-admin-hero__add" aria-label="Edit Pemain" title="Edit Pemain">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z" />
            </svg>
            <span class="pb-admin-hero__action-label">Edit Pemain</span>
        </a>
        @endif
    </div>
</header>