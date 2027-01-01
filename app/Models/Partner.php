<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Partner extends Model
{
    protected $fillable = ['name', 'logo', 'type', 'description', 'website_url', 'order', 'is_active', 'is_pinned', 'tier'];

    protected $casts = [
        'description' => 'array',
        'is_active' => 'boolean',
        'is_pinned' => 'boolean',
    ];

    /**
     * @return array<string, array<string, string>>
     */
    public static function tierDefinitions(): array
    {
        return [
            'major_donor' => [
                'id' => 'Donor Utama',
                'en' => 'Major Donor',
                'card_border' => 'border-2 border-amber-400 ring-2 ring-amber-200/60 bg-gradient-to-b from-amber-50/40 to-white',
                'badge' => 'bg-amber-500 text-white border-amber-600',
            ],
            'strategic' => [
                'id' => 'Mitra Strategis',
                'en' => 'Strategic Partner',
                'card_border' => 'border-2 border-[#144D29] ring-2 ring-[#BEF264]/50 bg-gradient-to-b from-emerald-50/30 to-white',
                'badge' => 'bg-[#144D29] text-[#BEF264] border-[#144D29]',
            ],
            'standard' => [
                'id' => 'Mitra Reguler',
                'en' => 'Partner',
                'card_border' => 'border border-slate-200/80 bg-white',
                'badge' => '',
            ],
        ];
    }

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
                'id' => 'Pendanaan (Funding)',
                'en' => 'Funding & Grants',
                'desc_id' => 'Mitra pemberi dana hibah dan pendanaan program untuk keberlanjutan dampak YOTA.',
                'desc_en' => 'Grant and funding partners supporting YOTA program sustainability.',
                'badge' => 'bg-yellow-50 text-yellow-800 border-yellow-200',
            ],
            'funding_sponsor' => [
                'id' => 'Funding & Sponsor',
                'en' => 'Funding & Sponsors',
                'desc_id' => 'Mitra yang berkontribusi sekaligus sebagai pemberi dana (funding) dan sponsor kegiatan YOTA.',
                'desc_en' => 'Partners contributing both as funding donors and event/program sponsors.',
                'badge' => 'bg-amber-50 text-amber-800 border-amber-300',
            ],
            'sponsor' => [
                'id' => 'Sponsor',
                'en' => 'Sponsors',
                'desc_id' => 'Mitra sponsor yang mendukung produksi, kebutuhan acara, maupun operasional program YOTA.',
                'desc_en' => 'Sponsor partners supporting production, event needs, and program operations.',
                'badge' => 'bg-orange-50 text-orange-800 border-orange-200',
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
            'funding_sponsor', 'funding & sponsor', 'both', 'donor_sponsor' => 'funding_sponsor',
            'funding', 'donor', 'grant', 'hibah' => 'funding',
            'sponsor', 'corporate' => 'sponsor',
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
        $tierMeta = self::tierDefinitions();
        $partnerItems = collect();
        $seenLogos = [];
        $seenNames = [];

        try {
            $query = self::where('is_active', true);
            if (\Illuminate\Support\Facades\Schema::hasColumn('partners', 'is_pinned')) {
                $query->orderByDesc('is_pinned');
            }
            $dbPartners = $query->orderBy('order', 'asc')->orderBy('id', 'asc')->get();
            foreach ($dbPartners as $p) {
                $nameKey = mb_strtolower(trim((string) $p->name));
                $canonicalKey = str_replace('naturflame', 'natureflame', $nameKey);
                if ($canonicalKey === '' || Str::contains($canonicalKey, 'mitra strategis yota 17') || isset($seenNames[$canonicalKey])) {
                    continue;
                }
                $seenNames[$canonicalKey] = true;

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
                $tierKey = array_key_exists((string) $p->tier, $tierMeta) ? (string) $p->tier : 'standard';
                $partnerItems->push([
                    'name' => $p->name ?: 'Mitra YOTA',
                    'logo_url' => $logoUrl,
                    'url' => $p->website_url,
                    'desc' => $p->getDesc($lang),
                    'role_key' => $roleKey,
                    'role_label' => $roleMeta[$roleKey][$lang] ?? $roleMeta[$roleKey]['id'],
                    'badge_cls' => $roleMeta[$roleKey]['badge'],
                    'is_pinned' => (bool) ($p->is_pinned ?? false),
                    'tier' => $tierKey,
                    'tier_label' => $tierMeta[$tierKey][$lang] ?? $tierMeta[$tierKey]['id'],
                    'tier_badge_cls' => $tierMeta[$tierKey]['badge'],
                    'card_border_cls' => $tierMeta[$tierKey]['card_border'],
                ]);
            }
        } catch (\Throwable) {
        }

        return $partnerItems;
    }
}
