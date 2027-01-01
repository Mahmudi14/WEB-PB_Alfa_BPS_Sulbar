<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class SiteSettingController extends Controller
{
    private const LOGO_DIRECTORY = 'site-settings/logos';

    private const ANNOUNCEMENT_DIRECTORY = 'site-settings/announcements';

    private const CACHE_KEY = 'pb_alfa.site_settings';

    public function edit(): View
    {
        $settings = SiteSetting::query()
            ->findOrFail(1);

        return view(
            'admin.settings.edit',
            compact('settings')
        );
    }

    public function update(Request $request): RedirectResponse
    {
        /*
         * Rapikan spasi tanpa mengubah input non-string.
         * Input yang bukan string tetap ditolak validator.
         */
        foreach (['about_title', 'about_text'] as $field) {
            $value = $request->input($field);

            if (is_string($value)) {
                $request->merge([
                    $field => trim($value),
                ]);
            }
        }

        $data = $request->validate([
            'about_title' => [
                'required',
                'string',
                'max:120',
            ],
            'about_text' => [
                'required',
                'string',
                'max:10000',
            ],
            'logo' => [
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:3072',
                'dimensions:min_width=128,min_height=128,max_width=3000,max_height=3000',
            ],
            'announcement_enabled' => ['sometimes', 'boolean'],
            'announcement_image' => [
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
                'dimensions:max_width=4000,max_height=4000',
            ],
            'remove_announcement' => ['sometimes', 'boolean'],
            'remove_logo' => [
                'sometimes',
                'boolean',
            ],
        ], [
            'about_title.required' =>
            'Judul Tentang Kami wajib diisi.',
            'about_title.max' =>
            'Judul maksimal 120 karakter.',
            'about_text.required' =>
            'Deskripsi Tentang Kami wajib diisi.',
            'about_text.max' =>
            'Deskripsi maksimal 10.000 karakter.',
            'announcement_image.image' => 'Pengumuman harus berupa gambar.',
            'announcement_image.mimes' => 'Gunakan gambar JPG, PNG, atau WebP.',
            'announcement_image.max' => 'Ukuran gambar pengumuman maksimal 5 MB.',
            'announcement_image.dimensions' => 'Dimensi gambar maksimal 4000 × 4000 piksel.',
            'logo.image' =>
            'File logo harus berupa gambar.',
            'logo.mimes' =>
            'Logo harus berformat JPG, PNG, atau WebP.',
            'logo.max' =>
            'Ukuran logo maksimal 3 MB.',
            'logo.dimensions' =>
            'Dimensi logo harus antara 128 dan 3000 piksel.',
        ]);

        $removeLogo = $request->boolean('remove_logo');
        $hasNewLogo = $request->hasFile('logo');

        if ($removeLogo && $hasNewLogo) {
            throw ValidationException::withMessages([
                'logo' =>
                'Pilih salah satu: unggah logo baru atau gunakan logo default.',
            ]);
        }

        $removeAnnouncement = $request->boolean('remove_announcement');
        $hasNewAnnouncement = $request->hasFile('announcement_image');
        if ($removeAnnouncement && $hasNewAnnouncement) {
            throw ValidationException::withMessages([
                'announcement_image' => 'Pilih salah satu: ganti gambar atau hapus gambar.',
            ]);
        }

        $newAnnouncementPath = null;
        $oldAnnouncementPath = null;
        $announcementChanged = $removeAnnouncement || $hasNewAnnouncement;
        $newLogoPath = null;
        $oldLogoPath = null;
        $logoChanged = $removeLogo || $hasNewLogo;

        /*
         * File baru disimpan dahulu.
         * Apabila transaksi database gagal,
         * file baru dibersihkan.
         */
        try {
            if ($hasNewLogo) {
                $newLogoPath = $request
                    ->file('logo')
                    ->store(
                        self::LOGO_DIRECTORY,
                        'public'
                    );

                if (
                    !is_string($newLogoPath)
                    || $newLogoPath === ''
                ) {
                    throw new RuntimeException(
                        'Logo gagal disimpan ke storage.'
                    );
                }
            }

            if ($hasNewAnnouncement) {
                $stored = $request->file('announcement_image')
                    ->store(self::ANNOUNCEMENT_DIRECTORY, 'public');
                if (!is_string($stored) || $stored === '') {
                    throw new RuntimeException('Gambar pengumuman gagal disimpan.');
                }
                $newAnnouncementPath = $stored;
            }

            DB::transaction(function () use (
                $data,
                $removeLogo,
                $newLogoPath,
                &$oldLogoPath,
                $removeAnnouncement,
                $newAnnouncementPath,
                &$oldAnnouncementPath
            ) {
                $settings = SiteSetting::query()
                    ->whereKey(1)
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldLogoPath = $settings->logo_path;

                $settings->about_title =
                    $data['about_title'];

                $settings->about_text =
                    $data['about_text'];

                if ($newLogoPath !== null) {
                    $settings->logo_path = $newLogoPath;
                } elseif ($removeLogo) {
                    $settings->logo_path = null;
                }

                $oldAnnouncementPath = $settings->announcement_image_path;
                if ($newAnnouncementPath !== null) {
                    $settings->announcement_image_path = $newAnnouncementPath;
                } elseif ($removeAnnouncement) {
                    $settings->announcement_image_path = null;
                }

                // Preserve the flag when an older form does not submit it.
                $enabled = array_key_exists('announcement_enabled', $data)
                    ? (bool) $data['announcement_enabled']
                    : (bool) $settings->announcement_enabled;
                if ($removeAnnouncement) {
                    $enabled = false;
                }
                if ($enabled && (!$settings->announcement_image_path
                    || !Storage::disk('public')->exists($settings->announcement_image_path))) {
                    throw ValidationException::withMessages([
                        'announcement_image' => 'Unggah gambar pengumuman sebelum mengaktifkan popup.',
                    ]);
                }
                $settings->announcement_enabled = $enabled;
                $settings->save();
            }, 3);
        } catch (Throwable $exception) {
            if ($newLogoPath !== null) {
                Storage::disk('public')
                    ->delete($newLogoPath);
            }

            if ($newAnnouncementPath !== null) {
                Storage::disk('public')->delete($newAnnouncementPath);
            }

            throw $exception;
        }

        /*
         * Cache pengaturan publik dan admin harus
         * dibersihkan setelah transaksi berhasil.
         */
        Cache::forget(self::CACHE_KEY);

        /*
         * Hapus file lama hanya jika:
         * 1. Logo benar-benar diganti/dihapus.
         * 2. File berasal dari direktori milik modul ini.
         *
         * Logo lama di folder lain tidak disentuh,
         * sehingga aset legacy tetap aman.
         */
        if (
            $logoChanged
            && is_string($oldLogoPath)
            && str_starts_with(
                $oldLogoPath,
                self::LOGO_DIRECTORY . '/'
            )
            && $oldLogoPath !== $newLogoPath
        ) {
            Storage::disk('public')
                ->delete($oldLogoPath);
        }

        // Only remove an old file owned by this module, after a successful save.
        if (
            $announcementChanged && is_string($oldAnnouncementPath)
            && str_starts_with($oldAnnouncementPath, self::ANNOUNCEMENT_DIRECTORY . '/')
            && $oldAnnouncementPath !== $newAnnouncementPath
        ) {
            Storage::disk('public')->delete($oldAnnouncementPath);
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with(
                'success',
                'Pengaturan website berhasil diperbarui.'
            );
    }
}
