<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Partner extends Model
{
    protected $fillable = ['name', 'logo', 'type', 'description', 'website_url', 'order', 'is_active'];

    protected $casts = [
        'description' => 'array',
    ];

    public function getDesc($lang = null)
    {
        $lang = $lang ?? app()->getLocale();

        return $this->description[$lang] ?? ($this->description['id'] ?? '');
    }

    /**
     * @return array<string, array<string, string>>
     */
    public static function roleDefinitions(): array
    {
        return [
            'funding' => [
                'id' => 'Pendanaan & Sponsor',
                'en' => 'Funding & Sponsors',
                'desc_id' => 'Mitra pemberi dana, hibah, dan sponsorship yang mendukung keberlanjutan program YOTA.',
                'desc_en' => 'Funding, grant, and sponsorship partners supporting YOTA program sustainability.',
                'badge' => 'bg-amber-50 text-amber-800 border-amber-200',
            ],
            'collaboration' => [
                'id' => 'Kolaborasi Program',
                'en' => 'Program Collaboration',
                'desc_id' => 'Mitra strategis yang bersama-sama merancang dan menjalankan program serta riset lapangan.',
                'desc_en' => 'Strategic partners co-designing and executing field programs and research.',
                'badge' => 'bg-emerald-50 text-[#144D29] border-emerald-200',
            ],
            'support' => [
                'id' => 'Pendukung & Teknis',
                'en' => 'Support & Technical',
                'desc_id' => 'Mitra pendukung operasional, teknologi, media, logistik, dan perlengkapan kegiatan.',
                'desc_en' => 'Operational, technology, media, and logistics support partners.',
                'badge' => 'bg-sky-50 text-sky-800 border-sky-200',
            ],
            'beneficiary' => [
                'id' => 'Penerima Manfaat',
                'en' => 'Beneficiaries',
                'desc_id' => 'Sekolah, pesantren, desa binaan, dan komunitas penerima manfaat langsung program YOTA.',
                'desc_en' => 'Schools, boarding schools, villages, and communities directly benefiting from YOTA programs.',
                'badge' => 'bg-lime-50 text-[#144D29] border-lime-300',
            ],
            'institution' => [
                'id' => 'Pemerintah & Akademisi',
                'en' => 'Government & Academic',
                'desc_id' => 'Instansi pemerintah, dinas terkait, universitas, dan lembaga riset mitra kebijakan.',
                'desc_en' => 'Government agencies, universities, and research institutions.',
                'badge' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
            ],
            'community' => [
                'id' => 'Komunitas & Jejaring',
                'en' => 'Communities & Youth',
                'desc_id' => 'Komunitas akar rumput, organisasi kepemudaan, dan jaringan relawan daerah.',
                'desc_en' => 'Grassroots communities, youth organizations, and regional volunteer networks.',
                'badge' => 'bg-slate-100 text-slate-700 border-slate-200',
            ],
        ];
    }

    public static function mapRole(?string $rawType): string
    {
        return match (strtolower(trim((string) $rawType))) {
            'funding', 'sponsor', 'donor', 'corporate' => 'funding',
            'collaboration', 'ngo' => 'collaboration',
            'support', 'technical', 'media' => 'support',
            'beneficiary', 'penerima manfaat', 'school', 'pesantren' => 'beneficiary',
            'government', 'academic', 'university' => 'institution',
            default => 'community',
        };
    }

    public static function getActiveCatalog(): Collection
    {
        $lang = app()->getLocale();
        $disk = Storage::disk('public');
        $roleMeta = self::roleDefinitions();
        $partnerItems = collect();
        $seenLogos = [];
        $seenNames = [];

        try {
            $dbPartners = self::where('is_active', true)->orderBy('order', 'asc')->get();
            foreach ($dbPartners as $p) {
                $nameKey = mb_strtolower(trim((string) $p->name));
                if ($nameKey === '' || Str::contains($nameKey, 'mitra strategis yota 17') || isset($seenNames[$nameKey])) {
                    continue;
                }
                $seenNames[$nameKey] = true;

                $rawLogo = trim((string) $p->logo);
                $logoUrl = null;
                if (Str::startsWith($rawLogo, ['http://', 'https://'])) {
                    $logoUrl = $rawLogo;
                } else {
                    $clean = ltrim($rawLogo, '/');
                    $clean = preg_replace('#^(storage/|public/)#', '', $clean);
                    if ($clean && ! Str::contains($clean, '/') && $disk->exists('partners/'.$clean)) {
                        $clean = 'partners/'.$clean;
                    }
                    if ($clean && $disk->exists($clean)) {
                        if (isset($seenLogos[$clean])) {
                            continue;
                        }
                        $seenLogos[$clean] = true;
                        $logoUrl = asset('storage/'.$clean);
                    }
                }

                $roleKey = self::mapRole($p->type);
                $partnerItems->push([
                    'name' => $p->name ?: 'Mitra YOTA',
                    'logo_url' => $logoUrl,
                    'url' => $p->website_url,
                    'desc' => $p->getDesc($lang),
                    'role_key' => $roleKey,
                    'role_label' => $roleMeta[$roleKey][$lang] ?? $roleMeta[$roleKey]['id'],
                    'badge_cls' => $roleMeta[$roleKey]['badge'],
                ]);
            }
        } catch (\Throwable) {
        }

        return $partnerItems;
    }
}
