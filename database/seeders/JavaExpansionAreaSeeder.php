<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CoverageArea;
use App\Services\CacheService;
use Illuminate\Database\Seeder;

class JavaExpansionAreaSeeder extends Seeder
{
    /**
     * Enrich the 2 new Java provinces (D.I. Yogyakarta, Jawa Timur) and 20 new Java
     * anchor cities with unique hyperlocal plumbing profiles & dispatch routes.
     * Strictly idempotent and non-destructive (preserves existing manual CMS edits).
     */
    public function run(): void
    {
        foreach (self::provinceDefinitions() as $item) {
            $area = CoverageArea::where('slug', $item['slug'])
                ->orWhere(function ($query) use ($item) {
                    $query->where('city', $item['province_name'])
                        ->where('district', '[PROVINSI]');
                })
                ->first();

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
                if ($dirty) {
                    $area->save();
                }

                continue;
            }

            CoverageArea::create([
                'type' => 'province',
                'province_name' => $item['province_name'],
                'city' => $item['province_name'],
                'district' => '[PROVINSI]',
                'slug' => $item['slug'],
                'local_problem_profile' => $item['local_problem_profile'],
                'dispatch_route_note' => $item['dispatch_route_note'],
                'is_active' => true,
                'is_priority' => true,
            ]);
        }

