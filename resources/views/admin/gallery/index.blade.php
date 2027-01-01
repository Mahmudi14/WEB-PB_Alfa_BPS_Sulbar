@extends('layouts.admin')

@section('title', 'Galeri Klub - Admin PB Alfa')
@section('page_title', 'Galeri Klub')

@push('styles')
<style>
    .pb-ga-admin .pb-ga-hero {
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

    .pb-ga-admin .pb-ga-hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        inset: auto 0 0;
        height: 3px;
        background: linear-gradient(90deg, #4b9bd4, #a5b4fc 68%, #6073a1);
    }

    .pb-ga-admin .pb-ga-hero__copy {
        min-width: 0;
    }

    .pb-ga-admin .pb-ga-hero__eyebrow {
        display: block;
        color: #b9d9fc;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .09em;
        line-height: 1.4;
    }

    .pb-ga-admin .pb-ga-hero h2 {
        margin: 4px 0;
        color: #fff;
        font-size: clamp(23px, 3vw, 32px);
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1.12;
        overflow-wrap: anywhere;
    }

    .pb-ga-admin .pb-ga-hero h2 span {
        color: #b8caff;
    }

    .pb-ga-admin .pb-ga-hero p {
        margin: 0;
        color: #d5e0ef;
        font-size: 11px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .pb-ga-admin .pb-ga-hero__decoration {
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

    .pb-ga-admin .pb-ga-hero__button {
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

    .pb-ga-admin .pb-ga-hero__button:hover {
        background: #fff;
        color: #203b68;
    }

    .pb-ga-admin .pb-ga-hero__button--secondary {
        border-color: #8b9bb6;
        background: #ffffff10;
        color: #fff;
    }

    .pb-ga-admin .pb-ga-hero__button--secondary:hover {
        background: #ffffff26;
        color: #fff;
    }

    .pb-ga-admin .pb-ga-hero__button:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 3px;
    }

    .pb-ga-admin .pb-ga-hero__button svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .pb-ga-admin .pb-ga-hero__actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .pb-ga-admin .pb-ga-hero__button {
        box-sizing: border-box;
    }

    /* Capacity and collection: visual changes only. */
    .pb-ga-admin .adm-ga-summary {
        padding: 12px 16px;
        margin-bottom: 14px;
        gap: 12px;
        background: #edf1fa;
        border-color: #d8e0f1;
        border-radius: 13px;
    }

    .pb-ga-admin .adm-ga-summary__icon {
        background: #dce5fa;
        color: #405a93;
        width: 38px;
        height: 38px;
        flex-basis: 38px;
    }

    .pb-ga-admin .adm-ga-summary__text {
        overflow-wrap: anywhere;
    }

    .pb-ga-admin .adm-ga-summary__text strong {
        color: #263b59;
    }

    .pb-ga-admin .adm-ga-summary__text span {
        color: #536783;
    }

    .pb-ga-admin .adm-ga-progress {
        width: 160px;
        flex: 0 0 160px;
        background: #dce4f3;
    }

    .pb-ga-admin .adm-ga-progress>span {
        background: #536fa5;
    }

    .pb-ga-admin .adm-ga-layout {
        grid-template-columns: minmax(250px, 300px) minmax(0, 1fr);
        gap: 14px;
    }

    .pb-ga-admin .adm-ga-upload,
    .pb-ga-admin .adm-ga-collection {
        padding: 16px;
        border-radius: 14px;
    }

    .pb-ga-admin .adm-ga-section-heading {
        margin-bottom: 14px;
    }

    .pb-ga-admin .adm-ga-section-heading__eyebrow {
        color: #536fa5;
        margin-bottom: 4px;
    }

    .pb-ga-admin .adm-ga-section-heading h3 {
        font-size: 18px;
        margin-bottom: 4px;
    }

    .pb-ga-admin .adm-ga-section-heading p {
        line-height: 1.5;
    }

    .pb-ga-admin .adm-ga-drop {
        background: #f5f7fc;
        border-color: #b8c8e4;
        border-radius: 11px;
    }

    .pb-ga-admin .adm-ga-drop:hover,
    .pb-ga-admin .adm-ga-drop.is-dragging {
        background: #edf1fa;
        border-color: #7189bd;
    }

    .pb-ga-admin .adm-ga-drop label {
        min-height: 156px;
        padding: 12px;
        gap: 6px;
    }

    .pb-ga-admin .adm-ga-drop__icon {
        width: 42px;
        height: 42px;
        margin: 0;
        border-radius: 10px;
        background: #dce5fa;
        color: #405a93;
    }

    .pb-ga-admin .adm-ga-drop__icon svg {
        width: 22px;
        height: 22px;
    }

    .pb-ga-admin .adm-ga-drop__choose {
        margin-top: 2px;
        background: #e0e9ff;
        color: #203b68;
    }

    .pb-ga-admin .adm-ga-preview {
        margin-top: 10px;
        padding: 8px;
    }

    .pb-ga-admin .adm-ga-caption-field {
        margin-top: 14px;
    }

    .pb-ga-admin .adm-ga-caption-field .adm-textarea {
        min-height: 72px;
    }

    .pb-ga-admin .adm-ga-upload__notes {
        padding: 10px;
        margin-top: 10px;
        gap: 3px;
    }

    .pb-ga-admin .adm-ga-upload__notes span {
        color: #536783;
    }

    .pb-ga-admin .adm-ga-upload__submit {
        margin-top: 12px;
        min-height: 44px;
    }

    .pb-ga-admin .adm-ga-collection__heading {
        gap: 8px;
    }

    .pb-ga-admin .adm-ga-collection__count {
        background: #edf1fa;
        color: #405a93;
    }

    .pb-ga-admin .adm-ga-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        align-items: start;
    }

    .pb-ga-admin .adm-ga-photo {
        border-radius: 10px;
    }

    .pb-ga-admin .adm-ga-photo__media {
        aspect-ratio: 16 / 10;
    }

    .pb-ga-admin .adm-ga-photo__view {
        right: 6px;
        bottom: 6px;
        padding: 4px 7px;
        border-radius: 5px;
    }

    .pb-ga-admin .adm-ga-photo__content {
        padding: 10px;
    }

    .pb-ga-admin .adm-ga-photo__number {
        margin-bottom: 5px;
        gap: 4px;
        flex-wrap: wrap;
    }

    .pb-ga-admin .adm-ga-photo__content h4 {
        font-size: 12px;
        line-height: 1.45;
        margin-bottom: 4px;
    }

    .pb-ga-admin .adm-ga-photo__meta {
        overflow-wrap: anywhere;
        color: #63778b;
    }

    .pb-ga-admin .adm-ga-photo__editor {
        margin-top: 8px;
    }

    .pb-ga-admin .adm-ga-photo__editor summary {
        min-height: 36px;
        gap: 4px;
        line-height: 1.35;
    }

    .pb-ga-admin .adm-ga-photo__editor .adm-btn {
        width: 100%;
        white-space: normal;
        text-align: center;
    }

    .pb-ga-admin .adm-ga-photo__content>form {
        padding-top: 7px;
    }

    .pb-ga-admin .adm-ga-photo__delete {
        width: 100%;
        min-height: 34px;
    }

    .pb-ga-admin .adm-ga-full {
        padding: 22px 12px;
        gap: 8px;
    }

    .pb-ga-admin .adm-ga-full__icon svg {
        width: 26px;
        height: 26px;
    }

    .pb-ga-admin .adm-ga-empty {
        min-height: 200px;
        padding: 24px 12px;
    }

    .pb-ga-admin .adm-ga-photo a:focus-visible,
    .pb-ga-admin .adm-ga-photo summary:focus-visible,
    .pb-ga-admin .adm-ga-photo button:focus-visible {
        outline: 2px solid #536fa5;
        outline-offset: -2px;
    }

    @media (max-width: 1250px) {
        .pb-ga-admin .adm-ga-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 1050px) {
        .pb-ga-admin .adm-ga-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .pb-ga-admin .adm-ga-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .pb-ga-admin .pb-ga-hero {
            padding: 10px 12px;
            gap: 8px;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .pb-ga-admin .pb-ga-hero h2 {
            font-size: clamp(19px, 5.5vw, 25px);
            margin: 3px 0;
        }

        .pb-ga-admin .pb-ga-hero__eyebrow {
            font-size: 8px;
            letter-spacing: .065em;
        }

        .pb-ga-admin .pb-ga-hero p {
            font-size: 10px;
        }

        .pb-ga-admin .pb-ga-hero__decoration {
            display: none;
        }

        .pb-ga-admin .pb-ga-hero__button {
            width: 44px;
            min-width: 44px;
            min-height: 44px;
            padding: 0;
        }

        .pb-ga-admin .pb-ga-hero__button-label {
            display: none;
        }

        .pb-ga-admin .adm-ga-summary {
            padding: 10px 12px;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .pb-ga-admin .adm-ga-progress {
            width: 100%;
            flex: 0 0 100%;
            height: 6px;
        }

        .pb-ga-admin .adm-ga-layout {
            gap: 12px;
        }

        .pb-ga-admin .adm-ga-upload,
        .pb-ga-admin .adm-ga-collection {
            padding: 12px;
        }

        .pb-ga-admin .adm-ga-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .pb-ga-admin .adm-ga-photo__media {
            aspect-ratio: 4 / 3;
        }

        .pb-ga-admin .adm-ga-photo__content {
            padding: 8px;
        }

        .pb-ga-admin .adm-ga-photo__editor summary,
        .pb-ga-admin .adm-ga-photo__delete {
            min-height: 44px;
        }

        .pb-ga-admin .adm-ga-photo__editor .adm-btn {
            min-height: 44px;
            padding: 6px;
        }

        .pb-ga-admin .adm-ga-photo__editor textarea {
            width: 100%;
            min-width: 0;
            font-size: 16px;
        }

        .pb-ga-admin .adm-ga-caption-field textarea {
            font-size: 16px;
        }

        .pb-ga-admin .adm-ga-drop__choose {
            min-height: 44px;
        }
    }

    @media (max-width: 359px) {
        .pb-ga-admin .adm-ga-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .pb-ga-admin .adm-ga-photo__media {
            aspect-ratio: 16 / 10;
        }
    }
</style>
@endpush

@section('content')

<div class="adm-page adm-ga-page pb-ga-admin">

    <header class="pb-ga-hero">
        <div class="pb-ga-hero__copy">
            <span class="pb-ga-hero__eyebrow">PB ALFA / CLUB GALLERY MANAGEMENT</span>
            <h2>GALERI <span>KLUB.</span></h2>
            <p>Kelola foto kegiatan dan kebersamaan PB Alfa.</p>
        </div>
        <svg class="pb-ga-hero__decoration" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="3" width="18" height="18" rx="3" />
            <circle cx="8.5" cy="8.5" r="1.5" />
            <path d="m21 15-5-5L5 21" />
        </svg>
        <a href="{{ route('home') }}#galeri" target="_blank" rel="noopener noreferrer"
            class="adm-btn pb-ga-hero__button pb-ga-hero__button--secondary" aria-label="Lihat Beranda (tab baru)"
            title="Lihat Beranda">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M13 5h6v6M19 5l-9 9M11 5H5v14h14v-6" />
            </svg>
            <span class="pb-ga-hero__button-label">Lihat Beranda</span>
        </a>
    </header>


    <div class="adm-ga-summary">

        <div class="adm-ga-summary__icon">
            @include(
            'admin.partials.nav-icon',
            ['name' => 'image']
            )
        </div>

        <div class="adm-ga-summary__text">
            <strong>
                {{ $images->count() }} dari {{ $maxImages }} Foto
            </strong>

            <span>
                {{ $remainingSlots > 0
                ? $remainingSlots . ' slot foto masih tersedia'
                : 'Kapasitas galeri sudah penuh' }}
            </span>
        </div>

        <div class="adm-ga-progress" role="progressbar" aria-label="Kapasitas galeri"
            aria-valuenow="{{ $images->count() }}" aria-valuemin="0" aria-valuemax="{{ $maxImages }}">
            <span style="width: {{ min(
                    100,
                    ($images->count() / $maxImages) * 100
                ) }}%"></span>
        </div>

    </div>


    <div class="adm-ga-layout">

        {{-- UPLOAD FOTO --}}

        <section class="adm-card adm-ga-upload">

            <div class="adm-ga-section-heading">

                <span class="adm-ga-section-heading__eyebrow">
                    UPLOAD
                </span>

                <h3>Tambah Foto</h3>

                <p>
                    Unggah dokumentasi terbaru
                    untuk ditampilkan pada beranda.
                </p>

            </div>


            @if($remainingSlots > 0)

            <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data"
                data-single-submit data-admin-gallery-form>

                @csrf

                <div class="adm-ga-drop" data-admin-gallery-drop>

                    <input id="gallery-image" type="file" name="image" accept="image/jpeg,image/png,image/webp"
                        class="adm-ga-file-input" data-admin-gallery-file required>

                    <label for="gallery-image">

                        <span class="adm-ga-drop__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="3" />
                                <circle cx="8.5" cy="8.5" r="1.5" />
                                <path d="m21 15-5-5L5 21" />
                                <path d="m13 17 2-2" />
                            </svg>
                        </span>

                        <strong>
                            Pilih atau seret foto ke sini
                        </strong>

                        <small>
                            JPG, PNG, atau WebP
                        </small>

                        <span class="adm-ga-drop__choose">
                            Pilih Foto
                        </span>

                    </label>

                </div>


                @error('image')
                <small class="adm-field-error" role="alert">{{ $message }}</small>
                @enderror

                <div class="adm-ga-preview" data-admin-gallery-preview hidden>

                    <div class="adm-ga-preview__image">
                        <img data-admin-gallery-preview-image alt="Pratinjau foto yang dipilih">
                    </div>

                    <div class="adm-ga-preview__info">
                        <strong>Foto Dipilih</strong>

                        <span data-admin-gallery-file-name></span>
                    </div>

                </div>


                <div class="adm-field adm-ga-caption-field">

                    <label for="gallery-caption">
                        Keterangan Foto
                    </label>

                    <textarea id="gallery-caption" name="caption" class="adm-textarea" rows="3" maxlength="150"
                        placeholder="Contoh: Latihan bersama PB Alfa...">{{ old('caption') }}</textarea>

                    <small class="adm-field-help">
                        Opsional, maksimal 150 karakter.
                    </small>

                    @error('caption')
                    <small class="adm-field-error">
                        {{ $message }}
                    </small>
                    @enderror

                </div>


                <div class="adm-ga-upload__notes">
                    <span>Ukuran maksimal: 5 MB</span>
                    <span>Dimensi maksimal: 4000 × 4000 px</span>
                    <span>Satu foto untuk setiap unggahan</span>
                </div>


                <button type="submit" class="adm-btn adm-btn--primary adm-ga-upload__submit">
                    Unggah Foto
                </button>

            </form>

            @else

            @error('image')
            <small class="adm-field-error" role="alert">{{ $message }}</small>
            @enderror

            <div class="adm-ga-full">

                <div class="adm-ga-full__icon">
                    @include('admin.partials.nav-icon', ['name' => 'image'])
                </div>

                <strong>Galeri Sudah Penuh</strong>

                <p>
                    Seluruh {{ $maxImages }} slot telah terisi.
                    Hapus foto lama apabila ingin
                    menggantinya dengan dokumentasi baru.
                </p>

            </div>

            @endif

        </section>


        {{-- DAFTAR FOTO --}}

        <section class="adm-card adm-ga-collection">

            <div class="adm-ga-collection__heading">

                <div class="adm-ga-section-heading">

                    <span class="adm-ga-section-heading__eyebrow">
                        COLLECTION
                    </span>

                    <h3>Koleksi Foto</h3>

                    <p>
                        Foto terbaru tampil terlebih dahulu
                        di halaman beranda.
                    </p>

                </div>

                <span class="adm-ga-collection__count">
                    {{ $images->count() }} Foto
                </span>

            </div>


            @if($errors->has('caption'))
            <p class="adm-field-error" role="alert">{{ $errors->first('caption') }}</p>
            @endif

            @if($images->isEmpty())

            <div class="adm-ga-empty">

                <div class="adm-ga-empty__icon">
                    @include(
                    'admin.partials.nav-icon',
                    ['name' => 'image']
                    )
                </div>

                <h4>Belum Ada Foto</h4>

                <p>
                    Unggah foto pertama untuk mulai
                    menampilkan dokumentasi klub
                    di halaman beranda PB Alfa.
                </p>

            </div>

            @else

            <div class="adm-ga-grid">

                @foreach($images as $image)

                <article class="adm-ga-photo">

                    <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank" rel="noopener noreferrer"
                        class="adm-ga-photo__media" title="Lihat foto ukuran penuh">

                        <img src="{{ asset('storage/' . $image->image_path) }}"
                            alt="{{ $image->caption ?: 'Dokumentasi PB Alfa' }}" loading="lazy" decoding="async">

                        <span class="adm-ga-photo__view">
                            Lihat Foto
                        </span>

                    </a>


                    <div class="adm-ga-photo__content">

                        <div class="adm-ga-photo__number">
                            <span>
                                FOTO {{ str_pad(
                                $loop->iteration,
                                2,
                                '0',
                                STR_PAD_LEFT
                                ) }}
                            </span>

                            @if($loop->first)

                            <span class="adm-ga-photo__new">
                                Terbaru
                            </span>

                            @endif
                        </div>

                        <h4>
                            {{ $image->caption
                            ?: 'Dokumentasi PB Alfa' }}
                        </h4>

                        <p class="adm-ga-photo__meta">
                            {{ $image->created_at?->translatedFormat('d M Y') }}
                            ·
                            {{ $image->creator?->name ?? 'Admin' }}
                        </p>


                        <details class="adm-ga-photo__editor">

                            <summary>
                                Ubah Keterangan
                            </summary>

                            <form method="POST" action="{{ route(
                                            'admin.gallery.caption.update',
                                            $image
                                        ) }}" data-single-submit>

                                @csrf
                                @method('PATCH')

                                <label for="gallery-caption-{{ $image->id }}">
                                    Keterangan
                                </label>

                                <textarea id="gallery-caption-{{ $image->id }}" name="caption" class="adm-textarea"
                                    maxlength="150" rows="3"
                                    placeholder="Keterangan foto...">{{ $image->caption }}</textarea>

                                <button type="submit" class="adm-btn adm-btn--secondary">
                                    Simpan Keterangan
                                </button>

                            </form>

                        </details>


                        <form method="POST" action="{{ route(
                                        'admin.gallery.destroy',
                                        $image
                                    ) }}" data-single-submit data-confirm="Hapus foto ini dari Galeri Klub?"
                            data-confirm-title="Hapus Foto Galeri" data-confirm-text="Ya, Hapus">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="adm-ga-photo__delete">
                                Hapus Foto
                            </button>

                        </form>

                    </div>

                </article>

                @endforeach

            </div>

            @endif

        </section>

    </div>

</div>

@endsection