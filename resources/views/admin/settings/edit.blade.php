@extends('layouts.admin')

@section('title', 'Pengaturan Website - Admin PB Alfa')
@section('page_title', 'Pengaturan Website')

@push('styles')
<style>
    .adm-ws-page {
        min-width: 0;
        display: grid;
        gap: 14px;
    }

    .adm-ws-page .pb-ws-hero {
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

    .adm-ws-page .pb-ws-hero::after {
        content: '';
        position: absolute;
        inset: auto 0 0;
        height: 3px;
        background: linear-gradient(90deg, #4b9bd4, #a5b4fc 68%, #6073a1);
    }

    .adm-ws-page .pb-ws-hero__copy {
        min-width: 0;
    }

    .adm-ws-page .pb-ws-hero__eyebrow {
        display: block;
        color: #b9d9fc;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .09em;
        line-height: 1.4;
    }

    .adm-ws-page .pb-ws-hero h2 {
        margin: 4px 0;
        color: #fff;
        font-size: clamp(23px, 3vw, 32px);
        font-weight: 900;
        line-height: 1.12;
        letter-spacing: -.04em;
        overflow-wrap: anywhere;
    }

    .adm-ws-page .pb-ws-hero h2 span {
        color: #b8caff;
    }

    .adm-ws-page .pb-ws-hero p {
        margin: 0;
        color: #d5e0ef;
        font-size: 11px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .adm-ws-page .pb-ws-hero__decoration {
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

    .adm-ws-page .pb-ws-hero__action {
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

    .adm-ws-page .pb-ws-hero__action:hover {
        background: #fff;
        color: #203b68;
    }

    .adm-ws-page .pb-ws-hero__action--back {
        background: #ffffff10;
        color: #fff;
        border-color: #8b9bb6;
    }

    .adm-ws-page .pb-ws-hero__action--back:hover {
        background: #ffffff26;
        color: #fff;
    }

    .adm-ws-page .pb-ws-hero__action:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 3px;
    }

    .adm-ws-page .pb-ws-hero__action svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .adm-ws-page .ws-form {
        display: grid;
        gap: 14px;
        min-width: 0;
    }

    .adm-ws-page .ws-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        align-items: stretch;
    }

    .adm-ws-page .ws-card {
        padding: 18px;
        border-radius: 14px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        min-width: 0;
    }

    .adm-ws-page .ws-head {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .adm-ws-page .ws-number {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        border-radius: 9px;
        background: #e0e9fa;
        color: #405a93;
        font-size: 13px;
        font-weight: 800;
    }

    .adm-ws-page .ws-head h3 {
        color: #263b59;
        font-size: 16px;
        margin: 0 0 3px;
        line-height: 1.25;
    }

    .adm-ws-page .ws-head p,
    .adm-ws-page .ws-help {
        color: #63778b;
        font-size: 12px;
        margin: 0;
        line-height: 1.55;
        overflow-wrap: anywhere;
    }

    .adm-ws-page .ws-status {
        display: flex;
        align-items: center;
        gap: 8px;
        border: 1px solid #d8e0f1;
        background: #f4f6fb;
        border-radius: 9px;
        padding: 10px 12px;
        color: #405a73;
        font-size: 12px;
        font-weight: 700;
    }

    .adm-ws-page .ws-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex: 0 0 8px;
        background: #8295ac;
    }

    .adm-ws-page .ws-status-dot--set {
        background: #39865f;
    }

    .adm-ws-page .ws-image-preview {
        display: grid;
        place-items: center;
        box-sizing: border-box;
        min-width: 0;
        height: 180px;
        padding: 12px;
        border: 1px solid #d8e0f1;
        background: #f4f6fb;
        border-radius: 10px;
        overflow: hidden;
    }

    .adm-ws-page .ws-image-preview img {
        display: block;
        width: 100%;
        height: 100%;
        min-height: 0;
        object-fit: contain;
    }

    .adm-ws-page .ws-image-preview--logo img {
        max-width: 144px;
        max-height: 144px;
    }

    .adm-ws-page .ws-image-preview [hidden] {
        display: none !important;
    }

    .adm-ws-page .ws-image-placeholder {
        display: grid;
        justify-items: center;
        gap: 8px;
        text-align: center;
        color: #63778b;
        font-size: 12px;
    }

    .adm-ws-page .ws-logo-fallback {
        display: grid;
        place-items: center;
        width: 66px;
        height: 66px;
        border-radius: 14px;
        background: #1769aa;
        color: #fff;
        font-size: 25px;
        font-weight: 900;
    }

    .adm-ws-page .ws-preview-icon {
        width: 34px;
        height: 34px;
        color: #8295ac;
    }

    .adm-ws-page .ws-preview-caption {
        color: #63778b;
        font-size: 11px;
        text-align: center;
        margin: -7px 0 0;
        line-height: 1.4;
    }

    .adm-ws-page .ws-field {
        display: grid;
        gap: 6px;
        min-width: 0;
        margin: 0;
    }

    .adm-ws-page .ws-field>label {
        color: #263b59;
        font-size: 13px;
        font-weight: 700;
    }

    .adm-ws-page .ws-field .adm-input,
    .adm-ws-page .ws-field textarea {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .adm-ws-page .ws-field textarea {
        min-height: 160px;
        resize: vertical;
        line-height: 1.65;
    }

    .adm-ws-page .ws-file {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        padding: 8px;
        border: 1px solid #c9d6e5;
        background: #fff;
        border-radius: 9px;
        font: inherit;
        font-size: 12px;
        color: #526780;
    }

    .adm-ws-page .ws-file::file-selector-button {
        padding: 8px 12px;
        border: 0;
        background: #e0e9fa;
        color: #263b59;
        border-radius: 6px;
        font: inherit;
        font-weight: 700;
        cursor: pointer;
        margin-right: 9px;
    }

    .adm-ws-page .ws-remove {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px solid #e5ebf3;
        color: #41536b;
        font-size: 12px;
        cursor: pointer;
    }

    .adm-ws-page .ws-remove input {
        margin: 3px 0 0;
        flex-shrink: 0;
        accent-color: #405a93;
    }

    .adm-ws-page .ws-remove strong,
    .adm-ws-page .ws-toggle strong {
        display: block;
        font-size: 13px;
        color: #263b59;
        margin-bottom: 3px;
    }

    .adm-ws-page .ws-remove small,
    .adm-ws-page .ws-toggle small {
        display: block;
        font-size: 11px;
        color: #63778b;
        line-height: 1.5;
    }

    .adm-ws-page .ws-toggle {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 11px 12px;
        border: 1px solid #d8e0f1;
        background: #f4f6fb;
        border-radius: 9px;
        cursor: pointer;
    }

    .adm-ws-page .ws-toggle input[type="checkbox"] {
        appearance: none;
        -webkit-appearance: none;
        width: 42px;
        height: 24px;
        flex: 0 0 42px;
        margin: 0;
        border: 1px solid #aebed0;
        border-radius: 999px;
        background: #cbd5e1;
        position: relative;
        cursor: pointer;
    }

    .adm-ws-page .ws-toggle input[type="checkbox"]::after {
        content: '';
        position: absolute;
        top: 3px;
        left: 3px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #fff;
        transition: transform .15s ease;
    }

    .adm-ws-page .ws-toggle input[type="checkbox"]:checked {
        background: #405a93;
        border-color: #405a93;
    }

    .adm-ws-page .ws-toggle input[type="checkbox"]:checked::after {
        transform: translateX(18px);
    }

    .adm-ws-page .ws-toggle input[type="checkbox"]:focus-visible,
    .adm-ws-page .ws-file:focus-visible {
        outline: 2px solid #405a93;
        outline-offset: 3px;
    }

    .adm-ws-page .ws-save {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 14px 18px;
        border-radius: 14px;
    }

    .adm-ws-page .ws-save strong {
        color: #263b59;
        font-size: 14px;
    }

    .adm-ws-page .ws-save p {
        margin: 4px 0 0;
        font-size: 12px;
        color: #63778b;
    }

    .adm-ws-page .ws-save .adm-btn {
        flex-shrink: 0;
    }

    .adm-ws-page .ws-errors {
        margin: 0;
    }

    @media(max-width:800px) {
        .adm-ws-page .ws-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media(max-width:540px) {
        .adm-ws-page .pb-ws-hero {
            padding: 12px 14px;
        }

        .adm-ws-page .pb-ws-hero__action {
            width: 40px;
            padding: 0;
        }

        .adm-ws-page .pb-ws-hero__action-label {
            display: none;
        }

        .adm-ws-page .pb-ws-hero__decoration {
            right: 55px;
        }

        .adm-ws-page .ws-card {
            padding: 14px;
            gap: 12px;
        }

        .adm-ws-page .ws-save {
            flex-direction: column;
            align-items: stretch;
            padding: 14px;
        }

        .adm-ws-page .ws-save .adm-btn {
            width: 100%;
        }
    }

    @media(prefers-reduced-motion:reduce) {
        .adm-ws-page .ws-toggle input[type="checkbox"]::after {
            transition: none;
        }
    }
</style>
@endpush

@section('content')
@php
$hasLogo = !empty($settings->logo_path);
$hasAnnouncement = !empty($settings->announcement_image_path);
@endphp
<div class="adm-page adm-ws-page">
    <header class="pb-ws-hero">
        <div class="pb-ws-hero__copy">
            <span class="pb-ws-hero__eyebrow">PB ALFA / WEBSITE MANAGEMENT</span>
            <h2>PENGATURAN <span>WEBSITE.</span></h2>
            <p>Kelola logo, informasi klub, dan pengumuman Beranda.</p>
        </div>
        <svg class="pb-ws-hero__decoration" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="4" width="18" height="16" rx="2" />
            <path d="M3 9h18M7 6.5h.01M10 6.5h.01M7 13h10M7 16h7" />
        </svg>
        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
            class="pb-ws-hero__action pb-ws-hero__action--back" aria-label="Lihat Website (tab baru)"
            title="Lihat Website">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M13 5h6v6M19 5l-9 9M19 13v6H5V5h6" />
            </svg>
            <span class="pb-ws-hero__action-label">Lihat Website</span>
        </a>
    </header>
    @if($errors->any())
    <div class="adm-alert adm-alert--error ws-errors" role="alert">
        <strong>Periksa kembali pengaturan berikut:</strong>
        <?php foreach ($errors->all() as $error): ?>
        <div>{{ $error }}</div>
        <?php endforeach; ?>
    </div>
    @endif

    <form id="admin-site-settings-form" class="ws-form" method="POST" action="{{ route('admin.settings.update') }}"
        enctype="multipart/form-data" data-single-submit>
        @csrf
        @method('PUT')
        <div class="ws-grid">
            <section class="adm-card ws-card">
                <div class="ws-head">
                    <span class="ws-number">01</span>
                    <div>
                        <h3>Logo Klub</h3>
                        <p>Identitas navbar, sidebar admin, dan favicon.</p>
                    </div>
                </div>
                <div class="ws-status"><span class="ws-status-dot {{ $hasLogo ? 'ws-status-dot--set' : '' }}"></span>{{
                    $hasLogo ? 'Logo kustom tersimpan' : 'Menggunakan logo default' }}</div>
                <div class="ws-image-preview ws-image-preview--logo">
                    <img id="ws-logo-preview" @if($hasLogo) src="{{ asset('storage/' . $settings->logo_path) }}" @else
                        hidden @endif alt="Pratinjau logo klub">
                    <div id="ws-logo-placeholder" class="ws-image-placeholder" @if($hasLogo) hidden @endif>
                        <span class="ws-logo-fallback" aria-hidden="true">PB</span>
                        <span data-preview-message>Logo default</span>
                    </div>
                </div>
                <p class="ws-preview-caption">Pratinjau logo klub</p>
                <div class="ws-field">
                    <label for="site-logo">{{ $hasLogo ? 'Ganti Logo' : 'Unggah Logo' }}</label>
                    <input class="ws-file" id="site-logo" type="file" name="logo"
                        accept="image/jpeg,image/png,image/webp">
                    <small class="ws-help">JPG, PNG, WebP · maksimal 3 MB · dimensi 128–3000 piksel.</small>
                    @error('logo')<small class="adm-field-error">{{ $message }}</small>@enderror
                </div>
                @if($hasLogo)
                <label class="ws-remove"><input id="remove-logo" type="checkbox" name="remove_logo" value="1"
                        @checked(old('remove_logo')=='1' )><span><strong>Gunakan Logo Default</strong><small>Logo kustom
                            dihapus setelah pengaturan disimpan.</small></span></label>
                @endif
                @error('remove_logo')<small class="adm-field-error">{{ $message }}</small>@enderror
            </section>

            <section class="adm-card ws-card">
                <div class="ws-head">
                    <span class="ws-number">02</span>
                    <div>
                        <h3>Pengumuman Beranda</h3>
                        <p>Popup gambar khusus halaman Beranda.</p>
                    </div>
                </div>
                <div class="ws-status"><span
                        class="ws-status-dot {{ $hasAnnouncement ? 'ws-status-dot--set' : '' }}"></span>{{
                    $hasAnnouncement ? 'Gambar pengumuman tersimpan' : 'Belum ada gambar pengumuman' }}</div>
                <div class="ws-image-preview">
                    <img id="ws-announcement-preview" @if($hasAnnouncement)
                        src="{{ asset('storage/' . $settings->announcement_image_path) }}" @else hidden @endif
                        alt="Pratinjau gambar pengumuman">
                    <div id="ws-announcement-placeholder" class="ws-image-placeholder" @if($hasAnnouncement) hidden
                        @endif>
                        <svg class="ws-preview-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="3" />
                            <circle cx="8.5" cy="8.5" r="1.5" />
                            <path d="m21 15-5-5L5 21" />
                        </svg>
                        <span data-preview-message>Belum ada gambar pengumuman.</span>
                    </div>
                </div>
                <p class="ws-preview-caption">Pratinjau gambar pengumuman</p>
                <input type="hidden" name="announcement_enabled" value="0">
                <label class="ws-toggle" for="announcement-enabled">
                    <span><strong>Aktifkan Pengumuman</strong><small>Nonaktifkan tanpa menghapus gambar.</small></span>
                    <input id="announcement-enabled" type="checkbox" name="announcement_enabled" value="1" role="switch"
                        @checked((string) old('announcement_enabled', (int) $settings->announcement_enabled) === '1')>
                </label>
                @error('announcement_enabled')<small class="adm-field-error">{{ $message }}</small>@enderror
                <div class="ws-field">
                    <label for="announcement-image">{{ $hasAnnouncement ? 'Ganti Gambar Pengumuman' : 'Unggah Gambar
                        Pengumuman' }}</label>
                    <input class="ws-file" id="announcement-image" type="file" name="announcement_image"
                        accept="image/jpeg,image/png,image/webp">
                    <small class="ws-help">JPG, PNG, WebP · maksimal 5 MB · dimensi maksimal 4000 × 4000 piksel.</small>
                    @error('announcement_image')<small class="adm-field-error">{{ $message }}</small>@enderror
                </div>
                @if($hasAnnouncement)
                <label class="ws-remove"><input id="remove-announcement" type="checkbox" name="remove_announcement"
                        value="1" @checked(old('remove_announcement')=='1' )><span><strong>Hapus Gambar
                            Pengumuman</strong><small>Popup otomatis dinonaktifkan setelah
                            disimpan.</small></span></label>
                @endif
                @error('remove_announcement')<small class="adm-field-error">{{ $message }}</small>@enderror
            </section>
        </div>

        <section class="adm-card ws-card">
            <div class="ws-head">
                <span class="ws-number">03</span>
                <div>
                    <h3>Informasi Klub</h3>
                    <p>Judul dan deskripsi pada section Tentang Kami.</p>
                </div>
            </div>
            <div class="ws-field">
                <label for="about-title">Judul Tentang Kami *</label>
                <input class="adm-input" id="about-title" name="about_title" type="text" maxlength="120" required
                    value="{{ old('about_title', $settings->about_title) }}">
                @error('about_title')<small class="adm-field-error">{{ $message }}</small>@enderror
            </div>
            <div class="ws-field">
                <label for="about-text">Deskripsi Tentang Kami *</label>
                <textarea class="adm-input" id="about-text" name="about_text" rows="6" maxlength="10000"
                    required>{{ old('about_text', $settings->about_text) }}</textarea>
                <small class="ws-help">Maksimal 10.000 karakter.</small>
                @error('about_text')<small class="adm-field-error">{{ $message }}</small>@enderror
            </div>
        </section>
        <div class="adm-card ws-save">
            <div><strong>Simpan Pengaturan Website</strong>
                <p>Perubahan berlaku setelah berhasil disimpan.</p>
            </div>
            <button type="submit" class="adm-btn adm-btn--primary">Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (() => {
    const logo = document.getElementById('site-logo');
    const removeLogo = document.getElementById('remove-logo');
    const image = document.getElementById('announcement-image');
    const removeImage = document.getElementById('remove-announcement');
    const enabled = document.getElementById('announcement-enabled');
    logo?.addEventListener('change', () => {
        if (logo.files.length && removeLogo) removeLogo.checked = false;
    });
    removeLogo?.addEventListener('change', () => {
        if (removeLogo.checked && logo) logo.value = '';
    });
    image?.addEventListener('change', () => {
        if (image.files.length && removeImage) removeImage.checked = false;
    });
    removeImage?.addEventListener('change', () => {
        if (!removeImage.checked) return;
        if (image) image.value = '';
        if (enabled) enabled.checked = false;
    });
    enabled?.addEventListener('change', () => {
        if (enabled.checked && removeImage) removeImage.checked = false;
    });
    if (removeImage?.checked && enabled) enabled.checked = false;

    function bindPreview(input, remove, imageId, placeholderId, emptyText, extraControl) {
        const img = document.getElementById(imageId);
        const placeholder = document.getElementById(placeholderId);
        if (!input || !img || !placeholder) return;
        const message = placeholder.querySelector('[data-preview-message]');
        const original = img.getAttribute('src') || '';
        let objectUrl = null;
        function showPlaceholder(text) {
            img.hidden = true;
            placeholder.hidden = false;
            if (message) message.textContent = text;
        }
        function refresh() {
            if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
            const file = input.files?.[0];
            if (file && !remove?.checked) objectUrl = URL.createObjectURL(file);
            const src = remove?.checked ? '' : (objectUrl || original);
            if (!src) {
                img.removeAttribute('src');
                showPlaceholder(emptyText);
                return;
            }
            img.hidden = false;
            placeholder.hidden = true;
            if (img.getAttribute('src') !== src) img.src = src;
            if (img.complete && !img.naturalWidth) showPlaceholder('Gambar tidak dapat dimuat.');
        }
        img.addEventListener('error', () => showPlaceholder('Gambar tidak dapat dimuat.'));
        img.addEventListener('load', () => { if (img.getAttribute('src') && !remove?.checked) { img.hidden = false; placeholder.hidden = true; } });
        input.addEventListener('change', refresh);
        remove?.addEventListener('change', refresh);
        extraControl?.addEventListener('change', refresh);
        refresh();
    }
    bindPreview(logo, removeLogo, 'ws-logo-preview', 'ws-logo-placeholder', 'Logo default');
    bindPreview(image, removeImage, 'ws-announcement-preview', 'ws-announcement-placeholder', 'Belum ada gambar pengumuman.', enabled);

})();
</script>
@endpush