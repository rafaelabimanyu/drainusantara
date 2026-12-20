<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CoverageArea;
use App\Services\CacheService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GscIndexingRemediationSeeder extends Seeder
{
    public const SEMARANG_ARTICLE_SLUG = 'jasa-saluran-pipa-mampet-semarang-perbaikan-cepat-tanpa-bongkar-keramik';

    /**
     * Enrich all 15 districts stuck in GSC "Crawled - currently not indexed"
     * (including Tanjung Karang Pusat de-indexed on 2026-12-19) with unique
     * hyperlocal plumbing profiles & dispatch routes, and de-cannibalize
     * the Semarang geo-article title/meta toward educational intent.
     */
    public function run(): void
    {
        $this->seedUnindexedDistrictHyperlocalData();
        $this->decannibalizeSemarangArticle();

        CacheService::clearPublicCache();
    }

    private function seedUnindexedDistrictHyperlocalData(): void
    {
        $districts = [
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'city_slug' => 'jakarta-selatan',
                'district' => 'Cilandak',
                'slug' => 'jakarta-selatan-cilandak',
                'local_problem_profile' => 'Kawasan hunian besar, townhouse, dan kafe sepanjang Cipete, Fatmawati, dan koridor TB Simatupang sering menghadapi kerak lemak dapur tebal pada pipa tanam 2 inch, pengendapan grease trap komersial, serta intrusi akar pohon pekarangan di jalur bak kontrol halaman.',
                'dispatch_route_note' => 'Armada diberangkatkan dari Posko Jakarta Selatan via Jl. Raya Fatmawati, Jl. Pangeran Antasari, dan akses Tol JORR TB Simatupang dengan estimasi tiba 30-45 menit.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'city_slug' => 'jakarta-selatan',
                'district' => 'Jagakarsa',
                'slug' => 'jakarta-selatan-jagakarsa',
                'local_problem_profile' => 'Kawasan perumahan klaster, rumah tapak berhalaman luas, dan area sekitar Lenteng Agung, Ciganjur, serta Srengseng Sawah sering menghadapi intrusi akar tanaman ke jalur pipa bak kontrol pekarangan, endapan lemak dapur rumah tangga pada pipa PVC tanam, dan luapan floor drain halaman belakang saat hujan deras.',
                'dispatch_route_note' => 'Teknisi bergerak dari Posko Jakarta Selatan melewati Jl. Raya Lenteng Agung, Jl. Moh. Kahfi I-II, dan akses Tol Depok-Antasari (Desari) dengan estimasi tiba 25-40 menit.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'city_slug' => 'jakarta-selatan',
                'district' => 'Pancoran',
                'slug' => 'jakarta-selatan-pancoran',
                'local_problem_profile' => 'Kepadatan gedung perkantoran, apartemen, rumah kos karyawan, serta deretan kuliner sepanjang Kalibata, Duren Tiga, dan koridor Jl. Raya Pasar Minggu kerap memicu penyumbatan pipa vertikal kamar mandi, kerak lemak kental di sink dapur usaha kuliner, dan sumbatan leher angsa kloset akibat tisu atau benda asing.',
                'dispatch_route_note' => 'Armada Posko Jakarta Selatan menjangkau Pancoran melalui Jl. MT Haryono, Jl. Raya Kalibata, dan Jl. Raya Pasar Minggu dengan estimasi tiba 20-35 menit.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Barat',
                'city_slug' => 'jakarta-barat',
                'district' => 'Kebon Jeruk',
                'slug' => 'jakarta-barat-kebon-jeruk',
                'local_problem_profile' => 'Klaster perumahan padat dan deretan ruko perkantoran sekitar Jalan Panjang, Meruya, dan Pesanggrahan kerap mengalami sumbatan pipa wastafel dapur akibat lemak beku, floor drain kamar mandi meluap saat hujan deras, dan sedimen lumpur di pipa buangan utama menuju got lingkungan.',
                'dispatch_route_note' => 'Berbasis langsung di Posko Armada Jakarta Barat area Kebon Jeruk dengan akses cepat lewat Jl. Perjuangan, Jl. Panjang, dan Gerbang Tol Kebon Jeruk (estimasi tiba 20-35 menit).',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Barat',
                'city_slug' => 'jakarta-barat',
                'district' => 'Grogol Petamburan',
                'slug' => 'jakarta-barat-grogol-petamburan',
                'local_problem_profile' => 'Tingginya kepadatan rumah kos, ruko kuliner Tanjung Duren, dan gedung kampus sekitar Jl. S. Parman dan Jl. Daan Mogot memicu penyumbatan berulang pada saluran kloset duduk, bak cuci piring dapur resto, serta jalur pipa vertikal lama yang menyempit akibat kerak sabun dan lemak.',
                'dispatch_route_note' => 'Mobilisasi dari Posko Jakarta Barat melalui koridor Jl. S. Parman, Jl. Tanjung Duren Raya, dan Jl. Kyai Tapa dengan estimasi tiba 25-40 menit.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Barat',
                'city_slug' => 'jakarta-barat',
                'district' => 'Kalideres',
                'slug' => 'jakarta-barat-kalideres',
                'local_problem_profile' => 'Perumahan padat Citra Garden, Pegadungan, Semanan, serta pergudangan dan ruko di sepanjang Jl. Daan Mogot dan Jl. Peta Selatan sering terkendala kemiringan saluran buangan yang landai, endapan lumpur halus saat genangan hujan, serta kerak minyak dan sabun membatu pada pipa dapur dan bak kontrol depan rumah.',
                'dispatch_route_note' => 'Teknisi diberangkatkan dari Posko Jakarta Barat via Jl. Daan Mogot, Jl. Lingkar Luar Barat (JORR W1), dan Jl. Peta Barat dengan estimasi tiba 25-45 menit.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Pusat',
                'city_slug' => 'jakarta-pusat',
                'district' => 'Gambir',
                'slug' => 'jakarta-pusat-gambir',
                'local_problem_profile' => 'Bangunan perkantoran lama, ruko niaga Petojo dan Cideng, serta hunian bertingkat sekitar Jl. KH Hasyim Ashari sering memiliki jalur pipa besi atau PVC tua dengan banyak belokan elbow sempit yang rentan mengikat kerak kapur, endapan minyak kantin, dan tisu di trap kloset.',
                'dispatch_route_note' => 'Teknisi meluncur dari Posko Jakarta Pusat via koridor Jl. Suryopranoto, Jl. Cideng Timur, dan Jl. Ir. H. Juanda dengan estimasi tiba 25-40 menit.',
            ],
            [
                'province_name' => 'DKI Jakarta',
                'city' => 'Jakarta Utara',
                'city_slug' => 'jakarta-utara',
                'district' => 'Pantai Indah Kapuk',
                'slug' => 'jakarta-utara-pantai-indah-kapuk',
                'local_problem_profile' => 'Deretan restoran tepi pantai, ruko kuliner Golf Island, dan hunian modern kawasan reklamasi PIK kerap mengalami penumpukan lemak masif di grease trap dapur, kemiringan pipa buangan halaman yang landai akibat penurunan tanah, serta sedimen pasir di saluran floor drain luar.',
                'dispatch_route_note' => 'Armada Posko Jakarta Utara menjangkau PIK 1 dan PIK 2 melalui akses Tol Prof. Dr. Sedyatmo dan Jl. Pantai Indah Kapuk Boulevard dengan estimasi tiba 30-45 menit.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Bekasi & Cikarang',
                'city_slug' => 'bekasi-cikarang',
                'district' => 'Cikarang Utara',
                'slug' => 'bekasi-cikarang-cikarang-utara',
                'local_problem_profile' => 'Kombinasi kawasan industri Jababeka, kantin karyawan, rumah kontrakan, dan perumahan klaster di Cikarang Utara sering menghadapi sumbatan lemak dapur skala tinggi, endapan mineral air tanah keras di pipa kamar mandi, serta luapan bak kontrol belakang saat curah hujan tinggi.',
                'dispatch_route_note' => 'Armada Posko Bekasi & Cikarang bergerak melalui Jl. Raya Industri Jababeka, Jl. RE Martadinata, dan akses Tol Cikarang Barat dengan estimasi tiba 30-45 menit.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Bekasi & Cikarang',
                'city_slug' => 'bekasi-cikarang',
                'district' => 'Cibitung',
                'slug' => 'bekasi-cikarang-cibitung',
                'local_problem_profile' => 'Perumahan pekerja padat di Wanajaya, Wanasari, dan koridor kawasan industri MM2100 sering mengalami sumbatan kerak mineral air tanah pada pipa floor drain, lemak masakan mengeras di saluran cuci piring PVC 2 inch, serta luapan bak kontrol kantin dan rumah kontrakan dengan elevasi got lingkungan rendah.',
                'dispatch_route_note' => 'Armada Posko Bekasi & Cikarang meluncur melalui Jl. Teuku Umar (Pantura), akses Tol Cibitung, dan koridor MM2100 dengan estimasi tiba 30-45 menit.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Bekasi & Cikarang',
                'city_slug' => 'bekasi-cikarang',
                'district' => 'Harapan Indah',
                'slug' => 'bekasi-cikarang-harapan-indah',
                'local_problem_profile' => 'Klaster residensial modern Kota Harapan Indah, sentra kuliner ruko Boulevard, dan hunian 2 lantai area Medan Satria sering menghadapi penyumbatan grease trap dapur kafe, akumulasi kerak lemak di pipa tanam bawah kitchen set, serta saluran talang balkon dan bak kontrol belakang yang tersumbat daun dan lumut.',
                'dispatch_route_note' => 'Teknisi dari Posko Bekasi & Cikarang menjangkau Harapan Indah via Jl. Sultan Agung, Jl. Harapan Indah Boulevard, dan koridor Cakung-Bekasi dengan estimasi tiba 25-40 menit.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Kota Bandung',
                'city_slug' => 'bandung',
                'district' => 'Babakan Ciparay',
                'slug' => 'kota-bandung-babakan-ciparay',
                'local_problem_profile' => 'Permukiman padat, rumah produksi konveksi, gudang, dan ruko sekitar Jl. Soekarno-Hatta, Caringin, dan Sumber Sari kerap menghadapi endapan serat kain, sedimen pasir halus di bak kontrol, serta lemak dapur membeku lebih cepat karena suhu air dingin pada jalur pipa PVC rumah tangga dan komersial.',
                'dispatch_route_note' => 'Armada Posko Bandung bergerak cepat via Jl. Soekarno-Hatta, Jl. Holis, dan koridor Jl. Jamika-Caringin dengan estimasi tiba 25-40 menit.',
            ],
            [
                'province_name' => 'Banten',
                'city' => 'Tangerang Kota',
                'city_slug' => 'tangerang-kota',
                'district' => 'Ciledug',
                'slug' => 'tangerang-kota-ciledug',
                'local_problem_profile' => 'Hunian padat, perumahan klaster Puri Beta dan Sudimara, serta deretan ruko kuliner sepanjang Jl. HOS Cokroaminoto dan Jl. Raden Saleh sering mengalami penyumbatan pipa wastafel akibat lemak beku, floor drain kamar mandi melambat karena rambut dan kerak sabun, serta bak kontrol rumah yang balik air saat hujan deras.',
                'dispatch_route_note' => 'Teknisi Posko Tangerang meluncur melalui koridor Jl. HOS Cokroaminoto, Jl. Raden Saleh, dan akses Tol Ciledug-Joglo (JORR W2) dengan estimasi tiba 25-40 menit.',
            ],
            [
                'province_name' => 'Lampung',
                'city' => 'Bandar Lampung',
                'city_slug' => 'bandar-lampung',
                'district' => 'Sukarame',
                'slug' => 'bandar-lampung-sukarame',
                'local_problem_profile' => 'Perumahan berkembang, rumah kos sekitar koridor kampus UIN, dan ruko sepanjang Jl. Pulau Sebesi hingga Jl. Endro Suratmin kerap terkendala sedimentasi tanah merah di bak kontrol halaman, penyempitan pipa wastafel dapur PVC 2 inch, dan luapan talang air saat hujan lebat.',
                'dispatch_route_note' => 'Teknisi berangkat dari Posko Bandar Lampung area Kedaton melalui Jl. Ryacudu, Jl. Pulau Sebesi, dan Jl. Soekarno-Hatta Bypass dengan estimasi tiba 20-35 menit.',
            ],
            [
                'province_name' => 'Lampung',
                'city' => 'Bandar Lampung',
                'city_slug' => 'bandar-lampung',
                'district' => 'Tanjung Karang Pusat',
                'slug' => 'bandar-lampung-tanjung-karang-pusat',
                'local_problem_profile' => 'Deretan ruko niaga, hotel, klinik, dan rumah makan sepanjang Jl. Raden Intan, Jl. Kartini, dan kawasan Pasar Bambu Kuning umumnya memiliki pipa pembuangan lama berdiameter 2-3 inch dengan banyak belokan elbow yang cepat tersumbat kerak lemak grease trap dapur, tisu kloset publik, dan endapan pasir di bak kontrol halaman.',
                'dispatch_route_note' => 'Armada siaga dari Posko Bandar Lampung meluncur langsung via Jl. Teuku Umar, Jl. Raden Intan, dan Jl. Kartini dengan estimasi tiba 15-30 menit.',
            ],
        ];

        foreach ($districts as $item) {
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
                if (blank($area->dispatch_route_note)) {
                    $area->dispatch_route_note = $item['dispatch_route_note'];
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
                'local_problem_profile' => $item['local_problem_profile'],
                'dispatch_route_note' => $item['dispatch_route_note'],
                'is_active' => true,
                'is_priority' => true,
            ]);
        }
    }

    private function decannibalizeSemarangArticle(): void
    {
        $article = Article::where('slug', self::SEMARANG_ARTICLE_SLUG)->first();
        if (! $article) {
            return;
        }

        // Only rewrite when the article still carries the transactional Semarang head-term
        // so manual CMS editorial rewrites are preserved on re-runs.
        if (str_starts_with(Str::lower(trim((string) $article->title)), 'jasa saluran pipa mampet semarang')) {
            $article->title = 'Panduan Mengatasi Pipa Mampet di Semarang Tanpa Bongkar Keramik';
            $article->meta_title = 'Panduan Pipa Mampet Semarang Tanpa Bongkar';
            $article->meta_description = 'Panduan teknis mengenali penyebab pipa wastafel, kloset, dan floor drain mampet di Semarang serta metode pelancaran spiral mekanis aman tanpa membobok lantai.';
            $article->save();
        }
    }
}
