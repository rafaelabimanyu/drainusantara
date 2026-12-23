<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Str;

class RegionalTaxonomy
{
    /**
     * Get comprehensive local characteristics, pipe challenges, and prominent landmarks for a city/district.
     *
     * @return array{
     *     zone: string,
     *     zone_name: string,
     *     characteristics: string,
     *     challenges: string,
     *     building_focus: string,
     *     technical_solution: string,
     *     prominent_areas: array<int, string>,
     *     presence_prose: string,
     *     advantages_focus: string,
     *     local_faqs: array<int, array{question: string, answer: string}>
     * }
     */
    public static function getProfile(string $citySlug, ?string $district = null, ?string $cityName = null): array
    {
        $cleanDistrict = self::normalizeDistrict($district);
        $cleanCity = self::normalizeCity($citySlug, $cityName);
        $zone = self::resolveZone($citySlug);

        $profile = match ($zone) {
            'semarang_pantura' => self::semarangPanturaProfile($citySlug, $cleanDistrict, $cleanCity),
            'bandung_highland' => self::bandungHighlandProfile($citySlug, $cleanDistrict, $cleanCity),
            'bali_hospitality' => self::baliHospitalityProfile($citySlug, $cleanDistrict, $cleanCity),
            'lampung_commercial' => self::lampungCommercialProfile($citySlug, $cleanDistrict, $cleanCity),
            'bodetabek_cluster' => self::bodetabekClusterProfile($citySlug, $cleanDistrict, $cleanCity),
            'yogyakarta_heritage' => self::yogyakartaHeritageProfile($citySlug, $cleanDistrict, $cleanCity),
            'jatim_metropolitan' => self::jatimMetropolitanProfile($citySlug, $cleanDistrict, $cleanCity),
            'solo_mataraman' => self::soloMataramanProfile($citySlug, $cleanDistrict, $cleanCity),
            'banten_industri' => self::bantenIndustriProfile($citySlug, $cleanDistrict, $cleanCity),
            'jabar_pantura_priangan' => self::jabarPanturaPrianganProfile($citySlug, $cleanDistrict, $cleanCity),
            'medan_mebidangro' => self::medanMebidangroProfile($citySlug, $cleanDistrict, $cleanCity),
            'sumut_regional' => self::sumutRegionalProfile($citySlug, $cleanDistrict, $cleanCity),
            default => self::jakartaMetropolitanProfile($citySlug, $cleanDistrict, $cleanCity),
        };

        if ($cleanDistrict) {
            $hyper = HyperLocalTaxonomy::getDistrictProfile($citySlug, $cleanDistrict, $cleanCity);
            $profile['presence_prose'] = "Drainusantara hadir secara resmi di {$cleanDistrict}, {$cleanCity} dengan posko armada respons cepat. {$hyper['problem_desc']}";
            $profile['prominent_areas'] = $hyper['landmarks'];
            $profile['challenges'] = $hyper['problem_desc'];
            $profile['technical_solution'] = $hyper['solution_desc'];
            $profile['local_faqs'] = $hyper['faqs'];
        }

        return self::sanitizeRecursive($profile, $cleanCity, $cleanDistrict);
    }

    /**
     * Get deep localized analysis cards and service standards for a city or district.
     *
     * @return array{
     *     sub_zone: string,
     *     landmarks: array<int, string>,
     *     analysis_cards: array<int, array{title: string, badge: string, icon: string, description: string, detail: string}>,
     *     service_specs: array<int, array{label: string, value: string, badge?: string}>
     * }
     */
    public static function getDistrictAnalysis(string $citySlug, ?string $district = null, ?string $cityName = null): array
    {
        $cleanDistrict = self::normalizeDistrict($district);
        $cleanCity = self::normalizeCity($citySlug, $cityName);
        $loc = $cleanDistrict ? "{$cleanDistrict}, {$cleanCity}" : $cleanCity;
        $zone = self::resolveZone($citySlug);

        $districtSlug = $cleanDistrict ? Str::slug($cleanDistrict) : '';

        // Deteksi sub-zona spesifik
        $subZoneData = self::resolveSubZone($citySlug, $districtSlug, $cleanCity, $cleanDistrict);

        $cards = [
            [
                'title' => "Karakter Saluran & Pemicu Mampet di {$loc}",
                'badge' => 'ANALISIS JALUR PIPA',
                'icon' => 'warning',
                'description' => $subZoneData['problem_desc'],
                'detail' => $subZoneData['problem_detail'],
            ],
            [
                'title' => "Rute Siaga & Respon Armada ke {$loc}",
                'badge' => 'RESPON CEPAT ARMADA',
                'icon' => 'truck',
                'description' => $subZoneData['dispatch_desc'],
                'detail' => $subZoneData['dispatch_detail'],
            ],
            [
                'title' => "Metode Spiral Baja Non-Destruktif & CCTV IP68",
                'badge' => 'SOLUSI 100% BEBAS BONGKAR',
                'icon' => 'tool',
                'description' => $subZoneData['solution_desc'],
                'detail' => $subZoneData['solution_detail'],
            ],
        ];

        $specs = [
            [
                'label' => "Estimasi Waktu Tiba di {$loc}",
                'value' => 'Secepatnya (Langsung Meluncur Pasca Konfirmasi WA)',
                'badge' => 'Siaga 24 Jam Nonstop',
            ],
            [
                'label' => "Unit Mesin Siaga di Armada",
                'value' => 'Mesin Spiral Rotary Ridgid 400 RPM & Kamera CCTV IP68 30M',
                'badge' => 'Tanpa Bongkar Keramik',
            ],
            [
                'label' => "Kategori Bangunan Dominan",
                'value' => $subZoneData['dominant_buildings'],
                'badge' => 'Rumah • Ruko • Resto',
            ],
            [
                'label' => "Ketentuan Biaya & Garansi Resmi",
                'value' => \App\Models\SiteSetting::showPublicPricing()
                    ? 'Tarif Transparan Mulai Rp 400rb • Jaminan No Cure No Pay & Garansi 30 Hari'
                    : 'Estimasi Transparan via WA • Jaminan No Cure No Pay & Garansi 30 Hari',
                'badge' => 'Nota Tertulis Resmi',
            ],
        ];

        $result = [
            'sub_zone' => $subZoneData['zone_title'],
            'landmarks' => $subZoneData['landmarks'],
            'analysis_cards' => $cards,
            'service_specs' => $specs,
        ];

        return self::sanitizeRecursive($result, $cleanCity, $cleanDistrict);
    }

    /**
     * Categorize city slug into regional zone.
     */
    public static function resolveZone(string $citySlug): string
    {
        return match ($citySlug) {
            'semarang',
            'kabupaten-semarang',
            'demak',
            'kabupaten-kudus',
            'kudus',
            'tegal',
            'kota-tegal',
            'pekalongan',
            'kota-pekalongan',
            'kabupaten-kendal',
            'kabupaten-batang',
            'kabupaten-pekalongan',
            'kabupaten-pemalang',
            'kabupaten-tegal',
            'kabupaten-brebes',
            'kabupaten-pati',
            'kabupaten-jepara',
            'kabupaten-rembang',
            'kabupaten-grobogan',
            'kabupaten-blora' => 'semarang_pantura',
            'bandung',
            'kabupaten-bandung',
            'kota-cimahi',
            'kabupaten-bandung-barat',
            'kabupaten-sumedang' => 'bandung_highland',
            'kota-denpasar',
            'denpasar',
            'kabupaten-badung',
            'badung',
            'kabupaten-gianyar',
            'gianyar',
            'kabupaten-tabanan',
            'tabanan',
            'kabupaten-buleleng',
            'buleleng',
            'kabupaten-bangli',
            'bangli',
            'kabupaten-klungkung',
            'klungkung',
            'kabupaten-karangasem',
            'karangasem',
            'kabupaten-jembrana',
            'jembrana' => 'bali_hospitality',
            'bandar-lampung' => 'lampung_commercial',
            'depok-cinere',
            'bogor',
            'kabupaten-bogor',
            'tangerang-kota',
            'tangerang-selatan',
            'bekasi-cikarang',
            'kabupaten-bekasi' => 'bodetabek_cluster',
            'yogyakarta',
            'kota-yogyakarta',
            'jogja',
            'kabupaten-sleman',
            'sleman',
            'kabupaten-bantul',
            'bantul',
            'kabupaten-kulon-progo',
            'kabupaten-gunungkidul' => 'yogyakarta_heritage',
            'surabaya',
            'kota-surabaya',
            'kabupaten-sidoarjo',
            'sidoarjo',
            'kabupaten-gresik',
            'gresik',
            'malang',
            'kota-malang',
            'batu',
            'kota-batu',
            'kabupaten-malang',
            'mojokerto',
            'kabupaten-mojokerto',
            'pasuruan',
            'kabupaten-pasuruan',
            'probolinggo',
            'kabupaten-probolinggo',
            'kabupaten-jombang',
            'kabupaten-lumajang',
            'kabupaten-jember',
            'kabupaten-banyuwangi',
            'kabupaten-bondowoso',
            'kabupaten-situbondo',
            'kabupaten-bojonegoro',
            'kabupaten-tuban',
            'kabupaten-lamongan',
            'kabupaten-bangkalan',
            'kabupaten-sampang',
            'kabupaten-pamekasan',
            'kabupaten-sumenep' => 'jatim_metropolitan',
            'surakarta',
            'kota-surakarta',
            'kota-surakarta-solo',
            'solo',
            'magelang',
            'kota-magelang',
            'kabupaten-magelang',
            'salatiga',
            'kabupaten-banyumas',
            'purwokerto',
            'kabupaten-cilacap',
            'kabupaten-purbalingga',
            'kabupaten-banjarnegara',
            'kabupaten-kebumen',
            'kabupaten-purworejo',
            'kabupaten-wonosobo',
            'kabupaten-temanggung',
            'kabupaten-boyolali',
            'kabupaten-klaten',
            'kabupaten-sukoharjo',
            'kabupaten-wonogiri',
            'kabupaten-karanganyar',
            'kabupaten-sragen',
            'madiun',
            'kabupaten-madiun',
            'kediri',
            'kabupaten-kediri',
            'blitar',
            'kabupaten-blitar',
            'kabupaten-pacitan',
            'kabupaten-ponorogo',
            'kabupaten-trenggalek',
            'kabupaten-tulungagung',
            'kabupaten-nganjuk',
            'kabupaten-magetan',
            'kabupaten-ngawi' => 'solo_mataraman',
            'kabupaten-tangerang',
            'serang',
            'kota-serang',
            'kabupaten-serang',
            'cilegon',
            'kota-cilegon',
            'kabupaten-lebak',
            'kabupaten-pandeglang' => 'banten_industri',
            'kabupaten-karawang',
            'karawang',
            'cirebon',
            'kota-cirebon',
            'kabupaten-cirebon',
            'sukabumi',
            'kabupaten-sukabumi',
            'kabupaten-cianjur',
            'kabupaten-garut',
            'tasikmalaya',
            'kabupaten-tasikmalaya',
            'kabupaten-ciamis',
            'kabupaten-pangandaran',
            'banjar',
            'kabupaten-kuningan',
            'kabupaten-majalengka',
            'kabupaten-indramayu',
            'kabupaten-subang',
            'kabupaten-purwakarta' => 'jabar_pantura_priangan',
            'medan',
            'kota-medan',
            'kabupaten-deli-serdang',
            'deli-serdang',
            'binjai',
            'kota-binjai',
            'kabupaten-karo',
            'karo',
            'kabupaten-serdang-bedagai',
            'serdang-bedagai',
            'kabupaten-langkat',
            'langkat' => 'medan_mebidangro',
            'pematangsiantar',
            'kota-pematangsiantar',
            'siantar',
            'tebing-tinggi',
            'kota-tebing-tinggi',
            'tanjungbalai',
            'kota-tanjungbalai',
            'sibolga',
            'kota-sibolga',
            'padangsidimpuan',
            'kota-padangsidimpuan',
            'gunungsitoli',
            'kota-gunungsitoli',
            'kabupaten-simalungun',
            'simalungun',
            'kabupaten-asahan',
            'asahan',
            'kabupaten-batu-bara',
            'kabupaten-labuhanbatu',
            'kabupaten-labuhanbatu-utara',
            'kabupaten-labuhanbatu-selatan',
            'kabupaten-dairi',
            'kabupaten-pakpak-bharat',
            'kabupaten-toba',
            'toba',
            'kabupaten-samosir',
            'samosir',
            'kabupaten-tapanuli-utara',
            'kabupaten-humbang-hasundutan',
            'kabupaten-tapanuli-tengah',
            'kabupaten-tapanuli-selatan',
            'kabupaten-padang-lawas',
            'kabupaten-padang-lawas-utara',
            'kabupaten-mandailing-natal',
            'kabupaten-nias',
            'kabupaten-nias-selatan',
            'kabupaten-nias-utara',
            'kabupaten-nias-barat' => 'sumut_regional',
            default => 'jakarta_metropolitan',
        };
    }

    /**
     * Normalize district string removing internal placeholders.
     */
    public static function normalizeDistrict(?string $district): ?string
    {
        if (empty($district)) {
            return null;
        }

        $trimmed = trim($district);
        if (in_array(strtoupper($trimmed), ['[KOTA]', '[PROVINSI]', '[KECAMATAN]', 'KOTA', 'PROVINSI'], true)) {
            return null;
        }

        return $trimmed;
    }

