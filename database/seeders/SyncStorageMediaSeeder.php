<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\Partner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SyncStorageMediaSeeder extends Seeder
{
    public function run(): void
    {
        $disk = Storage::disk('public');

        // =====================================================================
        // 1. SINKRONISASI LOGO MITRA (storage/app/public/partners -> partners)
        // =====================================================================
        if (Schema::hasTable('partners')) {
            $partnersDir = storage_path('app/public/partners');
            $validExts = ['jpg', 'jpeg', 'png', 'webp', 'svg'];

            // Normalisasi path lama yang mungkin masih ada prefix "storage/" atau "public/"
            foreach (Partner::all() as $existing) {
                $clean = ltrim((string) $existing->logo, '/');
                $clean = preg_replace('#^(storage/|public/)#', '', $clean);
                if ($clean && !Str::contains($clean, '/') && $disk->exists('partners/' . $clean)) {
                    $clean = 'partners/' . $clean;
                }

                $exists = $clean && $disk->exists($clean);
                $existing->update([
                    'logo' => $clean,
                    'is_active' => $exists,
                ]);
            }

            if (File::isDirectory($partnersDir)) {
                $files = collect(File::files($partnersDir))
                    ->filter(fn ($f) => in_array(strtolower($f->getExtension()), $validExts, true))
                    ->sortBy(fn ($f) => $f->getFilename())
                    ->values();

                $order = 1;
                foreach ($files as $file) {
                    $relPath = 'partners/' . $file->getFilename();
                    $already = Partner::where('logo', $relPath)->first();

                    if ($already) {
                        $already->update([
                            'is_active' => true,
                            'order' => $already->order ?: $order,
                        ]);
                    } else {
                        Partner::create([
                            'name' => 'Mitra Strategis YOTA ' . str_pad((string) $order, 2, '0', STR_PAD_LEFT),
                            'logo' => $relPath,
                            'type' => 'strategis',
                            'description' => [
                                'id' => 'Mitra kolaborasi strategis Yayasan Yota Wujudkan Asa.',
                                'en' => 'Strategic collaboration partner of Yayasan Yota Wujudkan Asa.',
                            ],
                            'website_url' => null,
                            'order' => $order,
                            'is_active' => true,
                        ]);
                    }
                    $order++;
                }
            }
        }

        // =====================================================================
        // 2. SINKRONISASI GALERI (pastikan foto yang ada di storage tampil & nonaktifkan yang rusak)
        // =====================================================================
        if (Schema::hasTable('galleries')) {
            foreach (Gallery::all() as $g) {
                $clean = ltrim((string) $g->image, '/');
                $clean = preg_replace('#^(storage/|public/)#', '', $clean);
                $exists = $clean && (
                    Str::startsWith($clean, ['http://', 'https://']) ||
                    $disk->exists($clean) ||
                    File::exists(public_path($clean))
                );

                $g->update([
                    'image' => $clean,
                    'is_active' => $exists,
                ]);
            }

            $galRoot = storage_path('app/public/galleries');
            if (File::isDirectory($galRoot)) {
                $idx = 500;
                foreach (File::files($galRoot) as $file) {
                    $ext = strtolower($file->getExtension());
                    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                        continue;
                    }
                    $relPath = 'galleries/' . $file->getFilename();
                    if (!Gallery::where('image', $relPath)->exists()) {
                        $slug = 'dokumentasi-yota-' . Str::slug(pathinfo($file->getFilename(), PATHINFO_FILENAME));
                        Gallery::updateOrCreate(
                            ['slug' => Str::limit($slug, 110, '')],
                            [
                                'title' => 'Dokumentasi Kegiatan YOTA',
                                'image' => $relPath,
                                'category' => 'Community Empowerment',
                                'description' => 'Dokumentasi arsip kegiatan Yayasan Yota Wujudkan Asa.',
                                'is_active' => true,
                                'order' => $idx++,
                            ]
                        );
                    }
                }
            }
        }
    }
}
