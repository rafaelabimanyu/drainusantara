<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyPage;
use App\Models\CoverageArea;
use App\Models\Faq;
use App\Models\Service;
use App\Services\CacheService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PriorityAreaEnrichmentSeeder extends Seeder
{
    public const RIDGID_ARTICLE_SLUG = 'mengenal-mesin-ridgid-fungsi-teknologi-dan-kegunaannya-untuk-mengatasi-saluran-pipa-mampet';

    /**
     * Enrich all remaining 58 recommended priority districts from config/area_priority.php
     * plus 12 core city hubs with unique hyperlocal plumbing profiles & dispatch routes,
     * and sharpen CTR metadata on 4 high-impression quick-win pages.
     */
    public function run(): void
    {
        $this->seedCoreCityHubs();
        $this->seedRemainingPriorityDistricts();
        $this->optimizeRidgidArticleCtr();
        $this->syncLegacyMinuteEstimates();

        CacheService::clearPublicCache();
    }

    private function seedCoreCityHubs(): void
    {
        foreach (self::coreCityHubDefinitions() as $item) {
            $area = CoverageArea::where('slug', $item['slug'])
                ->orWhere(function ($query) use ($item) {
                    $query->where('city', $item['city'])
                        ->where(function ($sub) {
                            $sub->where('type', 'city')
                                ->orWhere('district', '[KOTA]')
                                ->orWhereNull('district')
                                ->orWhere('district', '');
                        });
                })
                ->first();

            if ($area) {
                $dirty = false;
                if (blank($area->local_problem_profile)) {
                    $area->local_problem_profile = $item['local_problem_profile'];
                    $dirty = true;
                }
                if (blank($area->dispatch_route_note) || $this->hasLegacyMinuteEstimate($area->dispatch_route_note)) {
                    $area->dispatch_route_note = $item['dispatch_route_note'];
                    $dirty = true;
                }
                if (! empty($item['ctr_meta_description']) && $this->shouldReplaceCityMetaDescription($area->meta_description, $item['city'])) {
                    $area->meta_description = $item['ctr_meta_description'];
                    $dirty = true;
                }
                if ($dirty) {
                    $area->save();
                }

                continue;
            }

            CoverageArea::create([
                'type' => 'city',
                'province_name' => $item['province_name'],
                'city' => $item['city'],
                'district' => '[KOTA]',
                'slug' => $item['slug'],
                'meta_description' => $item['ctr_meta_description'] ?? null,
                'local_problem_profile' => $item['local_problem_profile'],
                'dispatch_route_note' => $item['dispatch_route_note'],
                'is_active' => true,
                'is_priority' => true,
            ]);
        }
    }

    private function seedRemainingPriorityDistricts(): void
    {
        foreach (self::remainingPriorityDistrictDefinitions() as $item) {
            $cityAlias = ucwords(str_replace('-', ' ', $item['city_slug']));

            $area = CoverageArea::where(function ($query) use ($item, $cityAlias) {
                $query->whereIn('city', [$item['city'], $cityAlias])
                    ->whereRaw('LOWER(district) = ?', [Str::lower($item['district'])]);
            })->orWhere('slug', $item['slug'])->first();

            if ($area) {
                $dirty = false;
                if (blank($area->local_problem_profile)) {
                    $area->local_problem_profile = $item['local_problem_profile'];
                    $dirty = true;
                }
                if (blank($area->dispatch_route_note) || $this->hasLegacyMinuteEstimate($area->dispatch_route_note)) {
                    $area->dispatch_route_note = $item['dispatch_route_note'];
                    $dirty = true;
                }
                if (! empty($item['ctr_meta_description']) && $this->shouldReplaceDistrictMetaDescription($area->meta_description, $item['district'])) {
                    $area->meta_description = $item['ctr_meta_description'];
                    $dirty = true;
                }
                if (! $area->is_priority) {
                    $area->is_priority = true;
                    $dirty = true;
                }
                if ($dirty) {
                    $area->save();
                }

                continue;
            }

            CoverageArea::create([
                'type' => 'district',
                'province_name' => $item['province_name'],
                'city' => $item['city'],
                'district' => $item['district'],
                'slug' => $item['slug'],
                'meta_description' => $item['ctr_meta_description'] ?? null,
                'local_problem_profile' => $item['local_problem_profile'],
                'dispatch_route_note' => $item['dispatch_route_note'],
                'is_active' => true,
                'is_priority' => true,
            ]);
        }
    }

    private function optimizeRidgidArticleCtr(): void
    {
        $article = Article::where('slug', self::RIDGID_ARTICLE_SLUG)->first();
        if (! $article) {
            return;
        }

        $currentMetaTitle = trim((string) $article->meta_title);
        $isLegacyTemplate = $currentMetaTitle === ''
            || str_starts_with(Str::lower($currentMetaTitle), 'mengenal mesin ridgid: fungsi');

        if ($isLegacyTemplate) {
            $article->meta_title = 'Mesin RIDGID Pipa Mampet: Jenis & Cara Kerja';
            $article->meta_description = 'Kenali fungsi mesin RIDGID spiral rotary, FlexShaft, water jetter & kamera CCTV SeeSnake untuk melancarkan pipa mampet tanpa bongkar keramik. Garansi 30 hari.';
            $article->save();
        }
    }

    /**
     * Replace legacy minute-based ETA & duration copy in seeded FAQs, services,
     * and company pages with "secepatnya" without overwriting custom CMS edits.
     */
    private function syncLegacyMinuteEstimates(): void
    {
        $canonicalDuration = (string) config(
            'service_facts.duration_answer',
            'Proses pelancaran mekanis dilakukan secepatnya hingga tuntas tanpa bongkar keramik, menyesuaikan jenis saluran dan tingkat keparahan sumbatan di lokasi.'
        );

        foreach (Faq::all() as $faq) {
            $answer = (string) $faq->answer;
            if (str_contains($answer, '30 hingga 45 menit') && str_contains($answer, '1 hingga 2 jam')) {
                $faq->answer = $canonicalDuration;
                $faq->save();
            } elseif (str_contains($answer, '30 hingga 60 menit') && str_contains(Str::lower($answer), 'kedatangan teknisi')) {
                $faq->answer = 'Teknisi dari posko armada terdekat di kota Anda akan langsung meluncur secepatnya setelah konfirmasi pesanan, menyesuaikan jarak dan kondisi lalu lintas jalan raya.';
                $faq->save();
            }
        }

        foreach (Service::all() as $service) {
            if (! is_array($service->features)) {
                continue;
            }
            $updatedFeatures = array_map(
                static fn ($f) => $f === 'Pengerjaan cepat 30-45 menit' ? 'Pengerjaan secepatnya hingga tuntas' : $f,
                $service->features
            );
            if ($updatedFeatures !== $service->features) {
                $service->features = $updatedFeatures;
                $service->save();
            }
        }

        $kemitraan = CompanyPage::where('page_key', 'kemitraan')->first();
        if ($kemitraan && is_array($kemitraan->sections_data) && isset($kemitraan->sections_data['benefits']) && is_array($kemitraan->sections_data['benefits'])) {
            $sections = $kemitraan->sections_data;
            $changed = false;
            foreach ($sections['benefits'] as &$benefit) {
                if (isset($benefit['desc']) && is_string($benefit['desc']) && str_contains($benefit['desc'], 'dalam waktu 30-45 menit')) {
                    $benefit['desc'] = str_replace('dalam waktu 30-45 menit', 'secepatnya', $benefit['desc']);
                    $changed = true;
                }
            }
            unset($benefit);
            if ($changed) {
                $kemitraan->sections_data = $sections;
                $kemitraan->save();
            }
        }
    }

    private function hasLegacyMinuteEstimate(?string $value): bool
    {
        return (bool) preg_match('/(?:estimasi tiba|dalam estimasi|\()\s*\d+\s*[-–]\s*\d+\s*menit/i', (string) $value);
    }

    private function shouldReplaceCityMetaDescription(?string $current, string $cityName): bool
    {
        $trimmed = trim((string) $current);
        if ($trimmed === '') {
            return true;
        }

        $lower = Str::lower($trimmed);
        $cityLower = Str::lower($cityName);

        return str_starts_with($lower, "jasa pelancaran wastafel, kloset toilet, dan saluran mampet di {$cityLower}")
            || str_starts_with($lower, "jasa saluran pipa mampet di {$cityLower}");
    }

    private function shouldReplaceDistrictMetaDescription(?string $current, string $districtName): bool
    {
        $trimmed = trim((string) $current);
        if ($trimmed === '') {
            return true;
        }

        $lower = Str::lower($trimmed);
        $distLower = Str::lower($districtName);

        return str_starts_with($lower, "jasa pipa mampet wastafel, toilet, & talang air di {$distLower}")
            || str_starts_with($lower, "jasa saluran pipa mampet di {$distLower}");
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function coreCityHubDefinitions(): array
    {
        return [
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Timur',
                'slug' => 'jakarta-timur',
                'ctr_meta_description' => 'Jasa saluran pipa mampet Jakarta Timur tanpa bongkar keramik, No Cure No Pay & garansi 30 hari. Posko siaga 24 jam jangkau Ciracas, Pulo Gadung & Cakung. Cek via WA!',
                'local_problem_profile' => 'Wilayah Jakarta Timur memadukan perumahan lama berhalaman luas, klaster modern, ruko kuliner, dan kawasan industri Pulo Gadung-Cakung. Sumbatan dominan berupa kerak lemak beku di pipa wastafel tanam, sedimen lumpur pada bak kontrol dekat aliran sungai, serta intrusi akar di jalur buangan halaman.',
                'dispatch_route_note' => 'Berpusat langsung di Posko Utama Lubang Buaya (Cipayung) dengan akses cepat via Tol Jagorawi, Tol JORR, Jl. Raya Bogor, dan Jl. Raya Bekasi, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'slug' => 'jakarta-selatan',
                'local_problem_profile' => 'Dominasi rumah tapak besar, townhouse, kafe, restoran, dan gedung perkantoran di Jakarta Selatan membuat jalur pipa banyak menghadapi penumpukan lemak grease trap komersial, penyempitan pipa tanam bawah kitchen set, dan akar pohon pekarangan di saluran bak kontrol.',
                'dispatch_route_note' => 'Armada Posko Jakarta Selatan siaga di koridor TB Simatupang, Fatmawati, Kemang, dan Mampang, siap meluncur secepatnya ke seluruh kecamatan.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Barat',
                'slug' => 'jakarta-barat',
                'local_problem_profile' => 'Kepadatan perumahan klaster, ruko kuliner Tanjung Duren hingga Puri, dan rumah kos mahasiswa di Jakarta Barat sering memicu sumbatan berulang pada trap kloset, bak cuci piring penuh lemak membeku, serta saluran buangan utama berelevasi landai yang mudah menimbun lumpur.',
                'dispatch_route_note' => 'Armada Posko Jakarta Barat bergerak cepat via Jl. Panjang, Jl. Daan Mogot, Jl. S. Parman, dan Tol JORR W1-W2, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Pusat',
                'slug' => 'jakarta-pusat',
                'local_problem_profile' => 'Bangunan perkantoran bertingkat, ruko lama, hotel, dan hunian padat di Jakarta Pusat umumnya menggunakan jalur pipa berbelok-belok dengan banyak sambungan elbow yang rentan mengikat kerak sabun, minyak kantin, dan tisu pada saluran kloset serta floor drain.',
                'dispatch_route_note' => 'Teknisi Posko Jakarta Pusat menjangkau seluruh koridor Thamrin, Menteng, Senen, Gambir, dan Kemayoran secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Utara',
                'slug' => 'jakarta-utara',
                'local_problem_profile' => 'Kawasan pesisir Jakarta Utara dari PIK, Pluit, Sunter, hingga Kelapa Gading kerap mengalami kemiringan pipa buangan landai akibat penurunan muka tanah, kerak lemak restoran seafood/FnB di grease trap, serta endapan pasir dan lumpur pada saluran bak kontrol halaman.',
                'dispatch_route_note' => 'Armada Posko Jakarta Utara meluncur via Tol Ir. Wiyoto Wiyono, Tol Prof. Dr. Sedyatmo, Jl. Yos Sudarso, dan Boulevard Kelapa Gading, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Banten',
                'city' => 'Tangerang Selatan',
                'slug' => 'tangerang-selatan',
                'local_problem_profile' => 'Perumahan kota mandiri Bintaro Jaya, BSD City, dan Serpong memiliki instalasi pipa tanam modern bertingkat serta sentra kuliner ruko yang rentan terhadap sumbatan lemak dapur, talang balkon 2 lantai tersumbat daun, dan grease trap komersial jenuh.',
                'dispatch_route_note' => 'Armada Posko Tangerang Selatan siaga di koridor Tol Pondok Aren-Serpong, Jl. Raya Serpong, dan Bintaro Boulevard, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Depok & Cinere',
                'slug' => 'depok-cinere',
                'local_problem_profile' => 'Permukiman padat sekitar Margonda, Sukmajaya, Cimanggis, dan rumah tapak berhalaman di Cinere sering terkendala sumbatan kloset rumah kos, lemak masakan pada pipa PVC 2 inch, serta endapan tanah merah dan akar pohon di bak kontrol pekarangan.',
                'dispatch_route_note' => 'Teknisi bergerak via Tol Cijago, Tol Depok-Antasari (Desari), Jl. Margonda Raya, dan Jl. Raya Bogor, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Bekasi & Cikarang',
                'slug' => 'bekasi-cikarang',
                'local_problem_profile' => 'Gabungan perumahan klaster padat, sentra kuliner ruko, hingga kawasan industri Cikarang-Cibitung menghadapi kerak lemak dapur tinggi, endapan mineral air tanah pada floor drain kamar mandi, dan luapan bak kontrol belakang saat curah hujan deras.',
                'dispatch_route_note' => 'Armada Posko Bekasi & Cikarang menjangkau seluruh koridor Jl. Kalimalang, Jl. Ahmad Yani, dan Tol Jakarta-Cikampek, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Kota Bandung',
                'slug' => 'bandung',
                'local_problem_profile' => 'Suhu air yang lebih dingin di Kota Bandung mempercepat pembekuan minyak dan lemak di dalam pipa wastafel dapur dan grease trap kafe/restoran, ditambah sedimen pasir halus serta pipa lama di kawasan permukiman dan kampus.',
                'dispatch_route_note' => 'Armada Posko Bandung siaga di koridor Jl. Soekarno-Hatta, Jl. Ir. H. Djuanda (Dago), Buahbatu, dan akses Tol Pasteur-Buahbatu, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kota Semarang',
                'slug' => 'semarang',
                'local_problem_profile' => 'Kontras topografi Semarang Bawah (elevasi landai, endapan lumpur dan pasir pada bak kontrol) dan Semarang Atas (hunian bertingkat, rumah kos kampus Tembalang-Banyumanik) membutuhkan kombinasi spiral baja rotary dan pembilasan tekanan terarah tanpa bongkar lantai.',
                'dispatch_route_note' => 'Armada Posko Semarang menjangkau koridor Simpang Lima, Pandanaran, Banyumanik, Tembalang, hingga Kaligawe dan Tugu secepatnya.',
            ],
            [
                'province_name' => 'Lampung',
                'city' => 'Bandar Lampung',
                'slug' => 'bandar-lampung',
                'ctr_meta_description' => 'Jasa pipa mampet & tukang ledeng Bandar Lampung tanpa bongkar keramik. Posko Kedaton siaga 24 jam ke Tanjung Karang & Sukarame, No Cure No Pay. Cek estimasi via WA!',
                'local_problem_profile' => 'Ruko niaga Tanjung Karang, permukiman padat Kedaton dan Sukarame, hingga hunian pesisir Teluk Betung sering mengalami kerak lemak dapur pada pipa 2 inch, sedimentasi tanah merah di bak kontrol halaman saat hujan lebat, dan sumbatan leher angsa kloset.',
                'dispatch_route_note' => 'Berbasis di Posko Bandar Lampung area Kedaton dengan rute cepat via Jl. Teuku Umar, Jl. Zainal Abidin Pagar Alam, Jl. Raden Intan, dan Jl. Soekarno-Hatta Bypass, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Bali',
                'city' => 'Kabupaten Badung',
                'slug' => 'kabupaten-badung',
                'local_problem_profile' => 'Tingginya kepadatan vila, hotel butik, beach club, dan restoran di Kuta, Seminyak, Canggu, hingga Kuta Selatan memicu penumpukan lemak grease trap skala komersial, pasir pantai di floor drain kamar mandi, serta kerak kapur air tanah pada pipa sanitasi.',
                'dispatch_route_note' => 'Armada Posko Bali bergerak cepat melalui Jl. Sunset Road, Jl. Bypass Ngurah Rai, dan koridor Canggu-Uluwatu, siap meluncur secepatnya.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function remainingPriorityDistrictDefinitions(): array
    {
        return [
            // Jakarta Timur (9)
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Timur',
                'city_slug' => 'jakarta-timur',
                'district' => 'Pulo Gadung',
                'slug' => 'jakarta-timur-pulo-gadung',
                'local_problem_profile' => 'Kawasan industri Pulo Gadung, perumahan Pulo Mas, dan deretan kuliner Kayu Putih-Rawamangun kerap mengalami sumbatan lemak dapur pekat di grease trap kantin, endapan sedimen di bak kontrol pabrik, serta pipa wastafel rumah lama yang menyempit akibat kerak sabun.',
                'dispatch_route_note' => 'Armada Posko Jakarta Timur meluncur melalui Jl. Pemuda, Jl. Perintis Kemerdekaan, dan Jl. Raya Bekasi, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Timur',
                'city_slug' => 'jakarta-timur',
                'district' => 'Ciracas',
                'slug' => 'jakarta-timur-ciracas',
                'local_problem_profile' => 'Perumahan padat di Cibubur, Kelapa Dua Wetan, dan sekitar Jl. Raya Ciracas sering terkendala sumbatan lemak rumah tangga di pipa dapur PVC 2 inch, floor drain kamar mandi melambat akibat rambut, dan bak kontrol halaman yang terhalang akar pohon.',
                'dispatch_route_note' => 'Sangat dekat dari Posko Utama Lubang Buaya via Jl. Raya Bogor, Jl. Lapangan Tembak Cibubur, dan Jl. Raya Ciracas, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Timur',
                'city_slug' => 'jakarta-timur',
                'district' => 'Cipayung',
                'slug' => 'jakarta-timur-cipayung',
                'local_problem_profile' => 'Hunian tapak berhalaman asri di Lubang Buaya, Ceger, Setu, dan Bambu Apus banyak memiliki jalur pipa panjang menuju bak kontrol luar yang rentan intrusi akar tanaman, sedimen tanah hujan, dan kerak lemak beku di saluran cucian dapur.',
                'dispatch_route_note' => 'Berbasis langsung di Posko Utama Drainusantara Lubang Buaya (Cipayung) dengan akses instan via Jl. Raya Hankam, Jl. Raya Setu, dan Jl. Bina Marga, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Timur',
                'city_slug' => 'jakarta-timur',
                'district' => 'Makasar',
                'slug' => 'jakarta-timur-makasar',
                'local_problem_profile' => 'Kompleks perumahan Halim, Pinang Ranti, Cipinang Melayu, dan ruko sekitar Jl. Raya Pondok Gede sering menghadapi sumbatan bak kontrol akibat lumpur halus saat hujan lebat, kerak minyak wastafel dapur, serta saluran kloset duduk yang melambat.',
                'dispatch_route_note' => 'Dekat dengan Posko Jakarta Timur melalui Jl. Raya Pondok Gede, Jl. Halim Perdanakusuma, dan koridor Kalimalang, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Timur',
                'city_slug' => 'jakarta-timur',
                'district' => 'Cakung',
                'slug' => 'jakarta-timur-cakung',
                'local_problem_profile' => 'Klaster modern Jakarta Garden City (JGC), permukiman Penggilingan-Pulo Gebang, dan pergudangan Cakung kerap terkendala endapan lumpur di pipa buangan luar, penumpukan lemak pada sink dapur keluarga dan kantin, serta luapan saluran halaman saat curah hujan tinggi.',
                'dispatch_route_note' => 'Teknisi bergerak cepat dari Posko Jakarta Timur melalui Tol JORR Seksi E1, Jl. Raya Bekasi, dan Jl. Dr. Sumarno, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Timur',
                'city_slug' => 'jakarta-timur',
                'district' => 'Pasar Rebo',
                'slug' => 'jakarta-timur-pasar-rebo',
                'local_problem_profile' => 'Permukiman padat Kalisari, Cijantung, Pekayon, dan ruko sepanjang Jl. Raya Bogor sering mengalami penyumbatan pipa dapur tanam oleh lemak dingin, tisu menumpuk di leher angsa kloset, serta saluran talang air rumah bertingkat yang mampet daun.',
                'dispatch_route_note' => 'Armada meluncur dari Posko Lubang Buaya via Jl. Raya Bogor, Jl. TB Simatupang Timur, dan Jl. Kalisari, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Timur',
                'city_slug' => 'jakarta-timur',
                'district' => 'Kramat Jati',
                'slug' => 'jakarta-timur-kramat-jati',
                'local_problem_profile' => 'Area kuliner Condet, Balekambang, Cawang, dan sekitar Pasar Induk Kramat Jati banyak menghadapi sumbatan lemak berat pada grease trap warung makan, sedimen organik di bak kontrol belakang, serta pipa kamar mandi lama yang penuh kerak.',
                'dispatch_route_note' => 'Teknisi menjangkau Kramat Jati dari Posko Jakarta Timur melalui Jl. Raya Bogor, Jl. Raya Condet, dan Jl. Mayjen Sutoyo, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Timur',
                'city_slug' => 'jakarta-timur',
                'district' => 'Jatinegara',
                'slug' => 'jakarta-timur-jatinegara',
                'local_problem_profile' => 'Rumah tua, ruko niaga Bidara Cina, Cipinang Cempedak, dan koridor Jl. DI Panjaitan umumnya memiliki pipa buangan lama dengan banyak belokan sempit yang mudah tersumbat lemak dapur, gumpalan rambut di floor drain, dan sedimen saluran got.',
                'dispatch_route_note' => 'Armada Posko Jakarta Timur bergerak lewat Jl. DI Panjaitan, Jl. Otto Iskandardinata, dan Jl. Raya Jatinegara Timur, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Timur',
                'city_slug' => 'jakarta-timur',
                'district' => 'Duren Sawit',
                'slug' => 'jakarta-timur-duren-sawit',
                'local_problem_profile' => 'Perumahan besar Pondok Kelapa, Pondok Bambu, Klender, dan deretan kafe sepanjang Jl. Radin Inten hingga Kalimalang sering mengalami kerak lemak tebal di pipa cuci piring tanam, grease trap restoran jenuh, dan bak kontrol penuh endapan sabun.',
                'dispatch_route_note' => 'Armada Posko Jakarta Timur tiba lewat Jl. Raya Kalimalang, Jl. Radin Inten II, dan Jl. Kolonel Sugiono, siap meluncur secepatnya.',
            ],

            // Jakarta Selatan (4)
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'city_slug' => 'jakarta-selatan',
                'district' => 'Kebayoran Baru',
                'slug' => 'jakarta-selatan-kebayoran-baru',
                'local_problem_profile' => 'Restoran premium Senopati-Blok M, perkantoran SCBD, dan rumah besar Dharmawangsa-Gandaria kerap menghadapi kerak lemak pekat di grease trap dan saluran gutter dapur, jalur pipa tanam panjang di bawah lantai marmer, serta akar pohon di bak kontrol taman.',
                'dispatch_route_note' => 'Armada Posko Jakarta Selatan meluncur melalui Jl. Pangeran Antasari, Jl. Panglima Polim, dan Jl. Sisingamangaraja, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'city_slug' => 'jakarta-selatan',
                'district' => 'Tebet',
                'slug' => 'jakarta-selatan-tebet',
                'local_problem_profile' => 'Sentra kuliner padat sepanjang Tebet Raya dan Tebet Barat serta hunian lama dan rumah kos sering mengalami penyumbatan parah pada pipa dapur restoran, grease trap meluap, serta sumbatan kloset dan floor drain kamar mandi akibat kerak sabun.',
                'dispatch_route_note' => 'Teknisi menjangkau Tebet melalui Jl. Prof. Dr. Soepomo, Jl. MT Haryono, dan Jl. Casablanca, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'city_slug' => 'jakarta-selatan',
                'district' => 'Pasar Minggu',
                'slug' => 'jakarta-selatan-pasar-minggu',
                'local_problem_profile' => 'Kawasan hunian Pejaten, Ragunan, Jatipadang, dan ruko kuliner Jl. Raya Pasar Minggu sering menghadapi penyumbatan floor drain kamar mandi, pipa bak kontrol belakang terisi sedimen dan akar tanaman, serta kerak lemak pada pipa wastafel dapur.',
                'dispatch_route_note' => 'Armada Posko Jakarta Selatan meluncur lewat Jl. Raya Pasar Minggu, Jl. Warung Buncit, dan Jl. TB Simatupang, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'city_slug' => 'jakarta-selatan',
                'district' => 'Mampang Prapatan',
                'slug' => 'jakarta-selatan-mampang-prapatan',
                'local_problem_profile' => 'Kafe dan restoran Kemang-Bangka, gedung perkantoran Jl. Gatot Subroto, serta rumah kos Tegal Parang kerap terkendala kerak minyak membatu di pipa wastafel dapur, saluran urinoir perkantoran berkerak, dan floor drain kamar mandi meluap.',
                'dispatch_route_note' => 'Teknisi bergerak melalui Jl. Mampang Prapatan Raya, Jl. Kemang Raya, dan Jl. Kapten Tendean, siap meluncur secepatnya.',
            ],

            // Jakarta Utara (4)
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Utara',
                'city_slug' => 'jakarta-utara',
                'district' => 'Penjaringan',
                'slug' => 'jakarta-utara-penjaringan',
                'local_problem_profile' => 'Perumahan pesisir Pluit dan Muara Karang serta sentra kuliner seafood padat sering mengalami kemiringan pipa buangan landai, penumpukan lemak minyak goreng berat di grease trap dapur, serta sedimen pasir dan lumpur pada bak kontrol halaman.',
                'dispatch_route_note' => 'Armada Posko Jakarta Utara menjangkau Penjaringan via Jl. Pluit Selatan Raya, Jl. Muara Karang, dan Tol Prof. Dr. Sedyatmo, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Utara',
                'city_slug' => 'jakarta-utara',
                'district' => 'Kelapa Gading',
                'slug' => 'jakarta-utara-kelapa-gading',
                'local_problem_profile' => 'Klaster residensial modern dan pusat kuliner ruko Boulevard Kelapa Gading kerap mengalami kerak lemak masif di saluran dapur restoran, sumbatan pipa kloset bertingkat, serta bak kontrol rumah yang cepat penuh endapan saat musim hujan.',
                'dispatch_route_note' => 'Teknisi siaga Posko Jakarta Utara bergerak via Jl. Boulevard Raya, Jl. Yos Sudarso, dan Jl. Perintis Kemerdekaan, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Utara',
                'city_slug' => 'jakarta-utara',
                'district' => 'Pademangan',
                'slug' => 'jakarta-utara-pademangan',
                'local_problem_profile' => 'Ruko niaga Mangga Dua, permukiman padat Pademangan Barat-Timur, dan area komersial sekitar Ancol sering menghadapi penyumbatan pipa wastafel dapur akibat lemak beku, saluran air buangan berelevasi rendah, serta trap kloset tersumbat tisu.',
                'dispatch_route_note' => 'Armada Posko Jakarta Utara meluncur lewat Jl. Gunung Sahari, Jl. RE Martadinata, dan Jl. Benyamin Sueb, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Utara',
                'city_slug' => 'jakarta-utara',
                'district' => 'Sunter',
                'slug' => 'jakarta-utara-sunter',
                'local_problem_profile' => 'Perumahan Sunter Agung-Sunter Jaya, deretan ruko kuliner Danau Sunter, dan bengkel/perkantoran kerap mengalami penumpukan lemak dan oli ringan di bak kontrol, penyempitan pipa cuci piring PVC, serta luapan floor drain saat hujan deras.',
                'dispatch_route_note' => 'Teknisi menjangkau Sunter melalui Jl. Danau Sunter Utara-Selatan, Jl. Yos Sudarso, dan Jl. Sunter Kemayoran, siap meluncur secepatnya.',
            ],

            // Jakarta Pusat (3)
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Pusat',
                'city_slug' => 'jakarta-pusat',
                'district' => 'Senen',
                'slug' => 'jakarta-pusat-senen',
                'local_problem_profile' => 'Ruko niaga Kwitang-Kramat, gedung perkantoran, rumah makan, dan rumah kos mahasiswa sekitar Jl. Salemba Raya sering mengalami sumbatan pipa tua berbelokan rapat akibat lemak dapur, kerak sabun di floor drain, dan benda asing di kloset.',
                'dispatch_route_note' => 'Armada Posko Jakarta Pusat meluncur melalui Jl. Kramat Raya, Jl. Salemba Raya, dan Jl. Letjen Suprapto, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Pusat',
                'city_slug' => 'jakarta-pusat',
                'district' => 'Menteng',
                'slug' => 'jakarta-pusat-menteng',
                'local_problem_profile' => 'Rumah kolonial dan hunian mewah berhalaman rindang di Menteng, Cikini, dan Gondangdia sering terkendala intrusi akar pohon besar pada pipa bak kontrol taman, jalur pipa keramik/besi tua, serta lemak dapur restoran sepanjang koridor Cikini-Sabang.',
                'dispatch_route_note' => 'Teknisi Posko Jakarta Pusat bergerak via Jl. Diponegoro, Jl. Teuku Umar, dan Jl. Cikini Raya, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Pusat',
                'city_slug' => 'jakarta-pusat',
                'district' => 'Kemayoran',
                'slug' => 'jakarta-pusat-kemayoran',
                'local_problem_profile' => 'Apartemen, gedung pameran, perkantoran, serta permukiman padat Cempaka Baru-Sumur Batu sering menghadapi penyumbatan pipa vertikal kamar mandi, kerak lemak dapur kantin, dan sedimen halus di bak kontrol menuju drainase lingkungan.',
                'dispatch_route_note' => 'Armada menjangkau Kemayoran lewat Jl. Benyamin Sueb, Jl. Angkasa, dan Jl. Garuda, siap meluncur secepatnya.',
            ],

            // Jakarta Barat (1)
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Barat',
                'city_slug' => 'jakarta-barat',
                'district' => 'Puri Kembangan',
                'slug' => 'jakarta-barat-puri-kembangan',
                'local_problem_profile' => 'Klaster modern Puri Indah, ruko perkantoran dan kuliner Kembangan, serta hunian 2-3 lantai sering mengalami kerak lemak dapur pada pipa tanam bawah lantai granit, grease trap restoran jenuh, dan talang balkon tersumbat kotoran daun.',
                'dispatch_route_note' => 'Dekat dari Posko Jakarta Barat melalui Jl. Puri Indah Raya, Jl. Pesanggrahan, dan akses Tol JORR W2 Kembangan, siap meluncur secepatnya.',
            ],

            // Tangerang Selatan (3)
            [
                'province_name' => 'Banten',
                'city' => 'Tangerang Selatan',
                'city_slug' => 'tangerang-selatan',
                'district' => 'Bintaro',
                'slug' => 'tangerang-selatan-bintaro',
                'ctr_meta_description' => 'Jasa pipa mampet Bintaro Jaya Sektor 1-9 & Pondok Aren tanpa bongkar keramik. Spiral baja Ridgid, No Cure No Pay, garansi 30 hari. Konsultasi estimasi gratis via WA!',
                'local_problem_profile' => 'Perumahan klaster Bintaro Jaya Sektor 1 hingga Sektor 9, ruko kuliner Emerald-Boulevard, dan hunian 2 lantai kerap menghadapi penyumbatan lemak dapur di pipa tanam PVC, talang air balkon mampet lumut, serta akar pohon taman masuk ke bak kontrol halaman.',
                'dispatch_route_note' => 'Armada Posko Tangerang Selatan siaga menjangkau seluruh Sektor 1-9 Bintaro via Jl. Boulevard Bintaro Jaya dan Tol Pondok Aren, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Banten',
                'city' => 'Tangerang Selatan',
                'city_slug' => 'tangerang-selatan',
                'district' => 'BSD City',
                'slug' => 'tangerang-selatan-bsd-city',
                'local_problem_profile' => 'Klaster residensial modern, ruko perkantoran, dan sentra kuliner The Breeze-Pasar Modern BSD sering mengalami kerak minyak membeku di pipa sink dapur, grease trap kafe penuh lemak padat, dan floor drain kamar mandi atas yang melambat.',
                'dispatch_route_note' => 'Teknisi meluncur melalui Tol Serpong-Balaraja, Jl. Letnan Sutopo, dan Jl. Pahlawan Seribu BSD, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Banten',
                'city' => 'Tangerang Selatan',
                'city_slug' => 'tangerang-selatan',
                'district' => 'Serpong',
                'slug' => 'tangerang-selatan-serpong',
                'local_problem_profile' => 'Perumahan Gading Serpong, Alam Sutera perbatasan, dan deretan ruko kuliner sepanjang Jl. Raya Serpong kerap terkendala sumbatan lemak dapur restoran, sedimen pasir halus di bak kontrol belakang, dan saluran floor drain kamar mandi yang bau got.',
                'dispatch_route_note' => 'Armada Posko Tangerang Selatan bergerak via Jl. Raya Serpong, Jl. Boulevard Gading Serpong, dan akses Tol BSD, siap meluncur secepatnya.',
            ],

            // Depok & Cinere (3)
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Depok & Cinere',
                'city_slug' => 'depok-cinere',
                'district' => 'Cinere',
                'slug' => 'depok-cinere-cinere',
                'local_problem_profile' => 'Rumah tapak berhalaman luas di Puri Cinere, Megapolitan, Gandul, dan ruko Jl. Cinere Raya sering mengalami intrusi akar pohon ke jalur bak kontrol luar, endapan lemak dapur pada pipa tanam lama, serta luapan saluran halaman saat hujan lebat.',
                'dispatch_route_note' => 'Teknisi menjangkau Cinere cepat lewat Tol Depok-Antasari (Desari), Jl. Cinere Raya, dan Jl. Karang Tengah, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Depok & Cinere',
                'city_slug' => 'depok-cinere',
                'district' => 'Sukmajaya',
                'slug' => 'depok-cinere-sukmajaya',
                'local_problem_profile' => 'Perumahan padat Depok II Tengah-Timur, Mekarjaya, dan deretan kuliner Jl. Tole Iskandar serta Jl. Juanda kerap menghadapi penyumbatan pipa wastafel PVC 2 inch oleh lemak dingin, bak kontrol penuh sedimen sabun, dan sumbatan kloset duduk.',
                'dispatch_route_note' => 'Armada meluncur melalui Jl. Ir. H. Juanda, Jl. Tole Iskandar, dan akses Tol Cijago, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Depok & Cinere',
                'city_slug' => 'depok-cinere',
                'district' => 'Cimanggis',
                'slug' => 'depok-cinere-cimanggis',
                'local_problem_profile' => 'Kawasan rumah kos dan kuliner Kelapa Dua, klaster Raffles Hills-Cibubur perbatasan, serta perumahan Mekarsari sering mengalami sumbatan lemak dapur berulang, floor drain melambat karena rambut dan kerak sabun, serta talang air penuh daun.',
                'dispatch_route_note' => 'Dekat dari Posko Lubang Buaya-Cibubur via Jl. Raya Bogor, Tol Jagorawi (Exit Cimanggis), dan Jl. Akses UI Kelapa Dua, siap meluncur secepatnya.',
            ],

            // Bekasi & Cikarang (2)
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Bekasi & Cikarang',
                'city_slug' => 'bekasi-cikarang',
                'district' => 'Bekasi Selatan',
                'slug' => 'bekasi-cikarang-bekasi-selatan',
                'local_problem_profile' => 'Sentra kuliner Grand Galaxy City, perumahan Pekayon-Kemang Pratama, dan ruko sepanjang Jl. Ahmad Yani kerap menghadapi penumpukan lemak tebal di grease trap dapur, pipa wastafel tanam melambat, serta bak kontrol rumah yang balik air saat hujan deras.',
                'dispatch_route_note' => 'Armada Posko Bekasi & Cikarang bergerak lewat Jl. KH Noer Ali (Kalimalang), Jl. Ahmad Yani, dan Exit Tol Bekasi Barat, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Bekasi & Cikarang',
                'city_slug' => 'bekasi-cikarang',
                'district' => 'Cikarang Selatan',
                'slug' => 'bekasi-cikarang-cikarang-selatan',
                'local_problem_profile' => 'Klaster residensial Lippo Cikarang, kawasan industri EJIP-Hyundai, dan restoran ekspatriat sepanjang Jl. MH Thamrin sering mengalami sumbatan grease trap restoran berlemak padat, kerak mineral air tanah pada floor drain, dan pipa buangan kantin jenuh.',
                'dispatch_route_note' => 'Teknisi menjangkau Cikarang Selatan melalui Tol Jakarta-Cikampek (Exit Cikarang Selatan/Cibatu) dan Jl. MH Thamrin Lippo Cikarang, siap meluncur secepatnya.',
            ],

            // Bogor (2)
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Bogor',
                'city_slug' => 'bogor',
                'district' => 'Cibinong',
                'slug' => 'bogor-cibinong',
                'local_problem_profile' => 'Perumahan berkembang sekitar Pakansari, komplek perkantoran Pemda Cibinong, dan ruko sepanjang Jl. Raya Bogor-Tegar Beriman sering mengalami luapan talang air dan bak kontrol akibat curah hujan tinggi, sedimen tanah merah, serta lemak dapur di pipa PVC.',
                'dispatch_route_note' => 'Armada Posko Bogor meluncur lewat Tol Jagorawi (Exit Citeureup/Cibinong), Jl. Tegar Beriman, dan Jl. Raya Jakarta-Bogor, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Bogor',
                'city_slug' => 'bogor',
                'district' => 'Sentul City',
                'slug' => 'bogor-sentul-city',
                'local_problem_profile' => 'Hunian modern berhalaman hijau dan berkontur di Sentul City serta restoran keluarga koridor Jl. MH Thamrin kerap terkendala intrusi akar tanaman ke jalur bak kontrol luar, lemak dapur membeku karena udara sejuk, dan talang atap penuh daun kering.',
                'dispatch_route_note' => 'Teknisi menjangkau seluruh klaster Sentul City lewat Tol Jagorawi (Exit Sentul Selatan) dan Jl. MH Thamrin Sentul, siap meluncur secepatnya.',
            ],

            // Tangerang Kota (2)
            [
                'province_name' => 'Banten',
                'city' => 'Tangerang Kota',
                'city_slug' => 'tangerang-kota',
                'district' => 'Cipondoh',
                'slug' => 'tangerang-kota-cipondoh',
                'local_problem_profile' => 'Klaster modern Green Lake City, Banjar Wijaya, Poris, dan deretan kuliner Jl. KH Hasyim Ashari sering menghadapi sumbatan lemak dapur di pipa tanam 2 inch, endapan lumpur halus di bak kontrol belakang, serta floor drain kamar mandi melambat.',
                'dispatch_route_note' => 'Armada Posko Tangerang meluncur lewat Jl. KH Hasyim Ashari, Jl. Cipondoh Raya, dan akses Tol Karang Tengah, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Banten',
                'city' => 'Tangerang Kota',
                'city_slug' => 'tangerang-kota',
                'district' => 'Pinang',
                'slug' => 'tangerang-kota-pinang',
                'local_problem_profile' => 'Kawasan Alam Sutera sisi Tangerang, perumahan Pinang Griya-Kunciran, dan ruko kuliner Jl. Rasuna Said kerap mengalami penumpukan lemak di grease trap restoran, penyempitan pipa cuci piring rumah tangga, dan sumbatan saluran buangan halaman.',
                'dispatch_route_note' => 'Teknisi bergerak lewat Tol Jakarta-Tangerang (Exit Kunciran), Jl. Sultan Ageng Tirtayasa, dan Jl. HR Rasuna Said, siap meluncur secepatnya.',
            ],

            // Kota Bandung (2)
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Kota Bandung',
                'city_slug' => 'bandung',
                'district' => 'Dago',
                'slug' => 'kota-bandung-dago',
                'local_problem_profile' => 'Kafe, restoran, vila, dan rumah kost mahasiswa sepanjang Jl. Ir. H. Djuanda hingga Dago Pakar menghadapi suhu air dingin yang membuat lemak dapur sangat cepat mengeras di pipa wastafel dan grease trap, ditambah intrusi akar pohon di bak kontrol taman.',
                'dispatch_route_note' => 'Armada Posko Bandung menjangkau Dago Bawah hingga Dago Atas melalui Jl. Ir. H. Djuanda, Jl. Dipatiukur, dan Jl. Tubagus Ismail, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Kota Bandung',
                'city_slug' => 'bandung',
                'district' => 'Buahbatu',
                'slug' => 'kota-bandung-buahbatu',
                'local_problem_profile' => 'Perumahan padat Margacinta, Ciwastra, deretan kuliner Jl. Buahbatu, dan area ruko Soekarno-Hatta kerap terkendala kerak lemak beku di saluran dapur, endapan pasir halus di bak kontrol, serta floor drain kamar mandi yang lambat surut.',
                'dispatch_route_note' => 'Teknisi meluncur cepat melalui Jl. Buahbatu, Jl. Soekarno-Hatta, dan Exit Tol Buahbatu, siap meluncur secepatnya.',
            ],

            // Kabupaten Bandung (1)
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Kabupaten Bandung',
                'city_slug' => 'kabupaten-bandung',
                'district' => 'Rancaekek',
                'slug' => 'kabupaten-bandung-rancaekek',
                'local_problem_profile' => 'Perumahan padat Rancaekek Kencana, rumah kontrakan pekerja pabrik tekstil, dan ruko sepanjang Jl. Raya Garut-Bandung sering mengalami sumbatan serat kain dan kerak sabun di floor drain, sedimen lumpur di bak kontrol, serta pipa dapur berlemak dingin.',
                'dispatch_route_note' => 'Armada Posko Bandung menjangkau Rancaekek via Tol Padaleunyi (Exit Cileunyi) dan Jl. Raya Rancaekek, siap meluncur secepatnya.',
            ],

            // Kota Cimahi (1)
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Kota Cimahi',
                'city_slug' => 'kota-cimahi',
                'district' => 'Cimahi Tengah',
                'slug' => 'kota-cimahi-cimahi-tengah',
                'local_problem_profile' => 'Ruko niaga Jl. Gandawijaya-Alun-alun Cimahi, hunian padat Baros-Cigugur Tengah, dan bangunan lama sering memiliki jalur pipa PVC kecil dengan banyak siku elbow yang cepat tersumbat lemak dapur membeku, rambut kamar mandi, dan tisu kloset.',
                'dispatch_route_note' => 'Teknisi dari Posko Bandung Raya tiba lewat Tol Padaleunyi (Exit Baros) dan Jl. Jenderal H. Amir Machmud, siap meluncur secepatnya.',
            ],

            // Kota Semarang (6)
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kota Semarang',
                'city_slug' => 'semarang',
                'district' => 'Semarang Selatan',
                'slug' => 'kota-semarang-semarang-selatan',
                'local_problem_profile' => 'Kawasan pusat kuliner Pleburan, ruko Jl. Ahmad Yani-Peterongan, dan hunian sekitar Simpang Lima sering mengalami kerak lemak restoran pekat pada pipa dapur dan grease trap, serta pipa pembuangan lama yang menyempit akibat endapan sabun.',
                'dispatch_route_note' => 'Armada Posko Semarang bergerak cepat melalui Jl. Ahmad Yani, Jl. MT Haryono, dan Jl. Sriwijaya, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kota Semarang',
                'city_slug' => 'semarang',
                'district' => 'Banyumanik',
                'slug' => 'kota-semarang-banyumanik',
                'local_problem_profile' => 'Perumahan besar Semarang Atas (Srondol, Ngesrep, Pudakpayung) dan deretan rumah makan sepanjang Jl. Setiabudi sering mengalami sumbatan pipa dapur akibat lemak rumah tangga, akar pohon pekarangan di bak kontrol, serta saluran talang air hujan.',
                'dispatch_route_note' => 'Teknisi Posko Semarang meluncur via Jl. Setiabudi, Jl. Antonius, dan akses Tol Banyumanik, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kota Semarang',
                'city_slug' => 'semarang',
                'district' => 'Gayamsari',
                'slug' => 'kota-semarang-gayamsari',
                'local_problem_profile' => 'Permukiman padat sekitar Jl. Majapahit, Kaligawe Selatan, dan koridor Masjid Agung Jawa Tengah kerap menghadapi elevasi saluran landai, endapan lumpur halus di bak kontrol saat genangan hujan, dan kerak lemak di pipa wastafel dapur.',
                'dispatch_route_note' => 'Armada menjangkau Gayamsari lewat Jl. Majapahit, Jl. Soekarno-Hatta (Arteri), dan Exit Tol Gayamsari, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kota Semarang',
                'city_slug' => 'semarang',
                'district' => 'Tembalang',
                'slug' => 'kota-semarang-tembalang',
                'local_problem_profile' => 'Tingginya kepadatan rumah kost mahasiswa sekitar kampus UNDIP, ruko kuliner Jl. Sirojudin-Banjarsari, dan klaster Bukit Kencana sering memicu sumbatan kloset akibat tisu/benda asing, pipa induk kost jenuh kerak sabun, dan lemak dapur warung makan.',
                'dispatch_route_note' => 'Teknisi meluncur melalui Jl. Prof. Soedarto, Jl. Ketileng Raya, dan akses Tol Tembalang, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kota Semarang',
                'city_slug' => 'semarang',
                'district' => 'Tugu',
                'slug' => 'kota-semarang-tugu',
                'local_problem_profile' => 'Kawasan Industri Wijayakusuma (KIW), pergudangan sepanjang Jl. Walisongo (Pantura), dan permukiman Mangkang-Tugurejo sering mengalami sedimen lumpur dan pasir pada bak kontrol industri, lemak kantin karyawan, serta saluran floor drain berelevasi rendah.',
                'dispatch_route_note' => 'Armada Posko Semarang bergerak lewat Jl. Walisongo (Pantura Barat) dan akses Tol Krapyak-Kalikangkung, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kota Semarang',
                'city_slug' => 'semarang',
                'district' => 'Candisari',
                'slug' => 'kota-semarang-candisari',
                'local_problem_profile' => 'Hunian berkontur di kawasan Candi Baru, Karanganyar Gunung, Jatingaleh, dan hotel/kafe Jl. Sultan Agung sering memiliki jalur pipa bertingkat panjang yang rentan penumpukan lemak dapur, kerak kapur, dan daun di saluran drainase teras.',
                'dispatch_route_note' => 'Teknisi menjangkau Candisari melalui Jl. Sultan Agung, Jl. Dr. Wahidin, dan Jl. Teuku Umar Jatingaleh, siap meluncur secepatnya.',
            ],

            // Kabupaten Semarang (1)
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kabupaten Semarang',
                'city_slug' => 'kabupaten-semarang',
                'district' => 'Ungaran Barat',
                'slug' => 'kabupaten-semarang-ungaran-barat',
                'local_problem_profile' => 'Perumahan sejuk sekitar Alun-alun Ungaran, koridor pabrik dan kuliner Jl. Diponegoro, serta hunian berhalaman luas sering menghadapi lemak dapur cepat mengeras di pipa PVC, intrusi akar tanaman di bak kontrol, dan luapan talang saat hujan deras.',
                'dispatch_route_note' => 'Armada Posko Semarang meluncur cepat via Tol Semarang-Solo (Exit Ungaran) dan Jl. Diponegoro, siap meluncur secepatnya.',
            ],

            // Kabupaten Demak (5)
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kabupaten Demak',
                'city_slug' => 'demak',
                'district' => 'Sayung',
                'slug' => 'kabupaten-demak-sayung',
                'local_problem_profile' => 'Kawasan industri dan gudang sepanjang Jl. Raya Semarang-Demak serta permukiman pesisir Sayung sering mengalami elevasi saluran buangan sangat landai, penumpukan sedimen lumpur halus di bak kontrol, dan lemak kantin pekerja pada pipa dapur.',
                'dispatch_route_note' => 'Armada menjangkau Sayung langsung dari koridor Semarang Timur via Jl. Raya Pantura Kaligawe-Sayung dan Tol Semarang-Demak, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kabupaten Demak',
                'city_slug' => 'demak',
                'district' => 'Bonang',
                'slug' => 'kabupaten-demak-bonang',
                'local_problem_profile' => 'Hunian pesisir dan jalur permukiman sekitar Jl. Raya Bonang-Demak kerap terkendala endapan pasir halus di saluran kamar mandi dan bak kontrol belakang, pipa PVC berkerak mineral air tanah, serta saluran cuci piring tersumbat lemak.',
                'dispatch_route_note' => 'Teknisi bergerak dari Posko Semarang-Demak via Tol Semarang-Demak dan Jl. Sultan Fatah menuju koridor Bonang, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kabupaten Demak',
                'city_slug' => 'demak',
                'district' => 'Mranggen',
                'slug' => 'kabupaten-demak-mranggen',
                'local_problem_profile' => 'Perumahan berkembang padat di Pucang Gading, Batursari, dan deretan ruko Jl. Raya Mranggen sering mengalami penyumbatan pipa wastafel dapur oleh lemak rumah tangga, floor drain kamar mandi melambat, serta bak kontrol tersumbat sedimen sabun.',
                'dispatch_route_note' => 'Berbatasan langsung dengan Semarang Timur sehingga armada tiba cepat via Jl. Brigjen Sudiarto (Majapahit) dan Jl. Raya Mranggen, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kabupaten Demak',
                'city_slug' => 'demak',
                'district' => 'Dempet',
                'slug' => 'kabupaten-demak-dempet',
                'local_problem_profile' => 'Permukiman rumah tapak dan ruko sepanjang koridor Jl. Raya Dempet-Godong kerap menghadapi sedimentasi tanah liat di jalur bak kontrol halaman, penyempitan saluran dapur PVC akibat lemak masakan, dan sumbatan leher angsa kloset.',
                'dispatch_route_note' => 'Armada menjangkau Dempet melalui koridor Jl. Lingkar Demak dan Jl. Raya Demak-Purwodadi, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kabupaten Demak',
                'city_slug' => 'demak',
                'district' => 'Mijen',
                'slug' => 'kabupaten-demak-mijen',
                'local_problem_profile' => 'Rumah tinggal dan usaha kuliner lokal sekitar jalur Mijen-Welahan sering terkendala sumbatan endapan tanah dan daun pada pipa pembuangan belakang rumah, kerak lemak dapur, serta saluran floor drain kamar mandi yang lambat mengalir.',
                'dispatch_route_note' => 'Teknisi meluncur via Jl. Raya Demak-Kudus dan koridor Mijen-Welahan, siap meluncur secepatnya.',
            ],

            // Bandar Lampung (1)
            [
                'province_name' => 'Lampung',
                'city' => 'Bandar Lampung',
                'city_slug' => 'bandar-lampung',
                'district' => 'Kedaton',
                'slug' => 'bandar-lampung-kedaton',
                'local_problem_profile' => 'Pusat kuliner, rumah kost mahasiswa sekitar Jl. Teuku Umar dan Jl. Zainal Abidin Pagar Alam, serta perumahan padat Kedaton sering mengalami sumbatan lemak dapur di pipa tanam, kerak sabun di floor drain kamar mandi, dan kloset mampet tisu.',
                'dispatch_route_note' => 'Berbasis langsung di Posko Armada Bandar Lampung area Kedaton dengan akses instan lewat Jl. Teuku Umar dan Jl. ZA Pagar Alam, siap meluncur secepatnya.',
            ],

            // Kota Denpasar (1)
            [
                'province_name' => 'Bali',
                'city' => 'Kota Denpasar',
                'city_slug' => 'kota-denpasar',
                'district' => 'Denpasar Selatan',
                'slug' => 'kota-denpasar-denpasar-selatan',
                'local_problem_profile' => 'Kawasan hunian Renon, Panjer, Sesetan, hingga koridor wisata Sanur sering menghadapi sumbatan lemak grease trap restoran dan kafe, endapan pasir halus pada floor drain kamar mandi vila, serta kerak kapur air tanah pada pipa PVC.',
                'dispatch_route_note' => 'Armada Posko Bali meluncur melalui Jl. Bypass Ngurah Rai, Jl. Raya Sesetan, dan Jl. Tukad Yeh Aya Renon, siap meluncur secepatnya.',
            ],

            // Kabupaten Badung (4)
            [
                'province_name' => 'Bali',
                'city' => 'Kabupaten Badung',
                'city_slug' => 'kabupaten-badung',
                'district' => 'Kuta Selatan',
                'slug' => 'kabupaten-badung-kuta-selatan',
                'local_problem_profile' => 'Resor, vila tebing, dan restoran di Jimbaran, Ungasan, Pecatu, hingga Nusa Dua kerap mengalami pengerasan kerak kapur air bukit pada dinding pipa, lemak masif pada grease trap dapur hotel/restoran seafood, dan pasir pantai di floor drain.',
                'dispatch_route_note' => 'Armada Posko Bali menjangkau Kuta Selatan melalui Tol Bali Mandara, Jl. Bypass Ngurah Rai, dan Jl. Raya Uluwatu, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Bali',
                'city' => 'Kabupaten Badung',
                'city_slug' => 'kabupaten-badung',
                'district' => 'Canggu',
                'slug' => 'kabupaten-badung-canggu',
                'local_problem_profile' => 'Kafe populer, beach club, dan deretan vila sewa harian di Berawa, Batu Bolong, hingga Pererenan sering mengalami penumpukan lemak cepat di grease trap komersial, rambut dan pasir di floor drain kamar mandi tamu, serta bak kontrol penuh sedimen.',
                'dispatch_route_note' => 'Teknisi meluncur dari Posko Bali melalui Jl. Raya Canggu, Jl. Pantai Berawa, dan koridor Kerobokan, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Bali',
                'city' => 'Kabupaten Badung',
                'city_slug' => 'kabupaten-badung',
                'district' => 'Kuta',
                'slug' => 'kabupaten-badung-kuta',
                'local_problem_profile' => 'Hotel, penginapan, dan deretan restoran sepanjang Jl. Legian, Jl. Kartika Plaza, hingga Sunset Road membutuhkan pembersihan rutin grease trap berlemak pekat, pelancaran kloset kamar tamu tanpa bongkar ubin, dan pembersihan pasir di saluran kamar mandi.',
                'dispatch_route_note' => 'Dekat dari jalur utama Posko Bali via Jl. Sunset Road, Jl. Raya Kuta, dan Jl. Bypass Ngurah Rai, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Bali',
                'city' => 'Kabupaten Badung',
                'city_slug' => 'kabupaten-badung',
                'district' => 'Seminyak',
                'slug' => 'kabupaten-badung-seminyak',
                'local_problem_profile' => 'Vila butik berlantai batu alam, restoran fine dining Jl. Kayu Aya (Oberoi), dan kafe Jl. Petitenget sangat rentan terhadap sumbatan lemak dapur komersial serta endapan sabun dan pasir di jalur pipa tanam yang wajib ditangani tanpa merusak lantai.',
                'dispatch_route_note' => 'Armada Posko Bali bergerak cepat lewat Jl. Sunset Road, Jl. Raya Seminyak, dan Jl. Petitenget, siap meluncur secepatnya.',
            ],

            // Kabupaten Gianyar (1)
            [
                'province_name' => 'Bali',
                'city' => 'Kabupaten Gianyar',
                'city_slug' => 'kabupaten-gianyar',
                'district' => 'Ubud',
                'slug' => 'kabupaten-gianyar-ubud',
                'local_problem_profile' => 'Resor tropis, vila berhalaman kebun rimbun, dan restoran sepanjang Jl. Raya Ubud-Monkey Forest kerap menghadapi intrusi akar tanaman tropis ke pipa bak kontrol, penumpukan lemak dapur kafe, serta daun dan lumut di saluran drainase terbuka.',
                'dispatch_route_note' => 'Armada Posko Bali menjangkau Ubud melalui koridor Jl. Raya Sakah, Jl. Raya Mas, dan Jl. Raya Andong, siap meluncur secepatnya.',
            ],

            // Kabupaten Jembrana (1)
            [
                'province_name' => 'Bali',
                'city' => 'Kabupaten Jembrana',
                'city_slug' => 'kabupaten-jembrana',
                'district' => 'Gilimanuk',
                'slug' => 'kabupaten-jembrana-gilimanuk',
                'local_problem_profile' => 'Rumah makan jalur penyeberangan pelabuhan, penginapan transit, dan hunian pesisir Gilimanuk sering menghadapi kerak lemak dapur tinggi, endapan pasir di bak kontrol dan floor drain, serta sumbatan kloset fasilitas umum.',
                'dispatch_route_note' => 'Armada Posko Bali melayani panggilan terjadwal dan darurat ke Gilimanuk melalui jalur utama Jl. Raya Denpasar-Gilimanuk.',
            ],

            // Kabupaten Klungkung (1)
            [
                'province_name' => 'Bali',
                'city' => 'Kabupaten Klungkung',
                'city_slug' => 'kabupaten-klungkung',
                'district' => 'Klungkung',
                'slug' => 'kabupaten-klungkung-klungkung',
                'local_problem_profile' => 'Ruko niaga Semarapura, rumah makan, dan hunian sekitar Jl. Untung Surapati-Jl. Puputan sering mengalami penyumbatan pipa wastafel akibat lemak dapur mengeras, kerak kapur air tanah pada saluran kamar mandi, dan endapan pasir di bak kontrol.',
                'dispatch_route_note' => 'Armada Posko Bali meluncur ke Semarapura (Klungkung) melalui Jl. Bypass Prof. Dr. Ida Bagus Mantra, siap meluncur secepatnya.',
            ],
        ];
    }
}