    /**
     * Normalize city name removing internal placeholders.
     */
    public static function normalizeCity(string $citySlug, ?string $cityName = null): string
    {
        if (! empty($cityName)) {
            $cleaned = trim(str_ireplace(['[KOTA]', '[PROVINSI]', '[KECAMATAN]'], '', $cityName));
            if (! empty($cleaned)) {
                return $cleaned;
            }
        }

        return match ($citySlug) {
            'semarang' => 'Kota Semarang',
            'kabupaten-semarang' => 'Kabupaten Semarang',
            'demak' => 'Kabupaten Demak',
            'bandung' => 'Kota Bandung',
            'kabupaten-bandung' => 'Kabupaten Bandung',
            'kota-cimahi' => 'Kota Cimahi',
            'depok-cinere' => 'Depok & Cinere',
            'bekasi-cikarang' => 'Bekasi & Cikarang',
            'tangerang-kota' => 'Tangerang Kota',
            'tangerang-selatan' => 'Tangerang Selatan',
            'bogor' => 'Bogor',
            'bandar-lampung' => 'Bandar Lampung',
            'kota-denpasar' => 'Denpasar Bali',
            'badung' => 'Badung Bali',
            'gianyar' => 'Gianyar Bali',
            'tabanan' => 'Tabanan Bali',
            'surakarta' => 'Kota Surakarta (Solo)',
            'yogyakarta' => 'Kota Yogyakarta',
            'surabaya' => 'Kota Surabaya',
            'malang' => 'Kota Malang',
            'batu' => 'Kota Batu',
            'cirebon' => 'Kota Cirebon',
            'serang' => 'Kota Serang',
            'cilegon' => 'Kota Cilegon',
            'tegal' => 'Kota Tegal',
            'pekalongan' => 'Kota Pekalongan',
            'magelang' => 'Kota Magelang',
            default => ucwords(str_replace('-', ' ', $citySlug)),
        };
    }

    /**
     * Recursively sanitize strings from any leftover placeholder artifacts.
     */
    public static function sanitizeRecursive(mixed $data, string $cityName, ?string $districtName = null): mixed
    {
        if (is_string($data)) {
            $dist = $districtName ?: $cityName;
            $search = [
                '[KOTA]', '[kota]', '{kota}',
                '[KECAMATAN]', '[kecamatan]', '{kecamatan}',
                '[PROVINSI]', '[provinsi]', '{provinsi}',
                'Pelancaran Pelancaran', 'pelancaran pelancaran',
                'Studi Kasus: Pelancaran Pelancaran',
            ];
            $replace = [
                $cityName, $cityName, $cityName,
                $dist, $dist, $dist,
                $cityName, $cityName, $cityName,
                'Pelancaran', 'pelancaran',
                'Studi Kasus: Pelancaran',
            ];

            return str_replace($search, $replace, $data);
        }

        if (is_array($data)) {
            foreach ($data as $k => $v) {
                $data[$k] = self::sanitizeRecursive($v, $cityName, $districtName);
            }
        }

        return $data;
    }

    /**
     * Profile for Semarang & Demak (Pantura, coastal rob/sediment, lime & industrial).
     */
    private static function semarangPanturaProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;
        $isDemak = str_contains($citySlug, 'demak');
        $isKab = str_contains($citySlug, 'kabupaten-semarang');

        $prominent = $isDemak
            ? ['Sayung', 'Mranggen', 'Karangawen', 'Demak Kota', 'Jalur Pantura Semarang-Demak', 'Kawasan Industri Sayung']
            : ($isKab
                ? ['Ungaran Barat', 'Ungaran Timur', 'Ambarawa', 'Bawen', 'Kawasan Industri Bergas', 'Jalan Raya Solo-Semarang']
                : ['Simpang Lima', 'Kawasan Industri Genuk', 'Tugu Wijayakusuma', 'Gombel & Candisari', 'Banyumanik', 'Tembalang Undip', 'Krapyak & Siliwangi']);

