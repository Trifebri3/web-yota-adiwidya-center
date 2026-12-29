<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class GaleriYotaSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('galleries')) {
            return;
        }

        $dir = 'galleries/yota-archive';
        if (!Storage::disk('public')->exists($dir)) {
            return;
        }

        $files = Storage::disk('public')->files($dir);
        natsort($files);

        $order = 200;
        $index = 1;

        foreach ($files as $file) {
            if (!preg_match('/\.(jpg|jpeg|png|webp)$/i', $file)) {
                continue;
            }

            $num = str_pad((string) $index, 2, '0', STR_PAD_LEFT);
            $slug = 'dokumentasi-yota-archive-' . $num;

            Gallery::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => 'Dokumentasi Aksi Lapangan YOTA #' . $num,
                    'image' => $file,
                    'category' => 'Dokumentasi Lapangan YOTA',
                    'description' => 'Arsip foto kegiatan lapangan, kolaborasi komunitas, dan pergerakan relawan Yayasan Yota Wujudkan Asa.',
                    'is_active' => true,
                    'order' => $order++,
                ]
            );

            $index++;
        }
    }
}
