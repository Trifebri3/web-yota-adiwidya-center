<?php

namespace App\Console\Commands;

use App\Models\Partner;
use Illuminate\Console\Command;

class SyncPartnerCatalogCommand extends Command
{
    protected $signature = 'partners:sync-content';

    protected $description = 'Sinkronkan daftar mitra, peran, deskripsi, dan hapus entri placeholder Mitra Strategis YOTA 17';

    public function handle(): int
    {
        $deleted = Partner::where('name', 'like', '%Mitra Strategis YOTA 17%')
            ->orWhere('name', 'like', '%Mitra YOTA 17%')
            ->delete();

        $this->info("Entri placeholder dihapus: {$deleted}");

        $catalog = [
            [
                'name' => 'Pertamina Foundation',
                'match' => ['pertamina foundation', 'pertamina', 'pf muda', 'fpmuda'],
                'type' => 'Funding',
                'tier' => 'major_donor',
                'is_pinned' => true,
                'order' => 1,
                'website_url' => 'https://www.pertaminafoundation.org',
                'logo' => '',
                'desc_id' => 'Mitra pemberi dana hibah dan dukungan program melalui program PFmuda (Pertamina Foundation Muda) untuk penguatan aksi sosial dan lingkungan.',
                'desc_en' => 'Grant funding and program support partner through the PFmuda (Pertamina Foundation Muda) program for social and environmental impact.',
            ],
            [
                'name' => 'PT Yota Inovasi Nusantara',
                'match' => ['yota inovasi nusantara'],
                'type' => 'Funding',
                'tier' => 'major_donor',
                'is_pinned' => true,
                'order' => 2,
                'desc_id' => 'Donatur dan sponsor utama penyelenggaraan program, kolaborasi pengembangan web gratis dengan dukungan penuh, penyediaan perangkat, serta dukungan dokumentasi kegiatan.',
                'desc_en' => 'Primary donor and sponsor for program execution, free web development collaboration with full support, equipment provisioning, and activity documentation.',
            ],
            [
                'name' => 'Botara Lab',
                'match' => ['botara'],
                'type' => 'Funding',
                'tier' => 'strategic',
                'is_pinned' => false,
                'order' => 3,
                'desc_id' => 'Sponsor dan donatur yang berfokus pada pembuatan merchandise 3D, perangkat cetak 3D, serta riset dan pengembangan (R&D) manufaktur.',
                'desc_en' => 'Sponsor and donor focused on 3D merchandise production, 3D printing hardware, and manufacturing R&D.',
            ],
            [
                'name' => 'DPD KNPI Kab. Bandung',
                'match' => ['knpi'],
                'type' => 'Funding',
                'order' => 3,
                'desc_id' => 'Sponsor dan donatur yang berkontribusi dalam mendukung produksi dan distribusi buku edukasi.',
                'desc_en' => 'Sponsor and donor supporting the production and distribution of educational books.',
            ],
            [
                'name' => 'Diva Medika Grafika',
                'match' => ['diva medika'],
                'type' => 'Funding',
                'order' => 4,
                'desc_id' => 'Mitra sponsor yang mendukung pencetakan dan produksi buku edukasi program YOTA.',
                'desc_en' => 'Sponsor partner supporting the printing and production of YOTA educational books.',
            ],
            [
                'name' => 'Kiblat Market',
                'match' => ['kiblat'],
                'type' => 'Funding',
                'order' => 5,
                'desc_id' => 'Mitra sponsor pendukung penyelenggaraan program dan kegiatan sosial kemasyarakatan YOTA.',
                'desc_en' => 'Sponsor partner supporting YOTA social and community programs.',
            ],
            [
                'name' => 'CNC Store Bandung',
                'match' => ['cnc store'],
                'type' => 'Funding',
                'order' => 6,
                'desc_id' => 'Mitra sponsor yang mendukung penyediaan kebutuhan teknis dan pelaksanaan program inovasi.',
                'desc_en' => 'Sponsor partner supporting technical needs and innovation program execution.',
            ],
            [
                'name' => 'Natureflame',
                'match' => ['natureflame', 'naturflame'],
                'type' => 'Collaboration',
                'tier' => 'standard',
                'is_pinned' => false,
                'order' => 29,
                'desc_id' => 'Mitra kolaborasi sekaligus sponsor pendukung pelaksanaan program lingkungan dan pemberdayaan.',
                'desc_en' => 'Collaboration and sponsor partner supporting environmental and empowerment programs.',
            ],
            [
                'name' => 'Agronex Nusantara',
                'match' => ['agronex'],
                'type' => 'Support',
                'order' => 8,
                'desc_id' => 'Startup agritech mitra kolaborasi pertanian regeneratif yang juga berkontribusi menyediakan perangkat dan alat pendukung untuk YOTA.',
                'desc_en' => 'Agritech startup collaborating on regenerative agriculture and providing equipment support to YOTA.',
            ],
            [
                'name' => 'SAR Pramuka UIN Bandung',
                'match' => ['sar pramuka', 'sar uin'],
                'type' => 'Collaboration',
                'order' => 9,
                'desc_id' => 'Mitra program konservasi alam, pelatihan kebencanaan, serta partisipan aktif dalam program pengabdian masyarakat (community service) YOTA.',
                'desc_en' => 'Partner for nature conservation, disaster preparedness training, and active participant in YOTA community service programs.',
            ],
            [
                'name' => 'Asosiasi Duta Lingkungan',
                'match' => ['duta lingkungan'],
                'type' => 'Collaboration',
                'order' => 10,
                'desc_id' => 'Mitra kolaborasi dalam kampanye edukasi lingkungan, konservasi, dan aksi hijau generasi muda.',
                'desc_en' => 'Collaboration partner in environmental education campaigns, conservation, and youth green actions.',
            ],
            [
                'name' => 'Kwartir Ranting Pramuka Cisewu',
                'match' => ['kwartir ranting', 'kwarran'],
                'type' => 'Collaboration',
                'order' => 11,
                'desc_id' => 'Mitra kerjasama strategis untuk penyelenggaraan program kepemudaan, kepramukaan, dan pelatihan lapangan.',
                'desc_en' => 'Strategic partner for youth, scouting, and field training programs.',
            ],
            [
                'name' => 'LMDH Marga Mukti',
                'match' => ['lmdh marga mukti', 'marga mukti'],
                'type' => 'Collaboration',
                'order' => 12,
                'desc_id' => 'Lembaga Masyarakat Desa Hutan mitra utama program konservasi alam dan pelestarian kawasan hutan.',
                'desc_en' => 'Forest village community institution partnering in nature conservation and forest preservation programs.',
            ],
            [
                'name' => 'Panorama Puncak Besar',
                'match' => ['panorama puncak besar'],
                'type' => 'Collaboration',
                'order' => 13,
                'desc_id' => 'Mitra kawasan dalam program konservasi lingkungan, penanaman pohon, dan edukasi ekowisata.',
                'desc_en' => 'Area partner for environmental conservation, tree planting, and ecotourism education.',
            ],
            [
                'name' => 'Basecamp Artapela Girimulya',
                'match' => ['artapela'],
                'type' => 'Collaboration',
                'order' => 14,
                'desc_id' => 'Mitra basecamp dan pengelola kawasan dalam program konservasi gunung serta pelestarian mata air.',
                'desc_en' => 'Basecamp and area management partner for mountain conservation and water spring preservation.',
            ],
            [
                'name' => 'Desa Purbayani',
                'match' => ['purbayani'],
                'type' => 'Collaboration',
                'order' => 15,
                'desc_id' => 'Mitra pemerintah desa dalam pelaksanaan program pemberdayaan masyarakat dan ketahanan lokal.',
                'desc_en' => 'Village government partner for community empowerment and local resilience programs.',
            ],
            [
                'name' => "D'Pikat",
                'match' => ['pikat'],
                'type' => 'Collaboration',
                'order' => 16,
                'desc_id' => 'Mitra kolaborasi pendukung kegiatan dan jejaring program komunitas.',
                'desc_en' => 'Collaboration partner supporting community activities and program networks.',
            ],
            [
                'name' => 'Dinas Pemuda dan Olahraga Kabupaten Bandung',
                'match' => ['dinas pemuda', 'dispora'],
                'type' => 'Government',
                'order' => 17,
                'desc_id' => 'Instansi pembina kepemudaan di mana YOTA pernah dibina dan berpartisipasi melalui program Pemuda Pelopor.',
                'desc_en' => 'Government youth agency that mentored and supported YOTA through the Pemuda Pelopor program.',
            ],
            [
                'name' => 'Kecamatan Cisewu, Kabupaten Garut',
                'match' => ['kecamatan cisewu'],
                'type' => 'Government',
                'order' => 18,
                'desc_id' => 'Mitra pemerintah wilayah dalam pelaksanaan program pengabdian masyarakat, edukasi, dan konservasi lapangan.',
                'desc_en' => 'Regional government partner for community service, education, and field conservation programs.',
            ],
            [
                'name' => 'DLH Kabupaten Garut',
                'match' => ['dlh kabupaten garut', 'dlh garut'],
                'type' => 'Government',
                'order' => 19,
                'desc_id' => 'Dinas Lingkungan Hidup Kabupaten Garut yang mendukung pelaksanaan program Collaborative Action 2026.',
                'desc_en' => 'Garut Environmental Agency supporting the implementation of Collaborative Action 2026.',
            ],
            [
                'name' => 'Universitas Islam Negeri Sunan Gunung Djati Bandung',
                'match' => ['sunan gunung djati', 'uin bandung'],
                'type' => 'Academic',
                'order' => 20,
                'website_url' => 'https://uinsgd.ac.id',
                'logo' => 'https://images.seeklogo.com/logo-png/36/1/uin-bandung-logo-png_seeklogo-364360.png',
                'desc_id' => 'Mitra perguruan tinggi dalam pelaksanaan program Kuliah Kerja Nyata (KKN) dan pengabdian masyarakat.',
                'desc_en' => 'University partner for community service (KKN) and field empowerment programs.',
            ],
            [
                'name' => 'Universitas Informatika dan Bisnis Indonesia (UNIBI)',
                'match' => ['unibi', 'universitas informatika dan bisnis indonesia'],
                'type' => 'Academic',
                'order' => 21,
                'website_url' => 'https://unibi.ac.id',
                'logo' => '',
                'desc_id' => 'Mitra perguruan tinggi dalam program magang mahasiswa dan kolaborasi pengembangan talenta digital serta bisnis.',
                'desc_en' => 'University partner for student internship programs and digital and business talent development collaboration.',
            ],
            [
                'name' => 'Dewan Kerja Ranting Cisewu',
                'match' => ['dewan kerja ranting'],
                'type' => 'Community',
                'order' => 21,
                'desc_id' => 'Mitra kolaborasi kegiatan pelatihan kepemudaan, pengabdian masyarakat, dan pengembangan kapasitas anggota.',
                'desc_en' => 'Collaboration partner for youth training, community service, and capacity building.',
            ],
            [
                'name' => 'Satria Sunda Sakti',
                'match' => ['satria sunda sakti'],
                'type' => 'Community',
                'order' => 22,
                'desc_id' => 'Mitra kerjasama dalam program pemberdayaan, pelestarian budaya, dan pengembangan kepemudaan.',
                'desc_en' => 'Collaboration partner in youth empowerment, cultural preservation, and development programs.',
            ],
            [
                'name' => 'Pondok Pesantren Darul Falah',
                'match' => ['darul falah'],
                'type' => 'Beneficiary',
                'order' => 23,
                'desc_id' => 'Mitra pelaksanaan program edukasi, literasi, dan penguatan kapasitas santri.',
                'desc_en' => 'Partner for educational, literacy, and student empowerment programs.',
            ],
            [
                'name' => 'Healing in Bontang',
                'match' => ['healing in bontang'],
                'type' => 'Beneficiary',
                'order' => 24,
                'desc_id' => 'Komunitas partisipan dan penerima manfaat dalam program pengembangan kapasitas The Community Space.',
                'desc_en' => 'Participating community and beneficiary in The Community Space capacity-building program.',
            ],
            [
                'name' => 'APERA (Anak Pesisir Raja Ampat)',
                'match' => ['apera'],
                'type' => 'Beneficiary',
                'order' => 25,
                'desc_id' => 'Komunitas pemuda pesisir yang menjadi partisipan dan penerima manfaat program The Community Space.',
                'desc_en' => 'Coastal youth community participating as a beneficiary in The Community Space program.',
            ],
            [
                'name' => 'Yayasan Lintasan',
                'match' => ['yayasan lintasan', 'lintasan'],
                'type' => 'Beneficiary',
                'order' => 26,
                'desc_id' => 'Mitra program sekaligus lembaga penerima manfaat dalam inisiatif The Community Space.',
                'desc_en' => 'Program partner and beneficiary institution in The Community Space initiative.',
            ],
            [
                'name' => 'Duta Kesehatan Jakarta',
                'match' => ['duta kesehatan jakarta'],
                'type' => 'Beneficiary',
                'order' => 27,
                'desc_id' => 'Organisasi kepemudaan yang pernah mendapatkan dukungan sponsorship dari YOTA untuk program kesehatan.',
                'desc_en' => 'Youth organization supported by YOTA sponsorship for health outreach programs.',
            ],
            [
                'name' => 'Wana Asri untuk Alam',
                'match' => ['wana asri'],
                'type' => 'Beneficiary',
                'order' => 28,
                'desc_id' => 'Komunitas penggerak lingkungan penerima manfaat program The Community Space.',
                'desc_en' => 'Environmental community and beneficiary of The Community Space program.',
            ],
        ];

        $created = 0;
        $updated = 0;
        $deduped = 0;
        $claimedIds = [];

        foreach ($catalog as $item) {
            $matches = Partner::whereNotIn('id', $claimedIds)
                ->get()
                ->filter(function (Partner $p) use ($item) {
                    $nameLower = mb_strtolower(trim((string) $p->name));
                    if ($nameLower === mb_strtolower($item['name'])) {
                        return true;
                    }
                    foreach ($item['match'] as $kw) {
                        if (str_contains($nameLower, $kw)) {
                            return true;
                        }
                    }
                    return false;
                })
                ->sortByDesc(fn (Partner $p) => [! empty(trim((string) $p->logo)) ? 1 : 0, -$p->id])
                ->values();

            $payload = [
                'name' => $item['name'],
                'type' => $item['type'],
                'tier' => $item['tier'] ?? 'standard',
                'is_pinned' => (bool) ($item['is_pinned'] ?? false),
                'description' => [
                    'id' => $item['desc_id'],
                    'en' => $item['desc_en'],
                ],
                'order' => $item['order'],
                'is_active' => true,
            ];

            if ($matches->isNotEmpty()) {
                $primary = $matches->first();
                $claimedIds[] = $primary->id;

                if (empty(trim((string) $primary->logo)) && ! empty($item['logo'])) {
                    $payload['logo'] = $item['logo'];
                }
                if (empty(trim((string) $primary->website_url)) && ! empty($item['website_url'])) {
                    $payload['website_url'] = $item['website_url'];
                }

                $primary->update($payload);
                $updated++;

                foreach ($matches->slice(1) as $dup) {
                    $dup->delete();
                    $deduped++;
                }
            } else {
                $createdRecord = Partner::create(array_merge($payload, [
                    'logo' => $item['logo'] ?? '',
                    'website_url' => $item['website_url'] ?? null,
                ]));
                $claimedIds[] = $createdRecord->id;
                $created++;
            }
        }

        // Hapus sisa duplikat nama yang identik di database
        $seenNames = [];
        foreach (Partner::orderByDesc('is_active')->orderBy('id')->get() as $row) {
            $key = mb_strtolower(trim((string) $row->name));
            if (isset($seenNames[$key])) {
                $row->delete();
                $deduped++;
            } else {
                $seenNames[$key] = true;
            }
        }

        $this->info("Sinkronisasi selesai. Diperbarui: {$updated}, Ditambahkan: {$created}, Duplikat dihapus: {$deduped}.");

        return self::SUCCESS;
    }
}