        return [
            'zone' => 'semarang_pantura',
            'zone_name' => "Kawasan Pesisir Pantura, Perbukitan & Industri {$cityName}",
            'characteristics' => "Kawasan strategis jalur Pantura Jawa Tengah dengan topografi pesisir berair rob di sisi utara serta perbukitan terjal di sisi selatan {$cityName}.",
            'challenges' => "Saluran pipa di kawasan {$loc} kerap menghadapi endapan lumpur intrusi rob pesisir, residu pasir dak beton, dan kerak kapur air tanah yang mengeras di dinding pipa PVC.",
            'building_focus' => "Perumahan tapak, ruko arteri Pantura, pabrik manufaktur kawasan industri, dan hunian klaster perbukitan di {$cityName}.",
            'technical_solution' => "Unit mesin spiral rotary Ridgid heavy-duty dilengkapi mata pengeruk cakar baja fleksibel yang melumat tumpukan lumpur, kerak kapur, dan lemak beku tanpa membongkar keramik lantai hunian.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Drainusantara hadir secara resmi melayani kawasan {$loc} dengan posko armada respons cepat. Menjawab tantangan sanitasi pipa khas Pantura seperti sedimentasi lumpur rob, kerak kapur air tanah, dan tumpahan lemak dapur ruko F&B secara non-destruktif dan higienis.",
            'advantages_focus' => "Penetrasi spiral baja torsi tinggi melancarkan endapan lumpur rob dan sedimen kapur hingga jarak 30 meter tanpa risiko pipa PVC retak.",
            'local_faqs' => [
                [
                    'question' => "Apakah Drainusantara dapat menangani pipa mampet akibat endapan pasir lumpur atau air rob di {$loc}?",
                    'answer' => "Bisa dan sangat sering kami tangani. Mesin spiral rotary kami menggunakan mata pembersih bulb auger khusus yang mampu memecah sedimentasi pasir, endapan lumpur banjir/rob, serta kerak kapur air tanah tanpa perlu membongkar cor lantai.",
                ],
                [
                    'question' => "Berapa lama estimasi teknisi tiba di kawasan {$loc}?",
                    'answer' => "Teknisi armada posko {$cityName} bergerak cepat dari titik siaga terdekat dan meluncur secepatnya tergantung kondisi lalu lintas jalur utama.",
                ],
                [
                    'question' => "Apakah melayani panggilan darurat untuk pabrik kawasan industri dan ruko di {$loc}?",
                    'answer' => "Ya, kami melayani hunian pribadi maupun properti komersial, pabrik, gudang, dan ruko F&B dengan invoice resmi dan dukungan dokumen administrasi lengkap.",
                ],
            ],
        ];
    }

    /**
     * Profile for Bandung Raya & Cimahi (Highland, cool climate grease freeze, contoured terrain).
     */
    private static function bandungHighlandProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;
        $prominent = ['Dago & Setiabudi', 'Riau & Trunojoyo', 'Buahbatu & Batununggal', 'Sukajadi & PVJ', 'Cimahi Tengah', 'Antapani & Arcamanik', 'Kopo & Bojongsoang'];

        return [
            'zone' => 'bandung_highland',
            'zone_name' => "Kawasan Dataran Tinggi, Kafe Wisata & Kontur Berbukit {$cityName}",
            'characteristics' => "Topografi cekungan dataran tinggi berhawa sejuk dengan sentra kuliner kafe/resto modern dan hunian berkontur tanah miring di {$cityName}.",
            'challenges' => "Suhu udara dingin di {$cityName} mempercepat proses pembekuan minyak nabati dan lemak hewani di dalam saluran wastafel dapur, membentuk kerak padat menyerupai lilin di sambungan pipa berbelok.",
            'building_focus' => "Kafe & restoran kuliner, ruko factory outlet, townhouse residensial lereng bukit, dan perumahan heritage di {$cityName}.",
            'technical_solution' => "Mata spiral rotary penembus lemak berputar 400 RPM meliuk melewati sambungan siku (elbow) pipa tanpa tekanan kimia berbahaya yang dapat memecahkan pipa di cuaca dingin.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Armada resmi Drainusantara siaga melayani area {$loc}. Mengatasi problem khas perpipaan {$cityName} seperti pembekuan minyak dapur akibat suhu dingin, sumbatan talang air hujan berlumut, dan pipa mampet di kontur tanah berundak tanpa merusak keramik.",
            'advantages_focus' => "Kabel spiral baja fleksibel menembus leher angsa dan belokan elbow tajam pada instalasi pipa bangunan berundak khas {$cityName}.",
            'local_faqs' => [
                [
                    'question' => "Mengapa pipa wastafel dapur di area {$loc} lebih sering mampet membeku?",
                    'answer' => "Suhu udara dingin khas Bandung mempercepat koagulasi (pembekuan) lemak masakan dan sisa minyak menjadi gumpalan lilin padat di leher angsa sifon. Mesin spiral rotary kami melumat kerak lilin tersebut hingga bersih tuntas tanpa zat kimia.",
                ],
                [
                    'question' => "Apakah pengerjaan di {$loc} aman untuk pipa rumah berbukit atau ruko heritage?",
                    'answer' => "Sangat aman. Metode mekanis non-destruktif kami beroperasi dari lubang pipa eksisting tanpa palu, pahat, atau pembongkaran tegel/keramik heritage.",
                ],
                [
                    'question' => "Apakah melayani grease trap kafe dan restoran di kawasan kuliner {$loc}?",
                    'answer' => "Ya, kami berpengalaman melayani puluhan kafe, kedai kopi, dan restoran di {$cityName} dengan penanganan cepat sebelum jam operasional dimulai.",
                ],
            ],
        ];
    }

    /**
     * Profile for Bali (Denpasar, Badung, Gianyar: Hospitality, villas, beach sand & resort standards).
     */
    private static function baliHospitalityProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;
        $prominent = ['Kuta & Seminyak', 'Canggu & Berawa', 'Sanur & Denpasar Selatan', 'Ubud & Tegallalang', 'Jimbaran & Nusa Dua', 'Uluwatu & Bukit'];

        return [
            'zone' => 'bali_hospitality',
            'zone_name' => "Kawasan Pariwisata, Villa & Residensial Pulau Dewata {$cityName}",
            'characteristics' => "Kawasan properti pariwisata bertaraf internasional dengan villa privat, resort tepi pantai, kafe, beach club, serta pemukiman warga di {$cityName}.",
            'challenges' => "Tingginya volume pembuangan air di villa/resort, sumbatan pasir pantai pada floor drain kamar bilas outdoor, akar tanaman tropis yang merambat ke sambungan pipa taman, dan residu lemak dapur komersial.",
            'building_focus' => "Villa privat, butik hotel, restoran & kafe internasional, resort pantai, serta hunian residensial di {$cityName}.",
            'technical_solution' => "Teknologi spiral baja low-noise dengan protokol sanitasi higienis tinggi, tanpa bau menyengat, serta inspeksi kamera CCTV pipa IP68 untuk memetakan jalur tanpa merusak lantai batu alam/teraso.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Drainusantara hadir di area {$loc} dengan standar pelayanan premium ramah industri pariwisata. Mengutamakan ketepatan respon darurat 24 jam, pengerjaan senyap dan bersih tanpa membongkar marmer atau lantai batu alam villa Anda.",
            'advantages_focus' => "Protokol pengerjaan higienis, senyap, bebas bahan kimia bau, dan aman untuk material lantai premium villa/resort di Bali.",
            'local_faqs' => [
                [
                    'question' => "Apakah pengerjaan pipa mampet di {$loc} aman dan tidak mengganggu tamu villa/resort?",
                    'answer' => "Pengerjaan kami menggunakan unit mesin listrik modern yang relatif senyap, higienis, dan tanpa bahan kimia berbau menyengat. Teknisi wajib mengenakan cover shoes dan menjaga ketenangan privasi tamu villa.",
                ],
                [
                    'question' => "Apakah bisa menangani floor drain kamar bilas outdoor yang tersumbat pasir pantai di {$loc}?",
                    'answer' => "Bisa. Pasir pantai yang mengendap di pipa pembuangan ditarik dan didorong keluar menggunakan kepala spiral baja khusus hingga aliran air kembali lancar plong.",
                ],
                [
                    'question' => "Apakah tersedia invoice resmi untuk pengelola villa, hotel, dan restoran di {$loc}?",
                    'answer' => "Ya, kami menyediakan nota digital resmi bergaransi 30 hari serta invoice korporat di bawah PT Jawa Jaya Rooter untuk keperluan pembukuan manajemen properti.",
                ],
            ],
        ];
    }

    /**
     * Profile for Bandar Lampung (Gateway to Sumatra, commercial trade & hilly/coastal corridors).
     */
    private static function lampungCommercialProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;
        $prominent = ['Tanjung Karang Pusat', 'Kedaton & Labuhan Ratu', 'Way Halim & Sukarame', 'Teluk Betung', 'Kemiling', 'Rajabasa & Arteri Soekarno Hatta'];

        return [
            'zone' => 'lampung_commercial',
            'zone_name' => "Gerbang Niaga Sumatera, Koridor Arteri & Pemukiman {$cityName}",
            'characteristics' => "Pusat aktivitas perdagangan dan gerbang logistik Sumatera dengan kontur perbukitan dan kawasan pemukiman pesisir teluk {$cityName}.",
            'challenges' => "Akumulasi kerak kapur dari air tanah, endapan lemak makanan bersantan pada pipa dapur, serta sumbatan bak kontrol utama rumah dan ruko di jalur utama {$cityName}.",
            'building_focus' => "Ruko pertokoan jalan protokol, perumahan tapak, restoran F&B, dan fasilitas umum di {$cityName}.",
            'technical_solution' => "Mesin spiral rotary daya puntir tinggi membersihkan sumbatan lemak padat dan kerak pipa PVC secara menyeluruh tanpa membongkar lantai keramik.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Armada siaga Drainusantara siap melayani kawasan {$loc} dengan posko reaksi cepat 24 jam. Mengatasi keluhan pipa mampet wastafel, WC, dan got komersial secara profesional, higienis, dan bergaransi resmi 30 hari.",
            'advantages_focus' => "Mobilisasi cepat armada posko di arteri {$cityName} dengan kesiapan mesin spiral baja untuk semua diameter pipa.",
            'local_faqs' => [
                [
                    'question' => "Berapa lama teknisi Drainusantara bisa sampai ke lokasi saya di {$loc}?",
                    'answer' => "Posko armada kami di {$cityName} siap meluncur secepatnya melalui akses jalan arteri utama setelah konfirmasi pesanan.",
                ],
                [
                    'question' => "Apakah melayani pengerjaan ruko pertokoan dan restoran di {$loc}?",
                    'answer' => "Ya, kami menangani saluran komersial ruko, rumah makan bersantan, hingga bak kontrol saluran pembuangan kantor dengan jaminan tuntas No Cure No Pay.",
                ],
                [
                    'question' => "Apakah pengerjaan pipa mampet di {$loc} dijamin tidak merusak keramik?",
                    'answer' => "100% aman tanpa bongkar keramik. Spiral baja lentur kami bekerja dari lubang saluran eksisting tanpa palu atau getaran perusak lantai.",
                ],
            ],
        ];
    }

    /**
     * Profile for Bodetabek (Sub-urban clusters, townhouse, industrial & modern commercial hubs).
     */
    private static function bodetabekClusterProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;

        $prominent = match ($citySlug) {
            'depok-cinere' => ['Cinere & Gandul', 'Margonda Raya', 'Sukmajaya & Cilodong', 'Sawangan & Bojongsari', 'Pancoran Mas', 'Beji & UI'],
            'bekasi-cikarang' => ['Summarecon Bekasi', 'Cikarang Barat & MM2100', 'Grand Galaxy City', 'Jababeka', 'Harapan Indah', 'Tambun & Cibitung'],
            'tangerang-selatan' => ['BSD City & Serpong', 'Bintaro Jaya', 'Alam Sutera', 'Pamulang & Ciputat', 'Pondok Aren', 'Cirendeu'],
            'tangerang-kota' => ['Karawaci & Lippo', 'Cipondoh & Green Lake', 'Cikokol', 'Pinang & Banjar Wijaya', 'Batuceper', 'Periuk'],
            'bogor' => ['Sentul City', 'Bogor Kota & Pajajaran', 'Cibinong & Pemda', 'Gunung Putri & Cikeas', 'Baranangsiang', 'Yasmin'],
            default => ['Kawasan Klaster Perumahan', 'Pusat Ruko Komersial', 'Koridor Jalan Tol Arteri'],
        };

        return [
            'zone' => 'bodetabek_cluster',
            'zone_name' => "Kawasan Pemukiman Klaster Sub-Urban & Sentra Bisnis {$cityName}",
            'characteristics' => "Kawasan penyangga metropolitan dengan ribuan klaster perumahan modern, townhouse keluarga muda, serta sentra ruko komersial di {$cityName}.",
            'challenges' => "Instalasi pipa PVC perumahan klaster baru dengan kemiringan (slope) landai, timbunan lemak minyak dapur cuci piring, talang atap tersumbat daun/lumut, dan sedimentasi bak kontrol bawah garasi carport.",
            'building_focus' => "Rumah klaster perumahan, ruko kuliner & kafe, perumahan tapak, dan sentra industri pergudangan di {$cityName}.",
            'technical_solution' => "Kabel baja rotary Ridgid berkecepatan 400 RPM menembus lekukan pipa panjang di bawah carport tanpa perlu membongkar lantai keramik atau garasi paving.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Armada resmi Drainusantara siaga melayani seluruh klaster hunian dan area ruko di {$loc}. Menuntaskan masalah wastafel dapur, kloset toilet, dan floor drain dengan metode non-destruktif bergaransi tertulis 30 hari.",
            'advantages_focus' => "Keahlian menangani instalasi pipa klaster modern dengan belokan tersembunyi di bawah lantai carport tanpa pembongkaran.",
            'local_faqs' => [
                [
                    'question' => "Saluran pipa di rumah klaster {$loc} memiliki banyak belokan di bawah carport, apakah bisa ditembus?",
                    'answer' => "Bisa. Kabel spiral baja kami memiliki fleksibilitas tinggi yang mampu meliuk melewati 3-4 belokan elbow 90 derajat hingga kedalaman 30 meter tanpa merusak sambungan pipa PVC di bawah lantai carport.",
                ],
                [
                    'question' => "Berapa lama estimasi teknisi tiba di perumahan area {$loc}?",
                    'answer' => "Dengan posko siaga armada terdekat di {$cityName}, teknisi kami siap meluncur secepatnya setelah konfirmasi via WhatsApp, menyesuaikan rute dan kondisi lalu lintas.",
                ],
                [
                    'question' => "Apakah pengerjaan di {$loc} bergaransi resmi?",
                    'answer' => "Ya, seluruh pengerjaan dilindungi garansi tertulis 30 hari kalender. Jika saluran air mampet kembali dalam masa garansi, teknisi datang ulang gratis tanpa biaya tambahan.",
                ],
            ],
        ];
    }

    /**
     * Profile for D.I. Yogyakarta (Heritage, campus boarding houses, culinary cafes & limestone water).
     */
    private static function yogyakartaHeritageProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;
        $prominent = match ($citySlug) {
            'kabupaten-sleman' => ['Depok & Seturan', 'Mlati & Jl. Magelang', 'Ngaglik & Jl. Kaliurang', 'Kalasan & Solo', 'Gamping & Ringroad Barat'],
            'kabupaten-bantul' => ['Kasihan & UMY', 'Sewon & Jl. Parangtritis', 'Banguntapan & Ringroad Timur', 'Sedayu & Jl. Wates', 'Piyungan'],
            default => ['Gondokusuman & Kotabaru', 'Umbulharjo & Timoho', 'Kotagede Heritage', 'Jetis & Malioboro', 'Wirobrajan & Prawirotaman'],
        };

        return [
            'zone' => 'yogyakarta_heritage',
            'zone_name' => "Kawasan Pendidikan, Heritage & Kuliner {$cityName}",
            'characteristics' => "Kombinasi bangunan cagar budaya bertegel antik, ribuan rumah kos kampus, homestay wisatawan, dan sentra kuliner padat di {$cityName}.",
            'challenges' => "Saluran pipa di {$loc} sering terkendala endapan kerak kapur air tanah selatan, penumpukan lemak minyak dapur rumah makan dan kafe, serta sumbatan kloset dan floor drain pada rumah kos berkapasitas tinggi.",
            'building_focus' => "Rumah tinggal, rumah kos mahasiswa, hotel dan homestay wisata, kafe kuliner, serta bangunan heritage di {$cityName}.",
            'technical_solution' => "Mesin spiral baja rotary Ridgid menembus leher angsa dan belokan pipa lama tanpa membongkar tegel kunci atau keramik interior, didukung inspeksi kamera CCTV IP68 bila diperlukan.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Armada Drainusantara hadir melayani kawasan {$loc} dengan standar kerja bersih tanpa bongkar lantai. Menuntaskan sumbatan wastafel, kloset, floor drain, dan grease trap secara mekanis dengan garansi tertulis 30 hari.",
            'advantages_focus' => "Metode mekanis aman untuk tegel heritage dan instalasi pipa lama tanpa getaran pembongkaran maupun soda api.",
            'local_faqs' => [
                [
                    'question' => "Apakah pengerjaan pipa mampet di {$loc} aman untuk rumah kos lama dan bangunan bertegel heritage?",
                    'answer' => "Sangat aman. Spiral baja lentur kami bekerja langsung melalui lubang pipa eksisting tanpa palu, pahat, atau pembongkaran ubin dan tegel antik.",
                ],
                [
                    'question' => "Kapan teknisi Drainusantara bisa datang ke area {$loc}?",
                    'answer' => "Setelah konfirmasi detail keluhan melalui WhatsApp, armada posko siaga DIY langsung meluncur secepatnya menyesuaikan jarak dan kondisi lalu lintas koridor Ringroad dan jalan utama.",
                ],
                [
                    'question' => "Apakah melayani pembersihan grease trap kafe, restoran, dan hotel di {$loc}?",
                    'answer' => "Ya, kami melayani hunian pribadi, rumah kos, kafe, restoran, dan hotel dengan nota garansi 30 hari serta invoice resmi PT Jawa Jaya Rooter.",
                ],
            ],
        ];
    }

    /**
     * Profile for Jawa Timur Metropolitan & Coastal (Surabaya, Sidoarjo, Gresik, Malang, Tapal Kuda, Madura).
     */
    private static function jatimMetropolitanProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;
        $isMalangRaya = in_array($citySlug, ['malang', 'batu', 'kabupaten-malang'], true);
        $prominent = match (true) {
            $citySlug === 'surabaya' => ['Gubeng & Darmo', 'Wonokromo & Ketintang', 'Rungkut & SIER', 'Sukolilo & ITS', 'Wiyung & Citraland'],
            $citySlug === 'kabupaten-sidoarjo' => ['Waru & Juanda', 'Taman & Sepanjang', 'Buduran', 'Candi & Lingkar Timur', 'Krian'],
            $citySlug === 'kabupaten-gresik' => ['Kebomas & Kota Baru', 'Manyar & JIIPE', 'Driyorejo', 'Menganti'],
            $isMalangRaya => ['Klojen & Ijen', 'Lowokwaru & Soekarno-Hatta', 'Blimbing & Araya', 'Sukun & Dieng', 'Bumiaji & Junrejo Batu'],
            default => ['Pusat Niaga & Ruko Kota', 'Perumahan Klaster Modern', 'Koridor Industri & Pergudangan', 'Sentra Kuliner F&B'],
        };

        $challenges = $isMalangRaya
            ? "Suhu udara sejuk di {$loc} mempercepat pembekuan lemak masakan di leher angsa wastafel dapur kafe, hotel, dan rumah kos mahasiswa, disertai penumpukan lumut pada talang air hujan."
            : "Kemiringan pipa buangan landai di dataran pesisir {$loc} kerap memicu endapan lumpur halus, kerak kapur air tanah, lemak dapur restoran di grease trap, serta luapan bak kontrol saat hujan deras.";

        return [
            'zone' => 'jatim_metropolitan',
            'zone_name' => $isMalangRaya
                ? "Kawasan Dataran Tinggi, Wisata & Pendidikan {$cityName}"
                : "Kawasan Metropolitan, Niaga & Industri Jawa Timur {$cityName}",
            'characteristics' => $isMalangRaya
                ? "Kawasan berhawa sejuk dengan kepadatan rumah kos kampus, villa wisata, kafe kuliner, dan perumahan klaster di {$cityName}."
                : "Pusat ekonomi Jawa Timur yang memadukan perumahan klaster modern, ruko bisnis, dapur restoran F&B, serta kawasan industri dan pergudangan di {$cityName}.",
            'challenges' => $challenges,
            'building_focus' => $isMalangRaya
                ? "Rumah tinggal, villa wisata, hotel, kafe kuliner, dan rumah kos mahasiswa di {$cityName}."
                : "Rumah klaster, ruko komersial, restoran F&B, gedung kantor, dan pabrik kawasan industri di {$cityName}.",
            'technical_solution' => "Mesin rooter spiral baja torsi tinggi Ridgid dengan mata pemotong lemak dan bulb auger pemecah endapan melancarkan jalur hingga 30 meter tanpa bongkar lantai keramik.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Armada resmi Drainusantara siaga melayani area {$loc}. Menangani sumbatan wastafel, kloset, floor drain, bak kontrol, dan grease trap dengan komitmen No Cure No Pay dan garansi tertulis 30 hari.",
            'advantages_focus' => "Jangkauan spiral baja hingga 30 meter efektif menembus lemak beku dan endapan lumpur bak kontrol tanpa merusak lantai carport.",
            'local_faqs' => [
                [
                    'question' => "Apakah Drainusantara melayani seluruh area perumahan dan kawasan industri di {$loc}?",
                    'answer' => "Ya, teknisi kami melayani rumah tinggal, perumahan klaster, ruko kuliner, hotel, hingga saluran pabrik dan gudang dengan dukungan nota resmi PT Jawa Jaya Rooter.",
                ],
                [
                    'question' => "Seberapa cepat teknisi berangkat menuju alamat saya di {$loc}?",
                    'answer' => "Armada posko terdekat di wilayah {$cityName} langsung meluncur secepatnya setelah konfirmasi keluhan dan lokasi via WhatsApp.",
                ],
                [
                    'question' => "Apakah ada jaminan bila saluran gagal lancar atau mampet kembali di {$loc}?",
                    'answer' => "Kami menerapkan jaminan No Cure No Pay (tidak lancar bebas biaya jasa) serta garansi resmi tertulis 30 hari kalender untuk pengerjaan ulang gratis.",
                ],
            ],
        ];
    }

    /**
     * Profile for Solo Raya, Banyumas, Kedu & Mataraman (Mataraman heritage, culinary, karst & campus cities).
     */
    private static function soloMataramanProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;
        $prominent = match ($citySlug) {
            'surakarta' => ['Laweyan & Slamet Riyadi', 'Banjarsari & Manahan', 'Jebres & UNS', 'Serengan & Pasar Kliwon', 'Solo Baru'],
            'kabupaten-banyumas' => ['Purwokerto Timur & Unsoed', 'Purwokerto Barat', 'Purwokerto Selatan', 'Purwokerto Utara', 'Sokaraja'],
            'magelang' => ['Magelang Tengah & Alun-Alun', 'Magelang Utara', 'Magelang Selatan', 'Mertoyudan'],
            default => ['Pusat Kota & Pertokoan', 'Perumahan Residensial', 'Sentra Kuliner & Pasar', 'Koridor Jalan Protokol'],
        };

        return [
            'zone' => 'solo_mataraman',
            'zone_name' => "Koridor Niaga, Residensial & Budaya Mataraman {$cityName}",
            'characteristics' => "Kawasan hunian keluarga, sentra kuliner tradisional dan modern, ruko pertokoan, serta kampus perguruan tinggi di koridor {$cityName}.",
            'challenges' => "Endapan lemak kuah bersantan pada pipa dapur PVC 2 inch, kerak kapur air sumur bor di dinding pipa kamar mandi, serta jalur bak kontrol halaman rumah lama yang terhalang akar tanaman di {$loc}.",
            'building_focus' => "Rumah tinggal, ruko niaga, rumah makan dan kafe, rumah kos kampus, serta hotel di {$cityName}.",
            'technical_solution' => "Pembersihan mekanis spiral baja elastis yang mengikis kerak lemak dan kapur tanpa bahan kimia soda api, menjaga keawetan sambungan lem pipa PVC.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Drainusantara melayani panggilan pelancaran saluran pipa mampet di {$loc} tanpa membongkar keramik lantai. Teknisi berpengalaman bekerja higienis dengan garansi resmi 30 hari.",
            'advantages_focus' => "Pembersihan tuntas kerak lemak bersantan dan kapur pipa tanpa risiko pipa meleleh akibat soda api.",
            'local_faqs' => [
                [
                    'question' => "Apakah kerak lemak rumah makan dan kerak kapur di {$loc} bisa dibersihkan tanpa bongkar lantai?",
                    'answer' => "Bisa. Kepala pemotong spiral baja Ridgid dirancang memecah kerak lemak padat dan lapisan kapur dari dalam pipa eksisting hingga aliran kembali lancar penuh.",
                ],
                [
                    'question' => "Kapan armada teknisi bisa meluncur ke lokasi di {$loc}?",
                    'answer' => "Posko teknisi kami siaga setiap hari dan langsung meluncur secepatnya setelah konfirmasi titik lokasi melalui WhatsApp.",
                ],
                [
                    'question' => "Apakah metode ini aman untuk pipa PVC lama di rumah tinggal {$loc}?",
                    'answer' => "Aman. Karena menggunakan putaran kabel baja fleksibel tanpa soda api maupun benturan pembongkaran, sambungan pipa PVC lama tetap terjaga.",
                ],
            ],
        ];
    }

    /**
     * Profile for Banten Industri & Barat (Kab. Tangerang, Serang, Cilegon, Lebak, Pandeglang).
     */
    private static function bantenIndustriProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;
        $prominent = match ($citySlug) {
            'kabupaten-tangerang' => ['Kelapa Dua & Gading Serpong', 'Cikupa & Citra Raya', 'Curug & Karawaci Barat', 'Pasar Kemis', 'Balaraja'],
            'serang' => ['Cipocok Jaya', 'Taktakan', 'Kasemen', 'Walantaka', 'Koridor Jl. Jenderal Sudirman'],
            'cilegon' => ['Cibeber & PCI', 'Citangkil & Krakatau', 'Jombang', 'Purwakarta', 'Koridor Merak-Cilegon'],
            default => ['Kawasan Industri & Pergudangan', 'Perumahan Klaster', 'Ruko Jalan Protokol', 'Sentra Kuliner'],
        };

        return [
            'zone' => 'banten_industri',
            'zone_name' => "Koridor Industri, Perumahan Klaster & Niaga Banten {$cityName}",
            'characteristics' => "Kawasan pertumbuhan cepat perumahan klaster modern, pabrik manufaktur berat, pergudangan, dan sentra kuliner di koridor Tol Tangerang-Merak {$cityName}.",
            'challenges' => "Sumbatan lemak dapur pada perumahan klaster berbelokan elbow di bawah carport, endapan sedimen pasir serta kerak air tanah di bak kontrol pabrik dan ruko, serta saluran kamar mandi yang tersumbat rambut di {$loc}.",
            'building_focus' => "Rumah klaster perumahan, pabrik kawasan industri, gudang logistik, ruko niaga, dan restoran di {$cityName}.",
            'technical_solution' => "Mesin spiral rotary heavy-duty menembus belokan panjang di bawah lantai carport maupun bak kontrol industri tanpa membobok cor beton dan keramik.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Armada siaga Drainusantara melayani seluruh klaster hunian, ruko, dan kawasan industri di {$loc}. Metode kerja non-destruktif bergaransi 30 hari dengan komitmen No Cure No Pay.",
            'advantages_focus' => "Unit spiral heavy-duty siap menangani pipa hunian 2 inch hingga jalur buangan utama 4 inch kawasan industri di Banten.",
            'local_faqs' => [
                [
                    'question' => "Apakah Drainusantara melayani kawasan industri, gudang, dan perumahan klaster di {$loc}?",
                    'answer' => "Ya, kami melayani hunian klaster seperti Citra Raya, PCI, hingga area pabrik dan pergudangan di koridor Tangerang-Serang-Cilegon dengan invoice resmi perusahaan.",
                ],
                [
                    'question' => "Bagaimana alur penjadwalan teknisi ke lokasi saya di {$loc}?",
                    'answer' => "Cukup kirim keluhan dan titik lokasi melalui WhatsApp. Tim posko terdekat di wilayah {$cityName} akan langsung meluncur secepatnya.",
                ],
                [
                    'question' => "Apakah pengerjaan di bawah carport atau lantai dapur perlu dibongkar?",
                    'answer' => "Tidak perlu dibongkar sama sekali. Kabel baja spiral lentur kami masuk melalui lubang saluran atau bak kontrol eksisting.",
                ],
            ],
        ];
    }

    /**
     * Profile for Jawa Barat Pantura & Priangan (Karawang, Cirebon, Purwakarta, Subang, Sukabumi, Priangan Timur).
     */
    private static function jabarPanturaPrianganProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;
        $prominent = match ($citySlug) {
            'kabupaten-karawang' => ['Karawang Barat & Galuh Mas', 'Telukjambe Timur & KIIC', 'Karawang Timur', 'Klari & Suryacipta', 'Cikampek'],
            'cirebon' => ['Kejaksan & Cipto', 'Kesambi & CSB', 'Harjamukti & Bypass', 'Lemahwungkuk'],
            default => ['Pusat Kota & Ruko Niaga', 'Perumahan Residensial', 'Sentra Kuliner & Hotel', 'Kawasan Industri & Arteri'],
        };

        return [
            'zone' => 'jabar_pantura_priangan',
            'zone_name' => "Koridor Industri Pantura & Priangan Jawa Barat {$cityName}",
            'characteristics' => "Perpaduan kota industri otomotif-manufaktur jalur Pantura dan sentra perdagangan serta hunian berkembang di {$cityName}.",
            'challenges' => "Penumpukan lemak dapur restoran dan rumah tangga pada pipa 2 inch, endapan lumpur bak kontrol saat curah hujan tinggi, serta sumbatan kloset dan floor drain di perumahan maupun ruko {$loc}.",
            'building_focus' => "Perumahan klaster, ruko kuliner, hotel bisnis, pabrik kawasan industri, dan rumah tinggal di {$cityName}.",
            'technical_solution' => "Mesin rooter spiral baja Ridgid membersihkan kerak lemak, rambut, dan sedimen padat sepanjang jalur pipa tanpa bongkar keramik lantai.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Teknisi Drainusantara hadir melayani wilayah {$loc} dengan standar pengerjaan tanpa bongkar keramik, bebas soda api, jaminan No Cure No Pay, dan garansi resmi 30 hari.",
            'advantages_focus' => "Penanganan cepat via koridor Tol Cipali-Cikampek dan arteri Jawa Barat untuk hunian maupun properti komersial.",
            'local_faqs' => [
                [
                    'question' => "Apakah Drainusantara menangani wastafel, kloset, dan grease trap komersial di {$loc}?",
                    'answer' => "Ya, seluruh jenis sumbatan mulai dari wastafel dapur, kloset duduk/jongkok, floor drain, talang air, hingga grease trap restoran kami tangani secara mekanis tanpa bongkar.",
                ],
                [
                    'question' => "Kapan teknisi bisa datang ke lokasi saya di {$loc}?",
                    'answer' => "Armada kami langsung meluncur secepatnya setelah jadwal dan titik lokasi dikonfirmasi melalui admin WhatsApp.",
                ],
                [
                    'question' => "Apakah ada garansi resmi setelah saluran lancar kembali?",
                    'answer' => "Ada. Setiap pekerjaan dilengkapi nota garansi tertulis selama 30 hari kalender untuk kunjungan perbaikan ulang gratis jika mampet kembali.",
                ],
            ],
        ];
    }

    /**
     * Profile for Medan & Mebidangro (Sumatera Utara metropolitan, culinary shophouses, coastal Belawan).
     */
    private static function medanMebidangroProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;
        $prominent = ['Kawasan Ruko Kuliner & Niaga', 'Perumahan Klaster & Townhouse', 'Koridor Ring Road & Tol Belmera', 'Area Komersial, Hotel & Perkantoran', 'Pemukiman Pesisir & Sungai Deli'];

        return [
            'zone' => 'medan_mebidangro',
            'zone_name' => "Metropolitan Mebidangro, Ruko Kuliner & Hunian {$cityName}",
            'characteristics' => "Koridor metropolitan utama Sumatera Utara di {$cityName} yang menggabungkan kepadatan ruko kuliner bersantan, perumahan klaster modern, kawasan industri Tanjung Morawa/KIM, dan jalur pesisir Belawan.",
            'challenges' => "Penumpukan lemak minyak masakan bersantan yang membeku di pipa wastafel dan grease trap, endapan lumpur saat curah hujan tinggi atau rob pesisir, serta sumbatan tisu dan rambut di jalur pipa rumah deret panjang.",
            'building_focus' => "Ruko kuliner & restoran, rumah tinggal klaster, hotel, gedung perkantoran, gudang industri, dan rumah kos di {$cityName}.",
            'technical_solution' => "Mesin spiral rotary Ridgid heavy-duty dan kamera endoskopi CCTV pipa IP68 membersihkan kerak lemak padat dan sedimen lumpur tanpa membongkar keramik lantai.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Drainusantara hadir siaga 24 jam di {$loc} melalui posko armada ekspansi Sumatera Utara. Menuntaskan saluran wastafel mampet, WC meluap, bak kontrol tersumbat, hingga grease trap komersial tanpa bongkar keramik.",
            'advantages_focus' => "Mobilisasi cepat lintas Ring Road, Tol Belmera, Tol Medan-Binjai, dan Tol Kualanamu dengan prinsip No Cure No Pay dan garansi 30 hari.",
            'local_faqs' => [
                [
                    'question' => "Apakah Drainusantara melayani panggilan darurat 24 jam di {$loc}?",
                    'answer' => "Ya, tim posko armada Sumatera Utara siaga 24 jam melayani hunian, ruko, restoran, dan gedung di {$loc}, meluncur secepatnya setelah konfirmasi lokasi via WhatsApp.",
                ],
                [
                    'question' => "Apakah sumbatan lemak dapur ruko kuliner di {$loc} bisa tuntas tanpa bongkar lantai?",
                    'answer' => "Bisa. Mesin spiral baja rotary Ridgid menggunakan mata pemotong grease cutter untuk menghancurkan lemak membeku langsung dari lubang saluran tanpa merusak lantai keramik.",
                ],
                [
                    'question' => "Apakah pengerjaan saluran mampet di {$loc} bergaransi?",
                    'answer' => "Setiap pengerjaan disertai nota garansi tertulis 30 hari kalender serta komitmen No Cure No Pay (tidak lancar tidak bayar).",
                ],
            ],
        ];
    }

    /**
     * Profile for Sumatera Utara Regional Cities & Regencies (Siantar, Tebing Tinggi, Danau Toba, Tapanuli, Nias).
     */
    private static function sumutRegionalProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;
        $prominent = ['Pusat Kota & Ruko Niaga', 'Perumahan & Permukiman Keluarga', 'Hotel, Vila & Kawasan Wisata', 'Jalur Lintas Sumatera & Tol Kutepat'];

        return [
            'zone' => 'sumut_regional',
            'zone_name' => "Koridor Niaga, Residensial & Pariwisata Sumatera Utara {$cityName}",
            'characteristics' => "Wilayah perdagangan, permukiman, perkebunan, dan destinasi wisata unggulan Sumatera Utara di {$cityName} dengan karakter curah hujan tropis dan variasi elevasi saluran.",
            'challenges' => "Endapan lemak wastafel dan grease trap rumah makan, akumulasi pasir serta daun pada talang air dan bak kontrol hujan, hingga akar tanaman yang menyusup ke sambungan pipa halaman.",
            'building_focus' => "Rumah tinggal, ruko jalur lintas, rumah makan, hotel, penginapan wisata, dan fasilitas komersial di {$cityName}.",
            'technical_solution' => "Pembersihan mekanis spiral baja lentur jangkauan panjang tanpa soda api dan tanpa bongkar lantai, dilengkapi pengecekan aliran bersama.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Layanan pelancaran pipa mampet Drainusantara menjangkau wilayah {$loc} dengan metode mekanis non-destruktif yang aman bagi pipa PVC dan bergaransi tertulis 30 hari.",
            'advantages_focus' => "Standar teknis profesional PT Jawa Jaya Rooter dengan estimasi transparan sebelum kerja dan jaminan No Cure No Pay.",
            'local_faqs' => [
                [
                    'question' => "Apakah layanan pelancaran pipa tanpa bongkar tersedia untuk wilayah {$loc}?",
                    'answer' => "Ya, tim koordinasi Sumatera Utara melayani konsultasi dan penjadwalan kunjungan teknisi mekanis tanpa bongkar untuk hunian maupun usaha di {$loc}.",
                ],
                [
                    'question' => "Saluran apa saja yang bisa ditangani di {$loc}?",
                    'answer' => "Kami menangani wastafel dapur, kloset/WC tersumbat benda padat, floor drain kamar mandi, talang air hujan, bak kontrol luar, dan grease trap dapur usaha.",
                ],
                [
                    'question' => "Apakah tersedia jaminan garansi resmi untuk pengerjaan di {$loc}?",
                    'answer' => "Tersedia. Setiap pekerjaan tuntas dilindungi nota garansi resmi 30 hari dan skema No Cure No Pay.",
                ],
            ],
        ];
    }

    /**
     * Profile for DKI Jakarta (Dense metropolitan, apartments, high-density residential & F&B).
     */
    private static function jakartaMetropolitanProfile(string $citySlug, ?string $district, string $cityName): array
    {
        $loc = $district ? "{$district}, {$cityName}" : $cityName;
        $prominent = ['Kawasan Residensial Padat', 'Sentra Ruko Kuliner & Kafe', 'Jalur Protokol & Arteri', 'Perumahan & Townhouse', 'Apartemen & Gedung Vertikal'];

        return [
            'zone' => 'jakarta_metropolitan',
            'zone_name' => "Metropolitan Ibukota, Residensial Padat & Sentra Komersial {$cityName}",
            'characteristics' => "Pusat hunian metropolitan dengan kepadatan bangunan tinggi, apartemen, perumahan padat, dan ribuan gerai kuliner F&B di {$cityName}.",
            'challenges' => "Akumulasi lemak masakan jenuh pada pipa gantung bawah lantai, sumbatan leher angsa wastafel apartemen/townhouse, serta endapan got pembuangan di bawah lantai bangunan padat.",
            'building_focus' => "Townhouse perkotaan, apartemen, ruko F&B / restoran, rumah tinggal padat, dan gedung kantor di {$cityName}.",
            'technical_solution' => "Mesin spiral rotary elektrik dan kamera endoskopi IP68 menuntaskan sumbatan secara higienis dan cepat tanpa mengotori ruangan hunian.",
            'prominent_areas' => $prominent,
            'presence_prose' => "Drainusantara hadir siaga 24 jam melayani wilayah {$loc}. Menangani keluhan wastafel tumpat, toilet mampet, dan pipa got pembuangan secara higienis dan bersih tanpa membongkar keramik lantai hunian Anda.",
            'advantages_focus' => "Peralatan modern berstandar K3 dengan proteksi cover shoes dan sanitasi bersih khusus hunian perkotaan {$cityName}.",
            'local_faqs' => [
                [
                    'question' => "Apakah pengerjaan pipa mampet di {$loc} aman untuk apartemen dan townhouse?",
                    'answer' => "Sangat aman. Pengerjaan dilakukan dari lubang pipa eksisting tanpa suara benturan keras, tanpa getaran merusak struktur beton, dan tanpa menggunakan bahan kimia korosif berbahaya.",
                ],
                [
                    'question' => "Berapa lama teknisi Drainusantara tiba di area {$loc}?",
                    'answer' => "Armada mobile posko siaga kami tersebar di wilayah {$cityName}, siap meluncur secepatnya menuju lokasi Anda menyesuaikan kondisi lalu lintas.",
                ],
                [
                    'question' => "Bagaimana komitmen sistem No Cure No Pay di {$loc}?",
                    'answer' => "Jika tim kami gagal melancarkan saluran air Anda hingga mengalir normal, Anda tidak dikenakan biaya jasa pengerjaan sama sekali. Bebas risiko dan transparan.",
                ],
            ],
        ];
    }

    /**
     * Resolve deterministic sub-zone specifics, landmarks, and 3 analysis cards.
     *
     * @return array{
     *     zone_title: string,
     *     landmarks: array<int, string>,
     *     problem_desc: string,
     *     problem_detail: string,
     *     dispatch_desc: string,
     *     dispatch_detail: string,
     *     solution_desc: string,
     *     solution_detail: string,
     *     dominant_buildings: string
     * }
     */
    private static function resolveSubZone(string $citySlug, string $districtSlug, string $cityName, ?string $district): array
    {
        $loc = $district ?: $cityName;

        // 1. SEMARANG & DEMAK
        if (in_array($citySlug, ['semarang', 'kabupaten-semarang', 'demak'], true)) {
            // Semarang Atas (Perbukitan & Kampus)
            if (in_array($districtSlug, ['banyumanik', 'tembalang', 'candisari', 'gajahmungkur', 'gunungpati'], true)) {
                $landmarks = match ($districtSlug) {
                    'banyumanik' => ['Pudakpayung', 'Gedawang', 'Jabungan', 'Padangsari', 'Srondol Wetan & Kulon', 'Pedalangan', 'Jl. Setiabudi', 'Jl. Perintis Kemerdekaan', 'Perumahan Grafika & Srondol Indah'],
                    'tembalang' => ['Bulusan', 'Kramas', 'Meteseh', 'Rowosari', 'Sendangmulyo', 'Sendangguwo', 'Kawasan Kampus Undip & Polines', 'Bukit Kencana Jaya', 'Dinar Mas'],
                    'candisari' => ['Candi', 'Jatingaleh', 'Karanganyar Gunung', 'Tegalsari', 'Wonotingal', 'Jl. Sultan Agung', 'Jl. Dr. Wahidin', 'Perumahan Candi Golf'],
                    'gajahmungkur' => ['Bendan Dhuwur', 'Bendan Ngisor', 'Lempongsari', 'Gajahmungkur', 'Sampangan', 'Jl. Kelud Raya', 'Jl. Menoreh Raya', 'Jl. Papandayan'],
                    default => ['Sekaran', 'Plalangan', 'Gunungpati Kota', 'Kawasan Kampus Unnes', 'Jalur Ungaran-Gunungpati'],
                };

                return [
                    'zone_title' => "Kawasan Semarang Atas (Kontur Perbukitan, Kampus & Hunian Klaster)",
                    'landmarks' => $landmarks,
                    'problem_desc' => "Jalur pipa di {$loc} berada di kontur perbukitan dengan elevasi miring. Kendala dominan adalah penumpukan kerak minyak beku di sambungan pipa elbow leher angsa rumah makan/kos mahasiswa, serta endapan kerak kapur air tanah yang menyempitkan diameter PVC.",
                    'problem_detail' => "Bebas dari risiko intrusi banjir rob pesisir, namun aliran pipa berkecepatan gravitasi tinggi kerap memerangkap gumpalan rambut dan kerak busa sabun di belokan pipa bawah lantai sebelum masuk ke bak kontrol.",
                    'dispatch_desc' => "Posko armada bergerak melalui koridor Jl. Teuku Umar - Gombel atau Jl. Setiabudi, menjangkau seluruh perumahan dan area kos di {$loc} secepatnya.",
                    'dispatch_detail' => "Teknisi mobile membawa unit portable Ridgid yang fleksibel bermanuver di gang pemukiman maupun jalan menanjak perumahan klaster.",
                    'solution_desc' => "Mata spiral cakar baja Ridgid meliuk menembus belokan leher angsa hingga 30 meter, merontokkan kerak lemak dan kapur tanpa merusak ubin lantai.",
                    'solution_detail' => "Dilanjutkan dengan pengujian flushing debit penuh bersama pemilik properti serta garansi resmi tertulis 30 hari kalender.",
                    'dominant_buildings' => "Hunian Klaster Perumahan, Rumah Kos Mahasiswa, Ruko Kuliner & Kafe",
                ];
            }

            // Semarang Pesisir / Bawah & Pantura
            if (in_array($districtSlug, ['genuk', 'semarang-utara', 'tugu', 'gayamsari'], true) || str_contains($citySlug, 'demak')) {
                $landmarks = match ($districtSlug) {
                    'genuk' => ['Terboyo Kulon & Wetan', 'Genuksari', 'Banjardowo', 'Gebangsari', 'Karangroto', 'Muktiharjo Lor', 'Jalur Pantura Kaligawe', 'Kawasan Industri Terboyo & LIK'],
                    'semarang-utara' => ['Bandarharjo', 'Bulukerto', 'Dadapsari', 'Kuningan', 'Panggung Kidul & Lor', 'Plombokan', 'Purwosari', 'Tanjung Mas', 'Pelabuhan Tanjung Emas'],
                    'tugu' => ['Jerakah', 'Karanganyar', 'Mangkang Kulon & Wetan', 'Mangunharjo', 'Randugarut', 'Tugurejo', 'Kawasan Industri Wijayakusuma'],
                    default => ['Sayung', 'Mranggen', 'Karangawen', 'Demak Kota', 'Jalur Arteri Pantura Semarang-Demak'],
                };

                return [
                    'zone_title' => "Kawasan Koridor Pesisir Pantura, Muara & Industri Semarang-Demak",
                    'landmarks' => $landmarks,
                    'problem_desc' => "Kemiringan pipa pembuangan di {$loc} cenderung landai akibat ketinggian tanah yang sejajar air laut. Masalah utama adalah intrusi sedimen lumpur pasang rob, pasir dak semen, dan residu oli/minyak industri.",
                    'problem_detail' => "Endapan lumpur yang bercampur dengan lemak dapur mudah memadat di dalam bak kontrol tertutup, menyebabkan air buangan kamar mandi dan wastafel meluap kembali saat hujan deras.",
                    'dispatch_desc' => "Unit armada siaga di koridor Jl. Kaligawe Raya / Arteri Yos Sudarso, siap meluncur secepatnya ke lokasi pergudangan, pabrik, dan pemukiman warga.",
                    'dispatch_detail' => "Kendaraan operasional dibekali peralatan pengaman genangan air dan unit spiral heavy duty pemecah sedimen lumpur padat.",
                    'solution_desc' => "Penggunaan kepala spiral bulb auger pemecah lumpur yang mendorong endapan padat keluar menuju saluran primer kota tanpa membongkar saluran cor.",
                    'solution_detail' => "Bebas bahan kimia berbahaya yang dapat mencemari lingkungan resapan air pesisir. Garansi pekerjaan ulang 30 hari kalender.",
                    'dominant_buildings' => "Pabrik Industri, Kompleks Pergudangan, Ruko Arteri Pantura & Rumah Warga",
                ];
            }

            // Semarang Kota / Pusat Bisnis
            $landmarks = ['Simpang Lima', 'Kawasan Pecinan & Kota Lama', 'Jl. Pandanaran', 'Jl. Pemuda', 'Jl. Gajah Mada', 'Pekunden', 'Sekayu', 'Pleburan', 'Peterongan', 'Karangayu & Krobokan'];

            return [
                'zone_title' => "Kawasan Pusat Kota, Sentra Bisnis & Ruko Heritage {$cityName}",
                'landmarks' => $landmarks,
                'problem_desc' => "Bangunan ruko komersial, hotel, dan perumahan di {$loc} memiliki instalasi pipa PVC berumur panjang di bawah lantai cor semen tebal. Kerak minyak makanan dan sisa sabun yang menumpuk bertahun-tahun sangat riskan jika dibongkar.",
                'problem_detail' => "Penggunaan soda api oleh pemilik sebelumnya kerap menyebabkan pipa melengkung atau sambungan fitting lem meleleh. Diperlukan penanganan mekanis ekstra hati-hati.",
                'dispatch_desc' => "Armada standby di pusat kota {$cityName}, siap meluncur secepatnya menjangkau ruko, hotel, maupun perumahan.",
                'dispatch_detail' => "Teknisi berseragam rapi dan menggunakan pelindung sepatu (cover shoes) agar lantai interior bisnis tetap steril dan higienis.",
                'solution_desc' => "Kabel spiral baja berkecepatan 400 RPM berputar melumat sumbatan dari lubang pipa eksisting tanpa palu, pahat, atau kerusakan ubin.",
                'solution_detail' => "Inspeksi visual opsional dengan kamera CCTV endoskopi 30M untuk memastikan pipa lama bebas dari retakan dan penyumbatan tersembunyi.",
                'dominant_buildings' => "Ruko Pertokoan, Restoran & Kafe, Hotel, Perkantoran & Rumah Heritage",
            ];
        }

        // 2. HYPER-LOCAL RESOLUTION FOR ALL OTHER DISTRICTS
        if ($district && $districtSlug !== '') {
            $hyper = HyperLocalTaxonomy::getDistrictProfile($citySlug, $district, $cityName);
            return [
                'zone_title' => "Kawasan {$hyper['typology_label']} {$loc}",
                'landmarks' => $hyper['landmarks'],
                'problem_desc' => $hyper['problem_desc'],
                'problem_detail' => $hyper['problem_detail'],
                'dispatch_desc' => $hyper['dispatch_desc'],
                'dispatch_detail' => "Teknisi mobile membawa unit portable Ridgid berdaya puntir tinggi serta kamera CCTV IP68 siap menangani saluran pipa di {$loc}.",
                'solution_desc' => $hyper['solution_desc'],
                'solution_detail' => $hyper['solution_detail'],
                'dominant_buildings' => $hyper['dominant_buildings'],
            ];
        }

        // 3. BANDUNG RAYA (City Level Fallback)
        if (in_array($citySlug, ['bandung', 'kabupaten-bandung', 'kota-cimahi'], true)) {
            $landmarks = ['Dago & Dipatiukur', 'Riau & Trunojoyo', 'Setiabudi & Gegerkalong', 'Buahbatu & Batununggal', 'Antapani & Arcamanik', 'Cimahi & Baros', 'Kopo & Pasirkoja'];

            return [
                'zone_title' => "Kawasan Cekungan Dataran Tinggi & Sentra Kuliner {$cityName}",
                'landmarks' => $landmarks,
                'problem_desc' => "Suhu udara dingin di {$loc} mempercepat pembekuan sisa minyak nabati dan kuah berlemak pada pipa wastafel dapur resto dan rumah tinggal, membentuk kerak padat menyerupai lilin.",
                'problem_detail' => "Saluran pipa talang air juga kerap tersumbat lumut tebal akibat curah hujan tinggi di lereng bukit Bandung.",
                'dispatch_desc' => "Posko armada Bandung bergerak via akses jalan arteri kota, siap meluncur secepatnya ke seluruh titik hunian dan kafe.",
                'dispatch_detail' => "Unit mobile siaga 24 jam untuk melayani panggilan darurat resto sebelum jam operasional dimulai.",
                'solution_desc' => "Mata pengeruk spiral Ridgid memotong gumpalan lemak lilin padat dan menarik serat rambut dari floor drain tanpa merusak lantai keramik.",
                'solution_detail' => "Aman 100% untuk pipa bangunan heritage maupun townhouse lereng bukit. Dilindungi garansi 30 hari.",
                'dominant_buildings' => "Kafe & Resto Kuliner, Ruko Factory Outlet, Villa Lereng & Townhouse",
            ];
        }

        // 3. BALI (Seluruh Kabupaten/Kota Bali)
        if (self::resolveZone($citySlug) === 'bali_hospitality') {
            $landmarks = ['Kuta & Legian', 'Seminyak & Kerobokan', 'Canggu & Berawa', 'Sanur & Renon', 'Ubud & Tegallalang', 'Jimbaran & Bukit'];

            return [
                'zone_title' => "Kawasan Pariwisata Internasional, Villa & Residensial Pulau Dewata",
                'landmarks' => $landmarks,
                'problem_desc' => "Sumbatan pipa di {$loc} dipicu tingginya penggunaan sanitasi villa/resort, pasir pantai halus pada floor drain bilas luar, akar pohon kamboja/tropis yang menerobos fitting, dan lemak dapur kafe.",
                'problem_detail' => "Properti pariwisata membutuhkan pengerjaan yang senyap, bersih, tanpa bau bahan kimia menyengat yang dapat mengganggu kenyamanan tamu.",
                'dispatch_desc' => "Unit armada posko Bali bergerak secepatnya dari koridor Bypass Ngurah Rai / Sunset Road menuju lokasi Anda.",
                'dispatch_detail' => "Teknisi berpenampilan rapi, sopan, dan wajib mengenakan cover shoes steril di area dalam villa.",
                'solution_desc' => "Mesin spiral mekanis berdaya putar halus membersihkan pasir dan rambut tuntas dari lubang saluran tanpa membongkar lantai batu alam atau teraso.",
                'solution_detail' => "Dukungan invoice digital resmi PT Jawa Jaya Rooter untuk administrasi manajemen properti dan garansi 30 hari.",
                'dominant_buildings' => "Villa Privat, Butik Resort, Kafe Pantai, Restoran Internasional & Rumah Tinggal",
            ];
        }

        // 4. BANDAR LAMPUNG
        if ($citySlug === 'bandar-lampung') {
            $landmarks = ['Tanjung Karang', 'Kedaton & Labuhan Ratu', 'Way Halim & Sukarame', 'Teluk Betung & Pesisir', 'Kemiling', 'Rajabasa & Arteri Soekarno Hatta'];

            return [
                'zone_title' => "Gerbang Niaga Arteri Sumatera & Pemukiman Pesisir Teluk Lampung",
                'landmarks' => $landmarks,
                'problem_desc' => "Kerak kapur air tanah tinggi dan lemak sisa olahan masakan bersantan menjadi pemicu utama pipa wastafel dan saluran pembuangan mampet di {$loc}.",
                'problem_detail' => "Bak kontrol rumah tapak yang tertimbun semen atau paving carport juga kerap meluap saat saluran utama tersumbat.",
                'dispatch_desc' => "Armada siaga di jalan protokol Bandar Lampung siap meluncur secepatnya ke lokasi alamat via akses bypass arteri.",
                'dispatch_detail' => "Siaga 24 jam untuk hunian keluarga, ruko niaga, maupun rumah makan khas Sumatera.",
                'solution_desc' => "Kabel spiral rotary fleksibel menghancurkan sedimen kapur dan lemak beku tanpa membongkar lantai keramik hunian.",
                'solution_detail' => "Komitmen No Cure No Pay: saluran gagal lancar plong, gratis biaya jasa pengerjaan. Garansi 30 hari.",
                'dominant_buildings' => "Ruko Niaga Protokol, Rumah Tapak Residensial, Rumah Makan & Fasilitas Umum",
            ];
        }

        // 5. NEW JAVA EXPANSION ZONES (City Level Fallback)
        $resolvedZone = self::resolveZone($citySlug);

        if ($resolvedZone === 'yogyakarta_heritage') {
            return [
                'zone_title' => "Kawasan Pendidikan, Heritage & Kuliner {$cityName}",
                'landmarks' => ['Koridor Ringroad & Jalan Protokol', 'Kawasan Kampus & Rumah Kos', 'Sentra Kafe & Kuliner', 'Homestay & Hotel Wisata', 'Perumahan Residensial'],
                'problem_desc' => "Pipa pembuangan di {$loc} kerap mengalami kerak kapur air tanah, tumpukan lemak masakan kafe dan rumah makan, serta sumbatan floor drain dan kloset pada rumah kos berkapasitas tinggi.",
                'problem_detail' => "Bangunan bertegel antik maupun hunian padat memerlukan penanganan non-destruktif agar ubin dan struktur pipa lama tetap aman.",
                'dispatch_desc' => "Armada posko D.I. Yogyakarta bergerak melalui jalur Ringroad dan koridor utama, siap meluncur secepatnya menuju lokasi Anda.",
                'dispatch_detail' => "Teknisi dilengkapi mesin spiral baja portable serta kamera CCTV IP68 untuk mendeteksi jalur pipa lama tanpa pembongkaran.",
                'solution_desc' => "Spiral baja elastis Ridgid merontokkan kerak kapur, lemak padat, dan gumpalan rambut langsung dari lubang pipa eksisting tanpa bongkar tegel.",
                'solution_detail' => "Pengujian aliran air penuh bersama pemilik rumah atau pengelola properti, dilengkapi garansi tertulis 30 hari.",
                'dominant_buildings' => "Rumah Tinggal, Rumah Kos Mahasiswa, Kafe Kuliner, Hotel & Bangunan Heritage",
            ];
        }

        if ($resolvedZone === 'jatim_metropolitan') {
            $isMalangRaya = in_array($citySlug, ['malang', 'batu', 'kabupaten-malang'], true);

            return [
                'zone_title' => $isMalangRaya
                    ? "Kawasan Dataran Tinggi, Wisata & Pendidikan {$cityName}"
                    : "Kawasan Metropolitan, Niaga & Industri Jawa Timur {$cityName}",
                'landmarks' => $isMalangRaya
                    ? ['Koridor Kampus & Rumah Kos', 'Sentra Kafe & Resto', 'Villa & Hotel Wisata', 'Perumahan Klaster']
                    : ['Kawasan Klaster Perumahan', 'Sentra Ruko & Kuliner F&B', 'Koridor Industri & Pergudangan', 'Akses Tol Trans-Jawa'],
                'problem_desc' => $isMalangRaya
                    ? "Suhu udara sejuk di {$loc} mempercepat pembekuan lemak masakan di leher angsa pipa dapur, ditambah penumpukan rambut kamar mandi dan lumut talang air hujan."
                    : "Elevasi pipa landai di {$loc} sering memicu endapan lumpur di bak kontrol, penumpukan lemak di grease trap dapur restoran, serta penyempitan pipa PVC rumah klaster.",
                'problem_detail' => "Penggunaan bahan kimia soda api justru berisiko membuat endapan mengeras seperti semen dan merusak sambungan lem pipa PVC.",
                'dispatch_desc' => "Posko armada Jawa Timur di {$cityName} siaga 24 jam, langsung meluncur secepatnya melalui koridor arteri dan akses tol terdekat.",
                'dispatch_detail' => "Unit mobile membawa mesin spiral torsi tinggi untuk pipa 2 hingga 4 inch serta opsi inspeksi kamera endoskopi 30 meter.",
                'solution_desc' => "Kabel spiral baja rotary melumat gumpalan lemak padat dan sedimen lumpur hingga tuntas tanpa membongkar lantai keramik atau carport.",
                'solution_detail' => "Berlaku jaminan No Cure No Pay dan garansi resmi 30 hari kalender dengan nota PT Jawa Jaya Rooter.",
                'dominant_buildings' => $isMalangRaya
                    ? "Rumah Tinggal, Villa Wisata, Hotel, Kafe & Rumah Kos"
                    : "Perumahan Klaster, Ruko Niaga, Restoran F&B & Kawasan Industri",
            ];
        }

        if ($resolvedZone === 'solo_mataraman') {
            return [
                'zone_title' => "Koridor Niaga, Residensial & Budaya Mataraman {$cityName}",
                'landmarks' => ['Pusat Kota & Ruko Pertokoan', 'Perumahan Keluarga', 'Sentra Kuliner & Kafe', 'Kawasan Kampus & Hotel'],
                'problem_desc' => "Saluran wastafel dan bak kontrol di {$loc} dominan tersumbat kerak lemak kuah bersantan, endapan kerak kapur air tanah, serta akar tanaman di jalur buangan halaman.",
                'problem_detail' => "Pipa tanam di bawah lantai semen bangunan lama sangat rentan retak bila dibongkar manual atau disiram bahan kimia keras.",
                'dispatch_desc' => "Armada posko {$cityName} siap meluncur secepatnya menuju alamat rumah, ruko, maupun restoran Anda pasca konfirmasi WhatsApp.",
                'dispatch_detail' => "Teknisi bekerja bersih dengan standar K3, mengenakan pelindung sepatu, dan membawa unit spiral baja fleksibel.",
                'solution_desc' => "Putaran spiral baja 400 RPM mengikis kerak lemak dan kapur secara mekanis melewati lekukan elbow tanpa bongkar lantai.",
                'solution_detail' => "Ditutup dengan uji flushing debit air maksimal serta penyerahan nota garansi resmi 30 hari.",
                'dominant_buildings' => "Rumah Tinggal, Ruko Niaga, Rumah Makan, Rumah Kos & Hotel",
            ];
        }

        if ($resolvedZone === 'banten_industri') {
            return [
                'zone_title' => "Koridor Industri, Perumahan Klaster & Niaga Banten {$cityName}",
                'landmarks' => ['Kawasan Perumahan Klaster', 'Koridor Tol Tangerang-Merak', 'Kawasan Industri & Pergudangan', 'Sentra Ruko & Kuliner'],
                'problem_desc' => "Pipa pembuangan rumah klaster dan fasilitas usaha di {$loc} kerap tersumbat lemak dapur di jalur bawah carport, endapan pasir bak kontrol, serta rambut dan sabun di floor drain.",
                'problem_detail' => "Belokan pipa siku tersembunyi di bawah cor garasi membutuhkan kabel baja fleksibel berjangkauan panjang agar tidak perlu membobok lantai.",
                'dispatch_desc' => "Armada posko Banten siaga di koridor {$cityName}, langsung meluncur secepatnya setelah konfirmasi lokasi melalui WhatsApp.",
                'dispatch_detail' => "Dilengkapi unit spiral heavy-duty untuk rumah tangga maupun saluran komersial pabrik dan gudang.",
                'solution_desc' => "Kabel spiral baja Ridgid menembus leher angsa dan jalur pipa panjang hingga bak kontrol utama tanpa membongkar keramik atau paving.",
                'solution_detail' => "Dilindungi komitmen No Cure No Pay dan garansi layanan tertulis 30 hari kalender.",
                'dominant_buildings' => "Perumahan Klaster, Kawasan Industri, Gudang, Ruko & Restoran",
            ];
        }

        if ($resolvedZone === 'jabar_pantura_priangan') {
            return [
                'zone_title' => "Koridor Industri Pantura & Priangan Jawa Barat {$cityName}",
                'landmarks' => ['Kawasan Industri & Perumahan', 'Pusat Niaga & Ruko Kota', 'Sentra Kuliner & Hotel', 'Akses Jalan Arteri & Tol'],
                'problem_desc' => "Saluran pipa dapur dan kamar mandi di {$loc} sering mengalami penumpukan lemak masakan membeku, endapan lumpur bak kontrol saat hujan deras, dan sumbatan benda padat pada kloset.",
                'problem_detail' => "Penanganan mekanis sejak dini mencegah pipa PVC pecah dan luapan air kotor ke dalam ruangan.",
                'dispatch_desc' => "Teknisi posko siaga {$cityName} bergerak melalui akses jalan arteri dan tol terdekat, meluncur secepatnya setelah konfirmasi WA.",
                'dispatch_detail' => "Membawa unit mesin rooter spiral baja lengkap dan kamera inspeksi untuk diagnosa akurat di lokasi.",
                'solution_desc' => "Mata pemotong spiral baja menghancurkan lemak dan endapan langsung dari lubang saluran tanpa membongkar keramik lantai.",
                'solution_detail' => "Setiap pengerjaan tuntas dilengkapi uji aliran penuh dan nota garansi resmi 30 hari.",
                'dominant_buildings' => "Perumahan Klaster, Rumah Tinggal, Ruko Kuliner, Hotel & Pabrik",
            ];
        }

        if ($resolvedZone === 'medan_mebidangro') {
            return [
                'zone_title' => "Koridor Metropolitan Mebidangro & Sentra Kuliner {$cityName}",
                'landmarks' => ['Sentra Ruko Kuliner & Niaga', 'Koridor Ring Road & Tol Belmera', 'Klaster Perumahan & Townhouse', 'Kawasan Industri & Pergudangan'],
                'problem_desc' => "Saluran dapur dan bak kontrol di {$loc} sering tersumbat lemak masakan bersantan yang membatu di dalam pipa serta endapan lumpur saat hujan deras atau rob pesisir.",
                'problem_detail' => "Penanganan mekanis sejak awal mencegah luapan air got ke ruang usaha dan menghindari kerusakan lem pipa PVC akibat soda api.",
                'dispatch_desc' => "Teknisi posko armada Medan & Mebidangro bergerak melalui Ring Road, Tol Belmera, Tol Medan-Binjai, dan Tol Kualanamu, meluncur secepatnya.",
                'dispatch_detail' => "Dilengkapi unit spiral baja Ridgid K-50/K-6200, mata pemotong lemak, dan kamera endoskopi CCTV pipa.",
                'solution_desc' => "Kabel spiral baja lentur menembus belokan leher angsa dan pipa panjang rumah deret tanpa membongkar keramik lantai.",
                'solution_detail' => "Setiap pengerjaan diuji alir bersama dan dilengkapi nota garansi tertulis 30 hari (No Cure No Pay).",
                'dominant_buildings' => "Ruko Kuliner, Rumah Klaster, Restoran, Hotel & Gudang Industri",
            ];
        }

        if ($resolvedZone === 'sumut_regional') {
            return [
                'zone_title' => "Koridor Regional, Niaga & Pariwisata Sumatera Utara {$cityName}",
                'landmarks' => ['Pusat Niaga & Ruko Lintas Sumatera', 'Permukiman Residensial', 'Hotel, Vila & Sentra Kuliner', 'Akses Jalur Tol & Arteri Regional'],
                'problem_desc' => "Instalasi saluran di {$loc} kerap mengalami sumbatan lemak dapur rumah makan, pasir dan daun di talang hujan, serta endapan lumpur di bak kontrol luar.",
                'problem_detail' => "Tanpa bahan kimia korosif, struktur pipa PVC tetap aman dan tidak mudah bocor di sambungan.",
                'dispatch_desc' => "Koordinasi armada Sumatera Utara menjadwalkan keberangkatan teknisi secepatnya setelah konfirmasi titik lokasi via WhatsApp.",
                'dispatch_detail' => "Membawa perangkat spiral mekanis lengkap dan perlengkapan sanitasi kerja berstandar K3.",
                'solution_desc' => "Pengikisan kerak lemak dan penarikan sumbatan padat dilakukan langsung dari lubang saluran eksisting tanpa bobok lantai.",
                'solution_detail' => "Bergaransi resmi 30 hari kalender dengan prinsip No Cure No Pay.",
                'dominant_buildings' => "Rumah Tinggal, Ruko Niaga, Restoran, Hotel & Penginapan Wisata",
            ];
        }

        // 6. JABODETABEK DEFAULT (Jakarta, Depok, Tangerang, Bekasi, Bogor)
        $landmarks = ['Kawasan Klaster Perumahan', 'Townhouse & Hunian Vertikal', 'Sentra Ruko Kuliner & Kafe', 'Jalur Arteri Protokol', 'Kawasan Perkantoran & Bisnis'];

        return [
            'zone_title' => "Kawasan Metropolitan Sub-Urban & Sentra Residensial {$cityName}",
            'landmarks' => $landmarks,
            'problem_desc' => "Instalasi pipa PVC klaster perumahan dan townhouse di {$loc} memiliki banyak belokan elbow di bawah carport. Penumpukan minyak goreng masakan dan gumpalan rambut kamar mandi memperlambat aliran air hingga meluap.",
            'problem_detail' => "Banyak pemilik rumah mencoba menuangkan soda api yang justru membeku seperti batu semen dan merusak sambungan pipa PVC.",
            'dispatch_desc' => "Armada siaga posko {$cityName} tersebar di titik strategis, siap meluncur secepatnya ke rumah Anda setelah konfirmasi pesanan.",
            'dispatch_detail' => "Mobil operasional siap dengan unit cadangan spiral kabel panjang hingga jangkauan 30 meter.",
            'solution_desc' => "Spiral baja fleksibel Ridgid USA menembus leher angsa sifon dan lekukan 90 derajat tanpa membongkar keramik lantai atau membobok carport.",
            'solution_detail' => "Pembersihan menyeluruh disertai nota garansi resmi 30 hari kalender demi kenyamanan jangka panjang keluarga Anda.",
            'dominant_buildings' => "Rumah Klaster Modern, Townhouse, Ruko Komersial & Apartemen",
        ];
    }

    /**
     * Generate localized customer reviews tailored to the region's profile.
     *
     * @return array<int, array{
     *     customer_name: string,
     *     initials: string,
     *     avatar_bg: string,
     *     avatar_url: ?string,
     *     verified: bool,
     *     rating: int,
     *     time_ago: string,
     *     property_type: string,
     *     service_name: string,
     *     turnaround: string,
     *     location: string,
     *     comment: string
     * }>
     */
    public static function getLocalReviews(string $cityName, ?string $districtName = null, int $limit = 4): array
    {
        $cleanDistrict = self::normalizeDistrict($districtName);
        $cleanCity = self::normalizeCity(Str::slug($cityName), $cityName);
        $loc = $cleanDistrict ? "{$cleanDistrict}, {$cleanCity}" : $cleanCity;
        $zone = self::resolveZone(Str::slug($cleanCity));

        $seed = abs(crc32($loc));

        $namesPool = [
            ['Bpk. Hendra Wijaya', 'HW', 'bg-sky-700'],
            ['Ibu Ratna Susanti', 'RS', 'bg-emerald-700'],
            ['dr. Bambang Prasetyo', 'BP', 'bg-indigo-700'],
            ['Pak Haji Ridwan', 'HR', 'bg-slate-700'],
            ['Ibu Maya Kusuma', 'MK', 'bg-teal-700'],
            ['Ko Steven Halim', 'SH', 'bg-blue-700'],
            ['Ibu Linda Santoso', 'LS', 'bg-rose-700'],
            ['Bpk. Dian Pratama', 'DP', 'bg-cyan-700'],
        ];

        // Specific regional review storylines
        $reviewStorylines = match ($zone) {
            'semarang_pantura' => [
                [
                    'property_type' => 'Rumah Tinggal Residensial',
                    'service_name' => 'Pelancaran Pipa Wastafel Dapur & Lemak',
                    'turnaround' => 'Tuntas cepat tanpa bobok keramik',
                    'comment' => "Pipa pembuangan dapur di rumah saya di {$loc} tersumbat parah oleh gumpalan minyak beku dan endapan pasir halus. Sempat panggil tukang biasa tapi mau dibongkar keramiknya. Untung langsung kontak Drainusantara, teknisi datang sigap bawa mesin spiral Ridgid. Tanpa bongkar lantai, saluran langsung plong lancar!",
                ],
                [
                    'property_type' => 'Ruko Usaha & Toko',
                    'service_name' => 'Pembersihan Bak Kontrol & Pipa Utama',
                    'turnaround' => 'Tuntas cepat & pengerjaan bersih',
                    'comment' => "Bak kontrol saluran pembuangan ruko kami di {$loc} meluap karena endapan lumpur padat pasang rob dan sisa kotoran. Tim teknisi Drainusantara sangat profesional, bekerja dengan SOP higienis dan mesin spiral heavy-duty. Diberikan nota garansi fisik 30 hari.",
                ],
                [
                    'property_type' => 'Hunian Keluarga 2 Lantai',
                    'service_name' => 'Pelancaran Kloset & WC Meluap',
                    'turnaround' => 'Tuntas cepat, saluran kembali normal',
                    'comment' => "Kloset duduk lantai 1 tiba-tiba mampet dan airnya meluap saat disiram. Respon admin WhatsApp sigap sekali, teknisi meluncur cepat dengan perlengkapan lengkap. Pengerjaan cepat, rapi, dan tidak ada bau kimia yang menyengat sama sekali.",
                ],
                [
                    'property_type' => 'Rumah Tinggal',
                    'service_name' => 'Pelancaran Floor Drain Kamar Mandi',
                    'turnaround' => 'Tuntas cepat bebas genangan air',
                    'comment' => "Saluran pembuangan air kamar mandi mampet berhari-hari karena serat rambut dan kerak sabun tebal. Teknisi Drainusantara bersihkan sampai tuntas ke saluran luar. Komitmen No Cure No Pay terbukti nyata. Sangat direkomendasikan untuk warga {$cleanCity}!",
                ],
            ],
            'bandung_highland' => [
                [
                    'property_type' => 'Kafe & Resto Kuliner',
                    'service_name' => 'Kuras Grease Trap & Lemak Beku',
                    'turnaround' => 'Tuntas cepat, dapur langsung operasional',
                    'comment' => "Suhu dingin di {$loc} bikin sisa lemak kuah dan minyak di dapur cepat mengeras seperti lilin batu di dalam pipa. Saluran cuci piring macet total pas jam makan siang. Teknisi Drainusantara gerak cepat dengan mesin rooter spiral elektrik, gumpalan lemak putih padat hancur semua. Pelayanan luar biasa!",
                ],
                [
                    'property_type' => 'Townhouse Residensial',
                    'service_name' => 'Pelancaran Wastafel Cuci Piring',
                    'turnaround' => 'Tuntas cepat & aman untuk pipa PVC',
                    'comment' => "Wastafel dapur tersumbat sudah seminggu, air kotor sampai naik ke bak cuci. Teknisi datang berseragam rapi, pakai cover sepatu, dan ramah menjelaskan penyebab mampetnya. Tanpa soda api yang bisa merusak sambungan pipa PVC, saluran kembali lancar plong.",
                ],
                [
                    'property_type' => 'Rumah Tinggal 2 Lantai',
                    'service_name' => 'Pelancaran Kloset Duduk Tersumbat',
                    'turnaround' => 'Tuntas cepat tanpa copot porselen kloset',
                    'comment' => "Kloset duduk anak tersumbat tisu tebal. Sangat khawatir kalau harus copot kloset porselen. Teknisi Drainusantara punya alat spiral khusus yang meliuk fleksibel menembus leher angsa porselen tanpa lecet sedikitpun. Mantap dan bergaransi resmi!",
                ],
                [
                    'property_type' => 'Villa & Rumah Lereng',
                    'service_name' => 'Pelancaran Talang Rooftop & Saluran Hujan',
                    'turnaround' => 'Tuntas cepat jangkauan pipa vertikal',
                    'comment' => "Talang air dak lantai atas mampet lumut dan daun kering saat hujan deras di Bandung. Teknisi bersedia naik dan membersihkan pipa vertikal hingga ke resapan bawah. Air hujan sekarang mengalir deras tanpa rembes ke plafon rumah lagi.",
                ],
            ],
            'bali_hospitality' => [
                [
                    'property_type' => 'Villa Privat & Resort',
                    'service_name' => 'Pelancaran Floor Drain Kamar Mandi',
                    'turnaround' => 'Tuntas cepat, senyap & steril',
                    'comment' => "Floor drain kamar mandi tamu villa di {$loc} tersumbat pasir pantai dan rambut. Teknisi Drainusantara sangat menghormati standar kenyamanan tamu: senyap, higienis, dan mengenakan sarung tangan serta cover sepatu. Saluran plong seketika!",
                ],
                [
                    'property_type' => 'Restoran & Bistro',
                    'service_name' => 'Pelancaran Grease Trap Dapur Resto',
                    'turnaround' => 'Tuntas cepat bebas bau menyengat',
                    'comment' => "Saluran grease trap dapur resto tersumbat minyak jenuh. Menggunakan mesin spiral mekanis berputar halus, sumbatan langsung bersih tanpa bau kimia yang bisa mengganggu tamu restoran. Sangat profesional untuk mitra hospitality.",
                ],
                [
                    'property_type' => 'Residensial Villa',
                    'service_name' => 'Pelancaran Kloset Duduk & Toilet',
                    'turnaround' => 'Tuntas cepat tanpa merusak lantai teraso',
                    'comment' => "Kloset villa meluap saat jadwal tamu check-in tinggal beberapa jam. Tim Drainusantara langsung meluncur cepat setelah dikonfirmasi via WA. Penanganan mekanis modern tanpa membongkar lantai batu alam atau teraso. Very recommended!",
                ],
                [
                    'property_type' => 'Properti Usaha',
                    'service_name' => 'Pembersihan Pipa Pembuangan Luar',
                    'turnaround' => 'Tuntas cepat tembus akar tanaman',
                    'comment' => "Pipa pembuangan luar halaman tersumbat jalinan akar tanaman hias. Ditembus menggunakan spiral baja bertenaga tinggi hingga akar hancur terdorong keluar. Diberikan nota garansi dan kwitansi resmi PT Jawa Jaya Rooter.",
                ],
            ],
            'lampung_commercial' => [
                [
                    'property_type' => 'Rumah Tinggal',
                    'service_name' => 'Pelancaran Wastafel Dapur & Lemak',
                    'turnaround' => 'Tuntas cepat, pipa kembali plong',
                    'comment' => "Pipa wastafel mampet parah karena campuran kerak air kapur dan sisa lemak masakan bersantan. Teknisi Drainusantara bersihkan sampai tuntas pakai mesin rotary spiral. Pipa plong seperti baru lagi, biaya transparan sesuai estimasi!",
                ],
                [
                    'property_type' => 'Ruko Usaha & Toko',
                    'service_name' => 'Pelancaran Kloset & WC Meluap',
                    'turnaround' => 'Tuntas cepat tanpa merusak keramik',
                    'comment' => "Kloset jongkok ruko meluap tidak mau surut saat jam operasional. Hubungi Drainusantara lewat WhatsApp langsung direspon cepat. Pengerjaan langsung beres tanpa ada lantai yang dibongkar. Teknisi sopan dan teliti.",
                ],
                [
                    'property_type' => 'Rumah Makan',
                    'service_name' => 'Pembersihan Pipa Pembuangan & Bak Kontrol',
                    'turnaround' => 'Tuntas cepat bebas residu lemak masakan',
                    'comment' => "Saluran air kotor rumah makan di {$loc} tersumbat gumpalan minyak. Teknisi bawa unit spiral panjang, kerak pipa terkikis bersih sampai ke bak penampungan luar. Garansi tertulis 30 hari bikin tenang.",
                ],
                [
                    'property_type' => 'Hunian Residensial',
                    'service_name' => 'Pelancaran Floor Drain Kamar Mandi',
                    'turnaround' => 'Tuntas cepat, air mandi langsung surut',
                    'comment' => "Kamar mandi utama sering banjir karena air tidak mau mengalir ke pipa pembuangan. Teknisi berhasil menarik gumpalan kotoran yang menyumbat. Sekarang mandi nyaman lagi tanpa genangan air got.",
                ],
            ],
            'yogyakarta_heritage' => [
                [
                    'property_type' => 'Rumah Kos Mahasiswa',
                    'service_name' => 'Pelancaran Floor Drain & Kloset',
                    'turnaround' => 'Tuntas cepat tanpa bongkar ubin',
                    'comment' => "Saluran kamar mandi kos di {$loc} mampet parah karena gumpalan rambut dan kerak sabun. Teknisi Drainusantara datang sigap pakai mesin spiral baja, tanpa bongkar keramik lantai air langsung mengalir lancar.",
                ],
                [
                    'property_type' => 'Kafe & Rumah Makan',
                    'service_name' => 'Pembersihan Grease Trap & Wastafel',
                    'turnaround' => 'Tuntas cepat sebelum jam buka',
                    'comment' => "Wastafel dapur kafe kami di {$loc} meluap akibat kerak minyak padat. Tim Drainusantara bekerja bersih, tanpa bau bahan kimia, dan langsung diberi nota garansi 30 hari.",
                ],
                [
                    'property_type' => 'Rumah Tinggal Heritage',
                    'service_name' => 'Pelancaran Pipa Utama & Bak Kontrol',
                    'turnaround' => 'Aman untuk tegel antik rumah lama',
                    'comment' => "Khawatir sekali kalau lantai tegel lama rumah kami di {$loc} harus dibobok. Syukurlah teknisi Drainusantara bisa menembus sumbatan bak kontrol lewat lubang saluran eksisting hingga tuntas.",
                ],
                [
                    'property_type' => 'Homestay Wisata',
                    'service_name' => 'Pelancaran Kloset Duduk Meluap',
                    'turnaround' => 'Pengerjaan rapi dan higienis',
                    'comment' => "Kloset kamar tamu tersumbat menjelang check-in. Respon admin WA sigap, teknisi langsung meluncur dan menuntaskan sumbatan tanpa mencopot porselen kloset.",
                ],
            ],
            'jatim_metropolitan' => [
                [
                    'property_type' => 'Rumah Klaster Modern',
                    'service_name' => 'Pelancaran Wastafel Dapur & Carport',
                    'turnaround' => 'Tuntas cepat tanpa bobok garasi',
                    'comment' => "Pipa cuci piring rumah di {$loc} mampet total sampai balik ke bak kontrol carport. Teknisi Drainusantara pakai mesin spiral Ridgid panjang, lemak padat langsung hancur keluar tanpa bongkar lantai.",
                ],
                [
                    'property_type' => 'Restoran & Kafe F&B',
                    'service_name' => 'Kuras Lemak & Jalur Grease Trap',
                    'turnaround' => 'Tuntas cepat, operasional lancar',
                    'comment' => "Saluran grease trap dapur usaha kami di {$loc} penuh kerak minyak beku. Pengerjaan rapi, bebas soda api, dan tersedia invoice resmi PT Jawa Jaya Rooter beserta garansi 30 hari.",
                ],
                [
                    'property_type' => 'Hunian 2 Lantai',
                    'service_name' => 'Pelancaran Kloset & Floor Drain',
                    'turnaround' => 'Pengerjaan bersih berstandar K3',
                    'comment' => "Floor drain kamar mandi atas dan kloset lantai bawah melambat bersamaan. Setelah ditangani spiral baja mekanis, debit aliran air kembali deras dan bergaransi tertulis.",
                ],
                [
                    'property_type' => 'Ruko & Gudang Usaha',
                    'service_name' => 'Pembersihan Bak Kontrol Utama',
                    'turnaround' => 'Tuntas cepat bebas genangan hujan',
                    'comment' => "Bak kontrol utama ruko kami di {$loc} penuh sedimen lumpur sehingga meluap saat hujan. Teknisi bersihkan tuntas dengan komitmen No Cure No Pay.",
                ],
            ],
            'solo_mataraman' => [
                [
                    'property_type' => 'Rumah Tinggal Keluarga',
                    'service_name' => 'Pelancaran Wastafel Dapur Berlemak',
                    'turnaround' => 'Tuntas cepat tanpa bongkar keramik',
                    'comment' => "Pipa dapur rumah kami di {$loc} tersumbat kerak lemak masakan bersantan dan kapur air tanah. Teknisi Drainusantara bersihkan dari lubang pipa pakai spiral baja hingga benar-benar plong.",
                ],
                [
                    'property_type' => 'Ruko & Rumah Makan',
                    'service_name' => 'Pelancaran Bak Kontrol & Pipa Utama',
                    'turnaround' => 'Tuntas cepat, nota garansi resmi',
                    'comment' => "Saluran buangan warung makan kami sempat macet total. Respon WA cepat, teknisi langsung meluncur dan menuntaskan sumbatan tanpa mengganggu lantai ruang makan.",
                ],
                [
                    'property_type' => 'Hunian & Rumah Kos',
                    'service_name' => 'Pelancaran Kloset & WC Mampet',
                    'turnaround' => 'Bersih, rapi & bebas bahan kimia',
                    'comment' => "Kloset rumah kos di {$loc} tersumbat tisu. Teknisi bekerja sangat higienis pakai APD dan sarung tangan, tanpa copot kloset aliran langsung normal kembali.",
                ],
                [
                    'property_type' => 'Rumah Tinggal',
                    'service_name' => 'Pelancaran Floor Drain Kamar Mandi',
                    'turnaround' => 'Air kamar mandi langsung surut',
                    'comment' => "Kamar mandi utama selalu menggenang dan bau got. Setelah ditarik gumpalan rambut dan kerak sabunnya pakai alat spiral, aliran langsung lancar jaya.",
                ],
            ],
            'banten_industri' => [
                [
                    'property_type' => 'Perumahan Klaster',
                    'service_name' => 'Pelancaran Pipa Dapur Bawah Carport',
                    'turnaround' => 'Tuntas cepat tanpa bongkar paving',
                    'comment' => "Jalur pipa dapur rumah klaster kami di {$loc} punya beberapa belokan siku di bawah carport. Kabel spiral baja Drainusantara berhasil menembus lemak padat tanpa bongkar ubin sedikit pun.",
                ],
                [
                    'property_type' => 'Kantor & Gudang Industri',
                    'service_name' => 'Pelancaran Bak Kontrol & Saluran 4 Inch',
                    'turnaround' => 'Tuntas cepat dengan mesin heavy-duty',
                    'comment' => "Saluran pembuangan pantry dan toilet gudang di {$loc} macet oleh endapan pasir dan lemak. Tim Drainusantara hadir membawa alat heavy-duty serta dokumen invoice resmi.",
                ],
                [
                    'property_type' => 'Ruko Kuliner',
                    'service_name' => 'Pembersihan Grease Trap & Wastafel',
                    'turnaround' => 'Tuntas cepat, garansi 30 hari',
                    'comment' => "Wastafel dapur ruko meluap saat jam ramai. Teknisi Drainusantara langsung meluncur setelah konfirmasi WA dan menuntaskan sumbatan lemak dengan cepat dan rapi.",
                ],
                [
                    'property_type' => 'Rumah Tinggal',
                    'service_name' => 'Pelancaran Kloset Duduk Tersumbat',
                    'turnaround' => 'Tanpa copot porselen kloset',
                    'comment' => "Kloset duduk tersumbat benda asing. Syukur tidak perlu dibongkar, teknisi berhasil mengeluarkan sumbatan secara mekanis dan bergaransi 30 hari.",
                ],
            ],
            'jabar_pantura_priangan' => [
                [
                    'property_type' => 'Perumahan Klaster',
                    'service_name' => 'Pelancaran Wastafel & Bak Kontrol',
                    'turnaround' => 'Tuntas cepat tanpa bongkar lantai',
                    'comment' => "Pipa pembuangan dapur di {$loc} tersumbat lemak dingin sampai air menggenang di teras belakang. Teknisi Drainusantara tuntas bersihkan pakai spiral rotary tanpa merusak keramik.",
                ],
                [
                    'property_type' => 'Restoran & Hotel Bisnis',
                    'service_name' => 'Pembersihan Grease Trap Komersial',
                    'turnaround' => 'Rapi, higienis & bergaransi',
                    'comment' => "Penanganan saluran lemak dapur usaha kami di {$loc} berjalan lancar dan bersih. Teknisi sopan, alat lengkap, dan jelas dengan jaminan No Cure No Pay.",
                ],
                [
                    'property_type' => 'Rumah Tinggal 2 Lantai',
                    'service_name' => 'Pelancaran Talang Air & Floor Drain',
                    'turnaround' => 'Aliran air kembali lancar penuh',
                    'comment' => "Talang atap dan floor drain rumah mampet saat musim hujan. Kabel spiral teknisi menjangkau pipa vertikal hingga bersih dari lumut dan endapan pasir.",
                ],
                [
                    'property_type' => 'Ruko Usaha',
                    'service_name' => 'Pelancaran Kloset & Saluran Toilet',
                    'turnaround' => 'Tuntas cepat & bebas bau',
                    'comment' => "Toilet ruko di {$loc} meluap dan sempat dicoba cairan kimia tapi gagal. Begitu ditangani mesin spiral Drainusantara, langsung plong dan diberi garansi tertulis 30 hari.",
                ],
            ],
            'medan_mebidangro' => [
                [
                    'property_type' => 'Ruko Kuliner & Rumah Makan',
                    'service_name' => 'Pembersihan Grease Trap & Pipa Lemak',
                    'turnaround' => 'Tuntas cepat tanpa bongkar lantai dapur',
                    'comment' => "Saluran cuci piring dan grease trap ruko kuliner kami di {$loc} mampet lemak santan tebal sampai meluap. Tim Drainusantara datang sigap pakai mesin spiral baja, kerak lemak hancur tuntas tanpa merusak keramik dapur.",
                ],
                [
                    'property_type' => 'Rumah Klaster & Townhouse',
                    'service_name' => 'Pelancaran Wastafel & Bak Kontrol Carport',
                    'turnaround' => 'Aliran langsung plong & bersih',
                    'comment' => "Pipa pembuangan dapur bawah carport di {$loc} tersumbat parah dan sempat mau dibongkar tukang biasa. Untung panggil Drainusantara, kabel spiralnya tembus sampai bak kontrol luar tanpa bobok lantai sama sekali.",
                ],
                [
                    'property_type' => 'Hunian Keluarga',
                    'service_name' => 'Pelancaran Kloset Duduk Meluap',
                    'turnaround' => 'Higienis, tanpa copot kloset',
                    'comment' => "Kloset kamar mandi lantai 1 mampet total karena tisu. Teknisi datang rapi pakai APD lengkap, kerjanya cepat dan higienis, selesai langsung diberi nota garansi resmi 30 hari.",
                ],
                [
                    'property_type' => 'Ruko & Perkantoran',
                    'service_name' => 'Pelancaran Floor Drain & Pipa Utama',
                    'turnaround' => 'Lancar tuntas, bebas bau got',
                    'comment' => "Floor drain kamar mandi dan saluran pembuangan ruko meluap tiap hujan deras di {$loc}. Setelah dispiral dan dicek alirannya oleh tim Drainusantara, air langsung surut deras dan komitmen No Cure No Pay sangat meyakinkan.",
                ],
            ],
            'sumut_regional' => [
                [
                    'property_type' => 'Rumah Tinggal',
                    'service_name' => 'Pelancaran Wastafel Dapur & Saluran Luar',
                    'turnaround' => 'Tuntas cepat tanpa bongkar keramik',
                    'comment' => "Saluran pembuangan dapur rumah di {$loc} macet total karena lemak masakan mengeras. Teknisi Drainusantara melancarkan pakai mesin spiral mekanis tanpa soda api dan tanpa merusak ubin rumah.",
                ],
                [
                    'property_type' => 'Hotel & Penginapan',
                    'service_name' => 'Pelancaran Floor Drain & Kloset Tamu',
                    'turnaround' => 'Rapi, senyap & bergaransi 30 hari',
                    'comment' => "Penanganan kamar mandi tamu yang mampet di {$loc} dilakukan sangat rapi dan bersih. Teknisi profesional, biaya jelas sebelum kerja, serta ada garansi tertulis 30 hari.",
                ],
                [
                    'property_type' => 'Ruko Usaha',
                    'service_name' => 'Pelancaran Bak Kontrol & Talang Air',
                    'turnaround' => 'Aliran hujan kembali lancar',
                    'comment' => "Talang air dan bak kontrol ruko mampet pasir dan daun saat musim hujan. Kabel spiral Drainusantara membersihkan sampai tuntas tanpa bongkar dinding.",
                ],
                [
                    'property_type' => 'Rumah Makan',
                    'service_name' => 'Kuras & Pelancaran Pipa Dapur Komersial',
                    'turnaround' => 'Dapur langsung normal beroperasi',
                    'comment' => "Saluran dapur rumah makan di {$loc} tersumbat minyak beku. Tim Drainusantara menuntaskan cepat dengan peralatan lengkap dan skema No Cure No Pay.",
                ],
            ],
            default => [
                [
                    'property_type' => 'Rumah Tinggal (Klaster)',
                    'service_name' => 'Pelancaran Wastafel Dapur & Jalur Carport',
                    'turnaround' => 'Tuntas cepat tanpa bobok lantai carport',
                    'comment' => "Pipa pembuangan wastafel dapur rumah kami di {$loc} mampet total, air kotor meluap dari bak kontrol di carport. Banyak belokan pipa siku di bawah semen, tapi kabel spiral fleksibel teknisi Drainusantara berhasil tembus dan hancurkan kerak lemak tebal tanpa merusak keramik carport!",
                ],
                [
                    'property_type' => 'Hunian 2 Lantai',
                    'service_name' => 'Pelancaran Kloset Duduk Meluap',
                    'turnaround' => 'Tuntas cepat, pengerjaan bersih & steril',
                    'comment' => "Kloset duduk lantai 2 tersumbat tisu dan pembalut. Teknisi langsung meluncur cepat setelah konfirmasi pesanan WhatsApp, bekerja pakai APD bersih dan pelindung sepatu. Kloset kembali lancar disiram tuntas tanpa ada porselen yang dicopot.",
                ],
                [
                    'property_type' => 'Ruko Komersial & Kantor',
                    'service_name' => 'Pelancaran Pipa Utama & Bak Kontrol',
                    'turnaround' => 'Tuntas cepat jangkauan mesin 25 meter',
                    'comment' => "Saluran pembuangan ruko 3 lantai kami macet di jalur utama. Teknisi menggunakan mesin Ridgid K-6200 daya putar torsi tinggi, kotoran endapan bertahun-tahun langsung hancur keluar tuntas. Ada nota garansi resmi 30 hari yang sangat meyakinkan.",
                ],
                [
                    'property_type' => 'Townhouse Residensial',
                    'service_name' => 'Pelancaran Floor Drain Kamar Mandi',
                    'turnaround' => 'Tuntas cepat bebas genangan busa sabun',
                    'comment' => "Air shower kamar mandi menggenang setinggi mata kaki karena gumpalan rambut dan kerak sabun tebal di pipa 2 inch. Teknisi bersihkan cepat dan rapi tanpa bau kimia menyengat. Komitmen No Cure No Pay sangat memuaskan!",
                ],
            ],
        };

        $timeAgos = ['3 hari lalu', '5 hari lalu', '1 minggu lalu', '2 minggu lalu'];

        $reviews = [];
        $totalPool = count($namesPool);

        for ($i = 0; $i < min($limit, count($reviewStorylines)); $i++) {
            $nameIdx = ($seed + $i * 2) % $totalPool;
            $story = $reviewStorylines[$i];

            $reviews[] = [
                'customer_name' => $namesPool[$nameIdx][0],
                'initials' => $namesPool[$nameIdx][1],
                'avatar_bg' => $namesPool[$nameIdx][2],
                'avatar_url' => null,
                'verified' => true,
                'rating' => 5,
                'time_ago' => $timeAgos[$i % count($timeAgos)],
                'property_type' => $story['property_type'],
                'service_name' => $story['service_name'],
                'turnaround' => $story['turnaround'],
                'location' => $loc,
                'comment' => $story['comment'],
            ];
        }

        return $reviews;
    }
}