        foreach (self::anchorCityDefinitions() as $item) {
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
                'type' => 'city',
                'province_name' => $item['province_name'],
                'city' => $item['city'],
                'district' => '[KOTA]',
                'slug' => $item['slug'],
                'local_problem_profile' => $item['local_problem_profile'],
                'dispatch_route_note' => $item['dispatch_route_note'],
                'is_active' => true,
                'is_priority' => true,
            ]);
        }

        CacheService::clearPublicCache();
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function provinceDefinitions(): array
    {
        return [
            [
                'province_name' => 'D.I. Yogyakarta',
                'slug' => 'di-yogyakarta',
                'local_problem_profile' => 'Wilayah D.I. Yogyakarta memadukan hunian heritage bertegel antik di Kota Yogyakarta, ribuan rumah kos kampus dan kafe di Sleman-Bantul, serta kawasan kapur selatan di Gunungkidul dan Kulon Progo. Kendala dominan berupa kerak kapur air tanah, tumpukan lemak wastafel dapur, dan sumbatan floor drain rumah kos.',
                'dispatch_route_note' => 'Posko armada D.I. Yogyakarta beroperasi di koridor Ringroad Utara, Ringroad Selatan, dan pusat kota, siap meluncur secepatnya ke seluruh 5 kota dan kabupaten DIY.',
            ],
            [
                'province_name' => 'Jawa Timur',
                'slug' => 'jawa-timur',
                'local_problem_profile' => 'Cakupan Jawa Timur membentang dari koridor metropolitan dan industri Gerbangkertosusila (Surabaya, Sidoarjo, Gresik), dataran tinggi sejuk Malang-Batu, Mataraman, Tapal Kuda hingga Banyuwangi dan Madura. Sumbatan berkisar dari endapan lumpur elevasi landai pesisir, grease trap restoran komersial, hingga lemak membeku di dataran tinggi.',
                'dispatch_route_note' => 'Koordinasi armada Jawa Timur terhubung melalui koridor Tol Trans-Jawa, Tol Waru-Juanda, Tol Pandaan-Malang, dan jalur Pantura-Selatan, siap meluncur secepatnya.',
            ],
        ];
    }

    /**
     * 20 new Java anchor cities receiving immediate hyperlocal profile enrichment.
     *
     * @return array<int, array<string, string>>
     */
    public static function anchorCityDefinitions(): array
    {
        return [
            // Jawa Timur (5)
            [
                'province_name' => 'Jawa Timur',
                'city' => 'Kota Surabaya',
                'slug' => 'surabaya',
                'local_problem_profile' => 'Kota Surabaya didominasi perumahan klaster modern di Surabaya Barat dan Timur, ruko kuliner padat di Gubeng-Wonokromo, serta kawasan industri Rungkut SIER. Elevasi tanah pesisir yang landai membuat endapan lumpur bak kontrol dan lemak grease trap restoran cepat menyempitkan jalur pipa PVC.',
                'dispatch_route_note' => 'Armada Posko Surabaya siaga di koridor Jl. Ahmad Yani, Jl. Dharmawangsa, MERR Ir. Soekarno, dan Jl. HR Muhammad, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Timur',
                'city' => 'Kabupaten Sidoarjo',
                'slug' => 'kabupaten-sidoarjo',
                'local_problem_profile' => 'Kepadatan perumahan komuter di Waru, Taman, Buduran, Candi, hingga Krian serta sentra pabrik pergudangan memicu penumpukan kerak lemak wastafel dapur, sedimen pasir halus di bak kontrol halaman, dan luapan floor drain saat hujan deras.',
                'dispatch_route_note' => 'Teknisi Posko Sidoarjo bergerak via Jl. Raya Waru, Lingkar Timur Sidoarjo, Tol Surabaya-Gempol, dan koridor Krian, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Timur',
                'city' => 'Kabupaten Gresik',
                'slug' => 'kabupaten-gresik',
                'local_problem_profile' => 'Kombinasi kawasan industri besar Manyar-Kebomas dan perumahan berkembang Driyorejo-Menganti sering menghadapi endapan kapur air tanah yang mengeras di dinding pipa, kerak lemak dapur rumah tangga, serta sedimen debu industri di bak kontrol.',
                'dispatch_route_note' => 'Armada Posko Gresik meluncur melalui Tol Surabaya-Gresik, Jl. Dr. Wahidin Sudirohusodo, koridor Manyar, dan jalur Driyorejo-Menganti secepatnya.',
            ],
            [
                'province_name' => 'Jawa Timur',
                'city' => 'Kota Malang',
                'slug' => 'malang',
                'local_problem_profile' => 'Suhu udara sejuk Kota Malang di Lowokwaru, Klojen, Blimbing, Sukun, dan Kedungkandang mempercepat pembekuan minyak dapur di leher angsa wastafel kafe, restoran, dan ribuan rumah kos mahasiswa, ditambah sumbatan rambut di floor drain.',
                'dispatch_route_note' => 'Posko armada Malang Raya menjangkau Jl. Soekarno-Hatta, Jl. Ijen, Jl. Ahmad Yani, dan Exit Tol Singosari-Madyopuro, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Timur',
                'city' => 'Kota Batu',
                'slug' => 'batu',
                'local_problem_profile' => 'Kawasan wisata dataran tinggi di Bumiaji, Junrejo, dan Sisir memiliki banyak vila, hotel, dan restoran berhawa dingin yang sangat rentan terhadap lemak membeku seperti lilin di pipa dapur serta lumut pada pipa talang air hujan.',
                'dispatch_route_note' => 'Armada siaga melayani koridor Jl. Diponegoro, Jl. Panglima Sudirman, Jl. Ir. Soekarno Junrejo, dan arah Selecta Bumiaji secepatnya.',
            ],

            // D.I. Yogyakarta (3)
            [
                'province_name' => 'D.I. Yogyakarta',
                'city' => 'Kota Yogyakarta',
                'slug' => 'yogyakarta',
                'local_problem_profile' => 'Bangunan cagar budaya bertegel antik di Kotagede dan Kotabaru, deretan hotel dan kuliner koridor Malioboro-Gondokusuman, serta permukiman padat Umbulharjo dan Wirobrajan membutuhkan pelancaran mekanis tanpa bongkar lantai untuk mengatasi lemak dapur dan pipa tua.',
                'dispatch_route_note' => 'Armada Posko Kota Yogyakarta bergerak melalui koridor Jl. Sudirman, Jl. Kusumanegara, Jl. Gejayan, dan Jl. Wates, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'D.I. Yogyakarta',
                'city' => 'Kabupaten Sleman',
                'slug' => 'kabupaten-sleman',
                'local_problem_profile' => 'Kepadatan rumah kos mahasiswa, apartemen, dan kafe sepanjang koridor Depok (Seturan-Babarsari), Mlati, Ngaglik (Jl. Kaliurang), Kalasan, dan Gamping memicu sumbatan berulang pada grease trap dapur, kloset kamar kos, serta floor drain kamar mandi.',
                'dispatch_route_note' => 'Teknisi siaga meluncur cepat melalui Ringroad Utara, Jl. Kaliurang, Jl. Magelang, dan Jl. Solo menuju seluruh titik di Sleman secepatnya.',
            ],
            [
                'province_name' => 'D.I. Yogyakarta',
                'city' => 'Kabupaten Bantul',
                'slug' => 'kabupaten-bantul',
                'local_problem_profile' => 'Perumahan berkembang di Kasihan, Sewon, Banguntapan, Sedayu, dan Piyungan serta rumah kos sekitar kampus selatan sering mengalami endapan kerak kapur air sumur, lemak masakan pada pipa 2 inch, dan intrusi akar tanaman di bak kontrol halaman.',
                'dispatch_route_note' => 'Armada menjangkau Bantul via Ringroad Selatan, Jl. Parangtritis, Jl. Bantul, dan Jl. Wonosari, siap meluncur secepatnya.',
            ],

            // Jawa Tengah (6)
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kota Surakarta (Solo)',
                'slug' => 'surakarta',
                'local_problem_profile' => 'Sentra kuliner tradisional dan kafe di Laweyan, Banjarsari, Serengan, Pasar Kliwon, hingga koridor kampus UNS Jebres kerap mengalami kerak lemak bersantan tebal di leher angsa dapur, endapan bak kontrol ruko lama, dan sumbatan kloset.',
                'dispatch_route_note' => 'Armada Posko Solo siaga di koridor Jl. Slamet Riyadi, Jl. Adi Sucipto, Jl. Ir. Sutami, dan akses Tol Solo-Ngawi, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kota Magelang',
                'slug' => 'magelang',
                'local_problem_profile' => 'Kontur kota berkontur sejuk di Magelang Tengah, Utara, dan Selatan memicu pembekuan lemak minyak di pipa dapur rumah makan dan hotel, ditambah lumut talang air hujan dan endapan pasir vulkanik halus di bak kontrol halaman.',
                'dispatch_route_note' => 'Teknisi menjangkau seluruh area Kota Magelang via Jl. Jenderal Sudirman, Jl. Ahmad Yani, dan koridor Armada-Mertoyudan secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kabupaten Banyumas',
                'slug' => 'kabupaten-banyumas',
                'local_problem_profile' => 'Kawasan perkotaan Purwokerto (Timur, Barat, Selatan, Utara) dan Sokaraja memadukan rumah kos kampus Unsoed, restoran kuliner, dan perumahan padat yang rentan sumbatan lemak wastafel, floor drain kamar mandi, dan talang air saat hujan lebat.',
                'dispatch_route_note' => 'Armada Posko Purwokerto-Banyumas meluncur via Jl. Jenderal Soedirman, Jl. HR Bunyamin, Jl. Gerilya, dan koridor Sokaraja secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kabupaten Kudus',
                'slug' => 'kabupaten-kudus',
                'local_problem_profile' => 'Aktivitas industri, ruko niaga, dan permukiman padat di Jati, Bae, Mejobo, dan Jekulo sering menghadapi endapan kerak kapur air tanah pada pipa PVC, lemak dapur rumah makan, serta sedimen lumpur di bak kontrol saat musim hujan.',
                'dispatch_route_note' => 'Teknisi bergerak melalui Jalur Pantura Lingkar Kudus, Jl. Jenderal Sudirman, dan koridor Bae-Jati, siap meluncur secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kota Tegal',
                'slug' => 'tegal',
                'local_problem_profile' => 'Kawasan pesisir Pantura di Tegal Barat, Tegal Timur, Tegal Selatan, dan Margadana memiliki kemiringan saluran landai yang memudahkan endapan lumpur pasang, pasir halus, dan lemak dapur ruko menumpuk di pipa utama dan bak kontrol.',
                'dispatch_route_note' => 'Armada Posko Pantura Barat menjangkau Tegal via Jalur Pantura, Jl. Gajah Mada, Jl. Kapten Sudibyo, dan Exit Tol Tegal secepatnya.',
            ],
            [
                'province_name' => 'Jawa Tengah',
                'city' => 'Kota Pekalongan',
                'slug' => 'pekalongan',
                'local_problem_profile' => 'Karakter pesisir Pekalongan Utara, Barat, Timur, dan Selatan serta sentra usaha batik dan kuliner sering memicu sumbatan endapan lumpur rob, sisa serat halus di floor drain, dan kerak minyak pada saluran dapur rumah maupun ruko.',
                'dispatch_route_note' => 'Teknisi meluncur melalui Jalur Pantura Jl. Jenderal Sudirman, Jl. Hayam Wuruk, dan akses Tol Pemalang-Batang secepatnya.',
            ],

            // Jawa Barat (3)
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Kabupaten Karawang',
                'slug' => 'kabupaten-karawang',
                'local_problem_profile' => 'Perumahan klaster modern Galuh Mas, kawasan industri KIIC-Suryacipta di Telukjambe Timur dan Klari, hingga koridor Cikampek menghadapi beban tinggi grease trap kantin dan restoran, lemak dapur rumah tangga, serta endapan lumpur bak kontrol.',
                'dispatch_route_note' => 'Armada Posko Karawang bergerak via Tol Jakarta-Cikampek (Exit Karawang Barat, Karawang Timur, Dawuan) dan Jl. Ahmad Yani secepatnya.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Kota Cirebon',
                'slug' => 'cirebon',
                'local_problem_profile' => 'Sentra kuliner khas pesisir, hotel bisnis, dan perumahan di Kejaksan, Kesambi, Harjamukti, dan Lemahwungkuk kerap mengalami penumpukan lemak jenuh di pipa dapur dan grease trap, serta sedimen pasir di bak kontrol berelevasi landai.',
                'dispatch_route_note' => 'Armada Posko Cirebon menjangkau Jl. Dr. Cipto Mangunkusumo, Jl. Siliwangi, Jl. Brigjen Dharsono Bypass, dan Exit Tol Ciperna secepatnya.',
            ],
            [
                'province_name' => 'Jawa Barat',
                'city' => 'Kabupaten Bandung Barat',
                'slug' => 'kabupaten-bandung-barat',
                'local_problem_profile' => 'Kontur berbukit dan suhu dingin di Lembang, Parongpong, Ngamprah, Padalarang, dan Batujajar membuat lemak dapur vila, kafe wisata, dan hunian Kota Baru Parahyangan sangat cepat membeku di pipa leher angsa serta talang hujan berlumut.',
                'dispatch_route_note' => 'Teknisi Posko Bandung Barat meluncur lewat Exit Tol Padalarang, Jl. Raya Lembang, dan koridor Cimareme-Ngamprah secepatnya.',
            ],

            // Banten (3)
            [
                'province_name' => 'Banten',
                'city' => 'Kabupaten Tangerang',
                'slug' => 'kabupaten-tangerang',
                'local_problem_profile' => 'Kawasan hunian skala kota di Kelapa Dua (Gading Serpong), Citra Raya Cikupa, Curug, Pasar Kemis, dan Balaraja sering terkendala lemak dapur di pipa tanam bawah carport, grease trap ruko kuliner, serta endapan bak kontrol industri.',
                'dispatch_route_note' => 'Armada Posko Tangerang Raya bergerak melalui Tol Jakarta-Merak (Exit Bitung, Cikupa, Balaraja) dan Jl. Raya Serang secepatnya.',
            ],
            [
                'province_name' => 'Banten',
                'city' => 'Kota Serang',
                'slug' => 'serang',
                'local_problem_profile' => 'Perumahan klaster berkembang, ruko niaga, dan kawasan perkantoran di Cipocok Jaya, Taktakan, Kasemen, dan Walantaka sering mengalami penyempitan pipa wastafel oleh lemak masakan, kerak sabun di floor drain, dan bak kontrol meluap saat hujan.',
                'dispatch_route_note' => 'Armada Posko Serang menjangkau seluruh kecamatan melalui Exit Tol Serang Timur, Serang Barat, dan Jl. Jenderal Sudirman secepatnya.',
            ],
            [
                'province_name' => 'Banten',
                'city' => 'Kota Cilegon',
                'slug' => 'cilegon',
                'local_problem_profile' => 'Kota industri baja dan pelabuhan di Cibeber (PCI), Citangkil, Jombang, dan Purwakarta membutuhkan penanganan cepat bebas bongkar untuk saluran rumah tinggal, mess karyawan, ruko kuliner, hingga bak kontrol kawasan industri.',
                'dispatch_route_note' => 'Teknisi Posko Cilegon meluncur via Exit Tol Cilegon Timur, Cilegon Barat, Jl. Raya Cilegon-Merak, dan Jl. Lingkar Selatan secepatnya.',
            ],
        ];
    }
}
