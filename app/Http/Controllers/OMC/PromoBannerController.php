<?php

namespace App\Http\Controllers\OMC;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class PromoBannerController extends Controller
{
    public static function configPath(): string
    {
        return storage_path('app/promo_banner.json');
    }

    /**
     * @return array<string, mixed>
     */
    public static function getConfig(): array
    {
        $defaults = [
            'is_active' => true,
            'badge' => 'Segera Open Recruitment',
            'eyebrow' => 'Disaster Resilience · 2026',
            'title' => 'YOTA Jaga Bencana Anak 2026 Hadir — Yuk Ikuti!',
            'description' => 'Gerakan kesiapsiagaan bencana ramah anak melalui edukasi sekolah, board game SAVIORA, robot & alat peraga mitigasi, serta simulasi darurat. Pendaftaran relawan & kolaborator segera dibuka!',
            'image' => 'omc/banners/yota-jaga-bencana-anak-2026-banner.jpg',
            'primary_label' => 'Yuk Ikuti (Hub)',
            'primary_url' => 'https://hub.siyota.or.id',
            'primary_external' => true,
            'secondary_label' => 'Baca Info Lengkap',
            'secondary_url' => '/publications/yota-jaga-bencana-anak-2026-hadir-segera-open-recruitment-yuk-ikuti',
        ];

        $path = self::configPath();
        if (File::exists($path)) {
            $decoded = json_decode((string) File::get($path), true);
            if (is_array($decoded)) {
                return array_merge($defaults, $decoded);
            }
        }

        return $defaults;
    }

    public function edit(): View
    {
        return view('omc.promo-banner.edit', [
            'promo' => self::getConfig(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'is_active' => ['nullable', 'boolean'],
            'badge' => ['required', 'string', 'max:80'],
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:500'],
            'primary_label' => ['required', 'string', 'max:60'],
            'primary_url' => ['required', 'string', 'max:500'],
            'secondary_label' => ['nullable', 'string', 'max:60'],
            'secondary_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:6144'],
        ]);

        $current = self::getConfig();
        $imagePath = $current['image'];

        if ($request->hasFile('image_file')) {
            $stored = $request->file('image_file')->store('omc/banners', 'public');
            if ($stored) {
                $imagePath = $stored;
                @chmod(storage_path('app/public/' . $stored), 0644);
            }
        }

        $newConfig = [
            'is_active' => $request->boolean('is_active'),
            'badge' => $validated['badge'],
            'eyebrow' => $validated['eyebrow'] ?? '',
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'primary_label' => $validated['primary_label'],
            'primary_url' => $validated['primary_url'],
            'primary_external' => str_starts_with($validated['primary_url'], 'http'),
            'secondary_label' => $validated['secondary_label'] ?? '',
            'secondary_url' => $validated['secondary_url'] ?? '',
        ];

        File::put(self::configPath(), json_encode($newConfig, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return back()->with('success', $newConfig['is_active']
            ? 'Banner promo beranda AKTIF dan berhasil diperbarui.'
            : 'Banner promo beranda berhasil DISEMBUNYIKAN (nonaktif).');
    }
}
