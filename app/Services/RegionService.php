<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Str;

class RegionService
{
    /**
     * Complete hierarchical data of provinces, cities, and districts.
     */
    public static function all(): array
    {
        return [
            'dki-jakarta' => [
                'name' => 'DKI Jakarta',
                'slug' => 'dki-jakarta',
                'type' => 'Provinsi',
                'description' => 'Layanan pembersihan pipa mampet tanpa bongkar keramik di seluruh wilayah Daerah Khusus Ibukota Jakarta dengan armada posko siaga 24 jam.',
                'cities' => [
                    'jakarta-timur' => [
                        'name' => 'Jakarta Timur',
                        'slug' => 'jakarta-timur',
                        'type' => 'Kota Administrasi',
                        'province_name' => 'DKI Jakarta',
                        'province_slug' => 'dki-jakarta',
                        'posko_address' => 'Posko Armada Siaga Jakarta Timur (Area Duren Sawit & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Ciracas',
                            'Duren Sawit',
                            'Cakung',
                            'Rawamangun',
                            'Jatinegara',
                            'Kramat Jati',
                            'Matraman',
                            'Pasar Rebo',
                            'Pulo Gadung',
                            'Cipayung',
                            'Makasar',
                        ],
                    ],
                    'jakarta-selatan' => [
                        'name' => 'Jakarta Selatan',
                        'slug' => 'jakarta-selatan',
                        'type' => 'Kota Administrasi',
                        'province_name' => 'DKI Jakarta',
                        'province_slug' => 'dki-jakarta',
                        'posko_address' => 'Posko Armada Siaga Jakarta Selatan (Area Tebet & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Tebet',
                            'Cilandak',
                            'Kebayoran Baru',
                            'Kebayoran Lama',
                            'Mampang Prapatan',
                            'Pancoran',
                            'Pasar Minggu',
                            'Pesanggrahan',
                            'Setiabudi',
                            'Jagakarsa',
                        ],
                    ],
                    'jakarta-barat' => [
                        'name' => 'Jakarta Barat',
                        'slug' => 'jakarta-barat',
                        'type' => 'Kota Administrasi',
                        'province_name' => 'DKI Jakarta',
                        'province_slug' => 'dki-jakarta',
                        'posko_address' => 'Posko Armada Siaga Jakarta Barat (Area Kebon Jeruk & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Kebon Jeruk',
                            'Puri Kembangan',
                            'Grogol Petamburan',
                            'Palmerah',
                            'Cengkareng',
                            'Kalideres',
                            'Tambora',
                            'Taman Sari',
                        ],
                    ],
                    'jakarta-utara' => [
                        'name' => 'Jakarta Utara',
                        'slug' => 'jakarta-utara',
                        'type' => 'Kota Administrasi',
                        'province_name' => 'DKI Jakarta',
                        'province_slug' => 'dki-jakarta',
                        'posko_address' => 'Posko Armada Siaga Jakarta Utara (Area Kelapa Gading & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Kelapa Gading',
                            'Pantai Indah Kapuk',
                            'Sunter',
                            'Pluit',
                            'Tanjung Priok',
                            'Penjaringan',
                            'Pademangan',
                            'Koja',
                            'Cilincing',
                        ],
                    ],
                    'jakarta-pusat' => [
                        'name' => 'Jakarta Pusat',
                        'slug' => 'jakarta-pusat',
                        'type' => 'Kota Administrasi',
                        'province_name' => 'DKI Jakarta',
                        'province_slug' => 'dki-jakarta',
                        'posko_address' => 'Posko Armada Siaga Jakarta Pusat (Area Kemayoran & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Kemayoran',
                            'Cempaka Putih',
                            'Menteng',
                            'Gambir',
                            'Sawah Besar',
                            'Senen',
                            'Tanah Abang',
                            'Johar Baru',
                        ],
                    ],
                ] + self::buildExpandedCities('DKI Jakarta', 'dki-jakarta', [
                    'kepulauan-seribu' => ['Kepulauan Seribu', 'Kabupaten Administrasi', 'Pulau Pramuka & Pulau Tidung', ['Kepulauan Seribu Utara', 'Kepulauan Seribu Selatan']],
                ]),
            ],
            'jawa-barat' => [
                'name' => 'Jawa Barat',
                'slug' => 'jawa-barat',
                'type' => 'Provinsi',
                'description' => 'Posko teknisi siaga pelancaran pipa mampet untuk hunian, ruko, dan kawasan industri di seluruh 27 kota dan kabupaten Jawa Barat dari Bodebek, Bandung Raya, Karawang, hingga Cirebon dan Priangan.',
                'cities' => [
                    'bogor' => [
                        'name' => 'Bogor',
                        'slug' => 'bogor',
                        'type' => 'Kota & Kabupaten',
                        'province_name' => 'Jawa Barat',
                        'province_slug' => 'jawa-barat',
                        'posko_address' => 'Posko Armada Siaga Bogor (Area Cibinong, Sentul & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Cibinong',
                            'Sentul City',
                            'Kota Bogor',
                            'Bogor Barat',
                            'Bogor Selatan',
                            'Bogor Tengah',
                            'Bogor Timur',
                            'Bogor Utara',
                            'Tanah Sareal',
                            'Bojonggede',
                            'Gunung Putri',
                            'Cileungsi',
                            'Sukaraja',
                            'Babakan Madang',
                        ],
                    ],
                    'depok-cinere' => [
                        'name' => 'Depok & Cinere',
                        'slug' => 'depok-cinere',
                        'type' => 'Kota',
                        'province_name' => 'Jawa Barat',
                        'province_slug' => 'jawa-barat',
                        'posko_address' => 'Posko Armada Siaga Depok & Cinere (Area Margonda & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Cinere',
                            'Margonda',
                            'Sawangan',
                            'Beji',
                            'Pancoran Mas',
                            'Sukmajaya',
                            'Cimanggis',
                            'Tapos',
                            'Bojongsari',
                            'Cilodong',
                            'Cipayung',
                            'Limo',
                        ],
                    ],
                    'bekasi-cikarang' => [
                        'name' => 'Bekasi & Cikarang',
                        'slug' => 'bekasi-cikarang',
                        'type' => 'Kota & Kabupaten',
                        'province_name' => 'Jawa Barat',
                        'province_slug' => 'jawa-barat',
                        'posko_address' => 'Posko Armada Siaga Bekasi & Cikarang',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Cikarang Selatan',
                            'Cikarang Utara',
                            'Bekasi Barat',
                            'Bekasi Timur',
                            'Bekasi Selatan',
                            'Bekasi Utara',
                            'Bantar Gebang',
                            'Jatiasih',
                            'Jatisampurna',
                            'Medan Satria',
                            'Mustikajaya',
                            'Pondok Gede',
                            'Pondok Melati',
                            'Rawalumbu',
                            'Tambun Selatan',
                            'Harapan Indah',
                            'Cibitung',
                        ],
                    ],
                    'bandung' => [
                        'name' => 'Kota Bandung',
                        'slug' => 'bandung',
                        'type' => 'Kota',
                        'province_name' => 'Jawa Barat',
                        'province_slug' => 'jawa-barat',
                        'posko_address' => 'Posko Armada Siaga Kota Bandung (Area Buahbatu, Dago & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Andir',
                            'Antapani',
                            'Arcamanik',
                            'Astanaanyar',
                            'Babakan Ciparay',
                            'Bandung Kidul',
                            'Bandung Kulon',
                            'Bandung Wetan',
                            'Batununggal',
                            'Bojongloa Kaler',
                            'Bojongloa Kidul',
                            'Buahbatu',
                            'Cibeunying Kaler',
                            'Cibeunying Kidul',
                            'Cibiru',
                            'Cicendo',
                            'Cidadap',
                            'Cinambo',
                            'Coblong',
                            'Dago',
                            'Gedebage',
                            'Kiaracondong',
                            'Lengkong',
                            'Mandalajati',
                            'Panyileukan',
                            'Rancasari',
                            'Regol',
                            'Sukajadi',
                            'Sukasari',
                            'Sumur Bandung',
                            'Ujungberung',
                        ],
                    ],
                    'kabupaten-bandung' => [
                        'name' => 'Kabupaten Bandung',
                        'slug' => 'kabupaten-bandung',
                        'type' => 'Kabupaten',
                        'province_name' => 'Jawa Barat',
                        'province_slug' => 'jawa-barat',
                        'posko_address' => 'Posko Armada Siaga Kabupaten Bandung (Area Soreang, Baleendah, Bojongsoang & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Arjasari',
                            'Baleendah',
                            'Banjaran',
                            'Bojongsoang',
                            'Cangkuang',
                            'Cicalengka',
                            'Cikancung',
                            'Cilengkrang',
                            'Cileunyi',
                            'Cimaung',
                            'Cimenyan',
                            'Ciparay',
                            'Ciwidey',
                            'Dayeuhkolot',
                            'Ibun',
                            'Katapang',
                            'Kertasari',
                            'Kutawaringin',
                            'Majalaya',
                            'Margaasih',
                            'Margahayu',
                            'Nagreg',
                            'Pacet',
                            'Pameungpeuk',
                            'Pangalengan',
                            'Paseh',
                            'Pasirjambu',
                            'Rancabali',
                            'Rancaekek',
                            'Solokanjeruk',
                            'Soreang',
                        ],
                    ],
                    'kota-cimahi' => [
                        'name' => 'Kota Cimahi',
                        'slug' => 'kota-cimahi',
                        'type' => 'Kota',
                        'province_name' => 'Jawa Barat',
                        'province_slug' => 'jawa-barat',
                        'posko_address' => 'Posko Armada Siaga Kota Cimahi (Area Cimahi Tengah & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Cimahi Selatan',
                            'Cimahi Tengah',
                            'Cimahi Utara',
                        ],
                    ],
                ] + self::buildExpandedCities('Jawa Barat', 'jawa-barat', [
                    'kabupaten-karawang' => ['Kabupaten Karawang', 'Kabupaten', 'Karawang Barat, Telukjambe & Cikampek', ['Karawang Barat', 'Karawang Timur', 'Telukjambe Timur', 'Klari', 'Cikampek']],
                    'cirebon' => ['Kota Cirebon', 'Kota', 'Kejaksan, Kesambi & Harjamukti', ['Kejaksan', 'Kesambi', 'Harjamukti', 'Lemahwungkuk']],
                    'kabupaten-bandung-barat' => ['Kabupaten Bandung Barat', 'Kabupaten', 'Lembang, Padalarang & Ngamprah', ['Lembang', 'Padalarang', 'Ngamprah', 'Parongpong', 'Batujajar']],
                    'kabupaten-bogor' => ['Kabupaten Bogor', 'Kabupaten', 'Citeureup, Parung & Ciawi', ['Citeureup', 'Parung', 'Ciawi', 'Cisarua']],
                    'kabupaten-bekasi' => ['Kabupaten Bekasi', 'Kabupaten', 'Babelan, Tarumajaya & Cikarang Pusat', ['Babelan', 'Tarumajaya', 'Cikarang Pusat', 'Cikarang Barat']],
                    'sukabumi' => ['Kota Sukabumi', 'Kota', 'Cikole & Warudoyong', ['Cikole', 'Warudoyong', 'Citamiang', 'Gunungpuyuh']],
                    'kabupaten-sukabumi' => ['Kabupaten Sukabumi', 'Kabupaten', 'Cibadak, Cisaat & Cicurug', ['Cibadak', 'Cisaat', 'Cicurug', 'Palabuhanratu']],
                    'kabupaten-cianjur' => ['Kabupaten Cianjur', 'Kabupaten', 'Cipanas, Karangtengah & Cilaku', ['Cipanas', 'Karangtengah', 'Cilaku', 'Warungkondang']],
                    'kabupaten-garut' => ['Kabupaten Garut', 'Kabupaten', 'Tarogong Kidul & Garut Kota', ['Tarogong Kidul', 'Tarogong Kaler', 'Garut Kota', 'Karangpawitan']],
                    'tasikmalaya' => ['Kota Tasikmalaya', 'Kota', 'Cihideung, Tawang & Cipedes', ['Cihideung', 'Tawang', 'Cipedes', 'Indihiang']],
                    'kabupaten-tasikmalaya' => ['Kabupaten Tasikmalaya', 'Kabupaten', 'Singaparna & Manonjaya', ['Singaparna', 'Manonjaya', 'Rajapolah', 'Cikatomas']],
                    'kabupaten-ciamis' => ['Kabupaten Ciamis', 'Kabupaten', 'Cikoneng, Cijeungjing & Kawali', ['Cikoneng', 'Cijeungjing', 'Kawali', 'Banjarsari']],
                    'kabupaten-pangandaran' => ['Kabupaten Pangandaran', 'Kabupaten', 'Parigi, Cijulang & Kalipucang', ['Parigi', 'Cijulang', 'Kalipucang']],
                    'banjar' => ['Kota Banjar', 'Kota', 'Pataruman & Purwaharja', ['Pataruman', 'Purwaharja', 'Langensari']],
                    'kabupaten-kuningan' => ['Kabupaten Kuningan', 'Kabupaten', 'Cigugur, Cilimus & Jalaksana', ['Cigugur', 'Cilimus', 'Jalaksana', 'Ciawigebang']],
                    'kabupaten-cirebon' => ['Kabupaten Cirebon', 'Kabupaten', 'Sumber, Kedawung & Palimanan', ['Sumber', 'Kedawung', 'Weru', 'Palimanan']],
                    'kabupaten-majalengka' => ['Kabupaten Majalengka', 'Kabupaten', 'Kadipaten, Jatiwangi & Kertajati', ['Kadipaten', 'Jatiwangi', 'Cigasong', 'Kertajati']],
                    'kabupaten-sumedang' => ['Kabupaten Sumedang', 'Kabupaten', 'Jatinangor & Sumedang Utara', ['Jatinangor', 'Sumedang Utara', 'Sumedang Selatan', 'Tanjungsari']],
                    'kabupaten-indramayu' => ['Kabupaten Indramayu', 'Kabupaten', 'Jatibarang & Karangampel', ['Jatibarang', 'Haurgeulis', 'Karangampel', 'Sindang']],
                    'kabupaten-subang' => ['Kabupaten Subang', 'Kabupaten', 'Pagaden, Kalijati & Pamanukan', ['Pagaden', 'Kalijati', 'Pamanukan', 'Ciasem']],
                    'kabupaten-purwakarta' => ['Kabupaten Purwakarta', 'Kabupaten', 'Jatiluhur, Babakancikao & Bungursari', ['Jatiluhur', 'Babakancikao', 'Bungursari', 'Campaka']],
                ]),
            ],
            'banten' => [
                'name' => 'Banten',
                'slug' => 'banten',
                'type' => 'Provinsi',
                'description' => 'Layanan cepat teknisi saluran pipa mampet untuk perumahan, klaster modern, ruko, dan kawasan industri di seluruh 8 kota dan kabupaten Provinsi Banten dari Tangerang Raya hingga Serang, Cilegon, dan Pandeglang.',
                'cities' => [
                    'tangerang-kota' => [
                        'name' => 'Tangerang Kota',
                        'slug' => 'tangerang-kota',
                        'type' => 'Kota',
                        'province_name' => 'Banten',
                        'province_slug' => 'banten',
                        'posko_address' => 'Posko Armada Siaga Tangerang Kota (Area Cipondoh & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Cipondoh',
                            'Karawaci',
                            'Ciledug',
                            'Tangerang',
                            'Batuceper',
                            'Benda',
                            'Pinang',
                            'Cibodas',
                            'Larangan',
                            'Jatiuwung',
                            'Karang Tengah',
                            'Neglasari',
                            'Periuk',
                        ],
                    ],
                    'tangerang-selatan' => [
                        'name' => 'Tangerang Selatan',
                        'slug' => 'tangerang-selatan',
                        'type' => 'Kota',
                        'province_name' => 'Banten',
                        'province_slug' => 'banten',
                        'posko_address' => 'Posko Armada Siaga Tangerang Selatan (Area BSD & Bintaro)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Serpong',
                            'BSD City',
                            'Bintaro',
                            'Pondok Aren',
                            'Pamulang',
                            'Ciputat',
                            'Setu',
                        ],
                    ],
                ] + self::buildExpandedCities('Banten', 'banten', [
                    'kabupaten-tangerang' => ['Kabupaten Tangerang', 'Kabupaten', 'Kelapa Dua, Cikupa & Balaraja', ['Kelapa Dua', 'Cikupa', 'Curug', 'Pasar Kemis', 'Balaraja']],
                    'serang' => ['Kota Serang', 'Kota', 'Cipocok Jaya, Taktakan & Kasemen', ['Cipocok Jaya', 'Taktakan', 'Kasemen', 'Walantaka']],
                    'cilegon' => ['Kota Cilegon', 'Kota', 'Cibeber, Citangkil & Jombang', ['Cibeber', 'Citangkil', 'Jombang', 'Purwakarta']],
                    'kabupaten-serang' => ['Kabupaten Serang', 'Kabupaten', 'Ciruas, Kramatwatu & Cikande', ['Ciruas', 'Kramatwatu', 'Anyar', 'Cikande']],
                    'kabupaten-lebak' => ['Kabupaten Lebak', 'Kabupaten', 'Rangkasbitung, Cibadak & Maja', ['Rangkasbitung', 'Cibadak', 'Maja', 'Warunggunung']],
                    'kabupaten-pandeglang' => ['Kabupaten Pandeglang', 'Kabupaten', 'Karangtanjung, Majasari & Labuan', ['Karangtanjung', 'Majasari', 'Labuan', 'Menes']],
                ]),
            ],
            'jawa-tengah' => [
                'name' => 'Jawa Tengah',
                'slug' => 'jawa-tengah',
                'type' => 'Provinsi',
                'description' => 'Hub operasional Jawa Tengah melayani seluruh 35 kota dan kabupaten dari Semarang Raya, Solo Raya, Magelang, Banyumas, Kudus, hingga koridor Pantura Tegal-Pekalongan tanpa bongkar keramik.',
                'cities' => [
                    'semarang' => [
                        'name' => 'Kota Semarang',
                        'slug' => 'semarang',
                        'type' => 'Kota',
                        'province_name' => 'Jawa Tengah',
                        'province_slug' => 'jawa-tengah',
                        'posko_address' => 'Posko Armada Siaga Kota Semarang (Area Candisari, Simpang Lima & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Banyumanik',
                            'Candisari',
                            'Gajahmungkur',
                            'Gayamsari',
                            'Genuk',
                            'Gunungpati',
                            'Mijen',
                            'Ngaliyan',
                            'Pedurungan',
                            'Semarang Barat',
                            'Semarang Selatan',
                            'Semarang Tengah',
                            'Semarang Timur',
                            'Semarang Utara',
                            'Simpang Lima',
                            'Tembalang',
                            'Tugu',
                        ],
                    ],
                    'kabupaten-semarang' => [
                        'name' => 'Kabupaten Semarang',
                        'slug' => 'kabupaten-semarang',
                        'type' => 'Kabupaten',
                        'province_name' => 'Jawa Tengah',
                        'province_slug' => 'jawa-tengah',
                        'posko_address' => 'Posko Armada Siaga Kabupaten Semarang (Area Ungaran, Bawen, Ambarawa & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Ambarawa',
                            'Bancak',
                            'Bandungan',
                            'Banyubiru',
                            'Bawen',
                            'Bergas',
                            'Bringin',
                            'Getasan',
                            'Jambu',
                            'Kaliwungu',
                            'Pabelan',
                            'Pringapus',
                            'Sumowono',
                            'Suruh',
                            'Susukan',
                            'Tengaran',
                            'Tuntang',
                            'Ungaran Barat',
                            'Ungaran Timur',
                        ],
                    ],
                    'demak' => [
                        'name' => 'Kabupaten Demak',
                        'slug' => 'demak',
                        'type' => 'Kabupaten',
                        'province_name' => 'Jawa Tengah',
                        'province_slug' => 'jawa-tengah',
                        'posko_address' => 'Posko Armada Siaga Demak (Area Mranggen, Sayung, Demak Kota & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Bonang',
                            'Demak',
                            'Dempet',
                            'Gajah',
                            'Guntur',
                            'Karang Tengah',
                            'Karanganyar',
                            'Karangawen',
                            'Kebonagung',
                            'Mijen',
                            'Mranggen',
                            'Sayung',
                            'Wedung',
                            'Wonosalam',
                        ],
                    ],
                ] + self::buildExpandedCities('Jawa Tengah', 'jawa-tengah', [
                    'surakarta' => ['Kota Surakarta (Solo)', 'Kota', 'Laweyan, Jebres & Banjarsari', ['Laweyan', 'Serengan', 'Pasar Kliwon', 'Jebres', 'Banjarsari']],
                    'magelang' => ['Kota Magelang', 'Kota', 'Magelang Tengah, Utara & Selatan', ['Magelang Selatan', 'Magelang Tengah', 'Magelang Utara']],
                    'kabupaten-banyumas' => ['Kabupaten Banyumas', 'Kabupaten', 'Purwokerto & Sokaraja', ['Purwokerto Timur', 'Purwokerto Barat', 'Purwokerto Selatan', 'Purwokerto Utara', 'Sokaraja']],
                    'kabupaten-kudus' => ['Kabupaten Kudus', 'Kabupaten', 'Jati, Bae & Jekulo', ['Jati', 'Bae', 'Mejobo', 'Jekulo']],
                    'tegal' => ['Kota Tegal', 'Kota', 'Tegal Barat, Timur & Margadana', ['Tegal Barat', 'Tegal Timur', 'Tegal Selatan', 'Margadana']],
                    'pekalongan' => ['Kota Pekalongan', 'Kota', 'Pekalongan Barat, Timur & Utara', ['Pekalongan Barat', 'Pekalongan Timur', 'Pekalongan Selatan', 'Pekalongan Utara']],
                    'salatiga' => ['Kota Salatiga', 'Kota', 'Sidomukti, Sidorejo & Tingkir', ['Argomulyo', 'Sidomukti', 'Sidorejo', 'Tingkir']],
                    'kabupaten-cilacap' => ['Kabupaten Cilacap', 'Kabupaten', 'Cilacap Tengah, Selatan & Kroya', ['Cilacap Selatan', 'Cilacap Tengah', 'Cilacap Utara', 'Kroya']],
                    'kabupaten-purbalingga' => ['Kabupaten Purbalingga', 'Kabupaten', 'Kalimanah, Padamara & Bobotsari', ['Kalimanah', 'Padamara', 'Bobotsari']],
                    'kabupaten-banjarnegara' => ['Kabupaten Banjarnegara', 'Kabupaten', 'Bawang, Klampok & Mandiraja', ['Bawang', 'Purwareja Klampok', 'Mandiraja']],
                    'kabupaten-kebumen' => ['Kabupaten Kebumen', 'Kabupaten', 'Gombong, Pejagoan & Prembun', ['Gombong', 'Pejagoan', 'Prembun']],
                    'kabupaten-purworejo' => ['Kabupaten Purworejo', 'Kabupaten', 'Kutoarjo, Bayan & Loano', ['Kutoarjo', 'Bayan', 'Loano']],
                    'kabupaten-wonosobo' => ['Kabupaten Wonosobo', 'Kabupaten', 'Selomerto, Kertek & Garung', ['Selomerto', 'Kertek', 'Garung']],
                    'kabupaten-magelang' => ['Kabupaten Magelang', 'Kabupaten', 'Mungkid, Mertoyudan & Muntilan', ['Mungkid', 'Mertoyudan', 'Muntilan', 'Borobudur']],
                    'kabupaten-boyolali' => ['Kabupaten Boyolali', 'Kabupaten', 'Mojosongo, Ampel & Ngemplak', ['Mojosongo', 'Ampel', 'Ngemplak']],
                    'kabupaten-klaten' => ['Kabupaten Klaten', 'Kabupaten', 'Klaten Tengah, Utara & Delanggu', ['Klaten Tengah', 'Klaten Utara', 'Klaten Selatan', 'Delanggu']],
                    'kabupaten-sukoharjo' => ['Kabupaten Sukoharjo', 'Kabupaten', 'Kartasura, Grogol & Solo Baru', ['Kartasura', 'Grogol', 'Baki', 'Mojolaban']],
                    'kabupaten-wonogiri' => ['Kabupaten Wonogiri', 'Kabupaten', 'Selogiri, Ngadirojo & Pracimantoro', ['Selogiri', 'Ngadirojo', 'Pracimantoro']],
                    'kabupaten-karanganyar' => ['Kabupaten Karanganyar', 'Kabupaten', 'Colomadu, Jaten & Palur', ['Colomadu', 'Jaten', 'Palur', 'Tawangmangu']],
                    'kabupaten-sragen' => ['Kabupaten Sragen', 'Kabupaten', 'Karangmalang, Masaran & Gemolong', ['Karangmalang', 'Masaran', 'Gemolong']],
                    'kabupaten-grobogan' => ['Kabupaten Grobogan', 'Kabupaten', 'Purwodadi, Gubug & Wirosari', ['Purwodadi', 'Gubug', 'Wirosari']],
                    'kabupaten-blora' => ['Kabupaten Blora', 'Kabupaten', 'Cepu, Jepon & Randublatung', ['Cepu', 'Jepon', 'Randublatung']],
                    'kabupaten-rembang' => ['Kabupaten Rembang', 'Kabupaten', 'Lasem, Kragan & Sulang', ['Lasem', 'Kragan', 'Sulang']],
                    'kabupaten-pati' => ['Kabupaten Pati', 'Kabupaten', 'Margorejo, Juwana & Tayu', ['Margorejo', 'Juwana', 'Tayu', 'Wedarijaksa']],
                    'kabupaten-jepara' => ['Kabupaten Jepara', 'Kabupaten', 'Tahunan, Pecangaan & Mayong', ['Tahunan', 'Pecangaan', 'Mayong', 'Bangsri']],
                    'kabupaten-temanggung' => ['Kabupaten Temanggung', 'Kabupaten', 'Parakan, Kranggan & Pringsurat', ['Parakan', 'Kranggan', 'Pringsurat']],
                    'kabupaten-kendal' => ['Kabupaten Kendal', 'Kabupaten', 'Weleri, Boja & Kaliwungu Selatan', ['Kaliwungu Selatan', 'Weleri', 'Boja', 'Brangsong']],
                    'kabupaten-batang' => ['Kabupaten Batang', 'Kabupaten', 'Subah, Limpung & Gringsing', ['Subah', 'Limpung', 'Gringsing']],
                    'kabupaten-pekalongan' => ['Kabupaten Pekalongan', 'Kabupaten', 'Kajen, Kedungwuni & Wiradesa', ['Kajen', 'Kedungwuni', 'Wiradesa']],
                    'kabupaten-pemalang' => ['Kabupaten Pemalang', 'Kabupaten', 'Comal, Taman & Petarukan', ['Comal', 'Taman', 'Petarukan']],
                    'kabupaten-tegal' => ['Kabupaten Tegal', 'Kabupaten', 'Slawi, Adiwerna & Talang', ['Slawi', 'Adiwerna', 'Talang', 'Dukuhturi']],
                    'kabupaten-brebes' => ['Kabupaten Brebes', 'Kabupaten', 'Bumiayu, Wanasari & Bulakamba', ['Bumiayu', 'Tanjung', 'Wanasari', 'Bulakamba']],
                ]),
            ],
            'di-yogyakarta' => [
                'name' => 'D.I. Yogyakarta',
                'slug' => 'di-yogyakarta',
                'type' => 'Provinsi',
                'description' => 'Armada teknisi siaga 24 jam melayani seluruh 5 kota dan kabupaten Daerah Istimewa Yogyakarta untuk hunian, rumah kos mahasiswa, hotel, kafe, dan properti heritage tanpa bongkar lantai.',
                'cities' => self::buildExpandedCities('D.I. Yogyakarta', 'di-yogyakarta', [
                    'yogyakarta' => ['Kota Yogyakarta', 'Kota', 'Gondokusuman, Umbulharjo & Malioboro', ['Danurejan', 'Gedongtengen', 'Gondokusuman', 'Gondomanan', 'Jetis', 'Kotagede', 'Kraton', 'Mantrijeron', 'Mergangsan', 'Ngampilan', 'Pakualaman', 'Tegalrejo', 'Umbulharjo', 'Wirobrajan']],
                    'kabupaten-sleman' => ['Kabupaten Sleman', 'Kabupaten', 'Depok, Mlati & Ngaglik', ['Depok', 'Mlati', 'Ngaglik', 'Kalasan', 'Gamping', 'Godean', 'Berbah', 'Ngemplak', 'Sleman', 'Pakem']],
                    'kabupaten-bantul' => ['Kabupaten Bantul', 'Kabupaten', 'Kasihan, Sewon & Banguntapan', ['Kasihan', 'Sewon', 'Banguntapan', 'Sedayu', 'Piyungan', 'Bantul', 'Pleret', 'Jetis', 'Pajangan', 'Imogiri']],
                    'kabupaten-kulon-progo' => ['Kabupaten Kulon Progo', 'Kabupaten', 'Wates, Sentolo & Temon', ['Wates', 'Sentolo', 'Temon']],
                    'kabupaten-gunungkidul' => ['Kabupaten Gunungkidul', 'Kabupaten', 'Wonosari, Playen & Karangmojo', ['Wonosari', 'Playen', 'Karangmojo']],
                ]),
            ],
            'jawa-timur' => [
                'name' => 'Jawa Timur',
                'slug' => 'jawa-timur',
                'type' => 'Provinsi',
                'description' => 'Jaringan armada siaga Provinsi Jawa Timur mencakup seluruh 38 kota dan kabupaten dari Gerbangkertosusila (Surabaya, Sidoarjo, Gresik), Malang Raya, Mataraman, Tapal Kuda hingga Banyuwangi dan Madura.',
                'cities' => self::buildExpandedCities('Jawa Timur', 'jawa-timur', [
                    'surabaya' => ['Kota Surabaya', 'Kota', 'Gubeng, Wonokromo & Rungkut', ['Asemrowo', 'Benowo', 'Bubutan', 'Bulak', 'Dukuh Pakis', 'Gayungan', 'Genteng', 'Gubeng', 'Gunung Anyar', 'Jambangan', 'Karangpilang', 'Kenjeran', 'Krembangan', 'Lakarsantri', 'Mulyorejo', 'Pabean Cantikan', 'Pakal', 'Rungkut', 'Sambikerep', 'Sawahan', 'Semampir', 'Simokerto', 'Sukolilo', 'Sukomanunggal', 'Tambaksari', 'Tandes', 'Tegalsari', 'Tenggilis Mejoyo', 'Wiyung', 'Wonocolo', 'Wonokromo']],
                    'kabupaten-sidoarjo' => ['Kabupaten Sidoarjo', 'Kabupaten', 'Waru, Taman & Buduran', ['Waru', 'Taman', 'Buduran', 'Candi', 'Krian', 'Sidoarjo', 'Gedangan', 'Sedati', 'Sukodono', 'Tanggulangin']],
                    'kabupaten-gresik' => ['Kabupaten Gresik', 'Kabupaten', 'Kebomas, Manyar & Driyorejo', ['Kebomas', 'Manyar', 'Driyorejo', 'Menganti']],
                    'malang' => ['Kota Malang', 'Kota', 'Klojen, Lowokwaru & Blimbing', ['Klojen', 'Lowokwaru', 'Blimbing', 'Sukun', 'Kedungkandang']],
                    'batu' => ['Kota Batu', 'Kota', 'Bumiaji, Junrejo & Sisir', ['Bumiaji', 'Junrejo', 'Sisir']],
                    'kabupaten-malang' => ['Kabupaten Malang', 'Kabupaten', 'Kepanjen, Singosari & Lawang', ['Kepanjen', 'Singosari', 'Lawang', 'Karangploso']],
                    'kediri' => ['Kota Kediri', 'Kota', 'Mojoroto, Pesantren & Kampung Dalem', ['Mojoroto', 'Pesantren', 'Kampung Dalem']],
                    'blitar' => ['Kota Blitar', 'Kota', 'Kepanjenkidul, Sananwetan & Sukorejo', ['Kepanjenkidul', 'Sananwetan', 'Sukorejo']],
                    'mojokerto' => ['Kota Mojokerto', 'Kota', 'Magersari, Prajuritkulon & Kranggan', ['Magersari', 'Prajuritkulon', 'Kranggan']],
                    'madiun' => ['Kota Madiun', 'Kota', 'Kartoharjo, Manguharjo & Taman', ['Kartoharjo', 'Manguharjo', 'Taman']],
                    'pasuruan' => ['Kota Pasuruan', 'Kota', 'Bugul Kidul, Gadingrejo & Panggungrejo', ['Bugul Kidul', 'Gadingrejo', 'Panggungrejo', 'Purworejo']],
                    'probolinggo' => ['Kota Probolinggo', 'Kota', 'Kademangan, Kanigaran & Mayangan', ['Kademangan', 'Kanigaran', 'Mayangan', 'Wonoasih']],
                    'kabupaten-pacitan' => ['Kabupaten Pacitan', 'Kabupaten', 'Punung, Arjosari & Pringkuku', ['Punung', 'Arjosari', 'Pringkuku']],
                    'kabupaten-ponorogo' => ['Kabupaten Ponorogo', 'Kabupaten', 'Babadan, Siman & Jenangan', ['Babadan', 'Siman', 'Jenangan']],
                    'kabupaten-trenggalek' => ['Kabupaten Trenggalek', 'Kabupaten', 'Pogalan, Durenan & Karangan', ['Pogalan', 'Durenan', 'Karangan']],
                    'kabupaten-tulungagung' => ['Kabupaten Tulungagung', 'Kabupaten', 'Kedungwaru, Boyolangu & Ngunut', ['Kedungwaru', 'Boyolangu', 'Ngunut', 'Kauman']],
                    'kabupaten-blitar' => ['Kabupaten Blitar', 'Kabupaten', 'Kanigoro, Wlingi & Garum', ['Kanigoro', 'Wlingi', 'Garum']],
                    'kabupaten-kediri' => ['Kabupaten Kediri', 'Kabupaten', 'Pare, Ngasem & Gampengrejo', ['Pare', 'Ngasem', 'Gampengrejo', 'Gurah']],
                    'kabupaten-lumajang' => ['Kabupaten Lumajang', 'Kabupaten', 'Sukodono, Senduro & Tempeh', ['Sukodono', 'Senduro', 'Tempeh']],
                    'kabupaten-jember' => ['Kabupaten Jember', 'Kabupaten', 'Kaliwates, Sumbersari & Patrang', ['Kaliwates', 'Sumbersari', 'Patrang', 'Rambipuji']],
                    'kabupaten-banyuwangi' => ['Kabupaten Banyuwangi', 'Kabupaten', 'Rogojampi, Genteng & Kalipuro', ['Rogojampi', 'Genteng', 'Kalipuro', 'Giri']],
                    'kabupaten-bondowoso' => ['Kabupaten Bondowoso', 'Kabupaten', 'Tenggarang, Maesan & Tamanan', ['Tenggarang', 'Maesan', 'Tamanan']],
                    'kabupaten-situbondo' => ['Kabupaten Situbondo', 'Kabupaten', 'Panji, Panarukan & Besuki', ['Panji', 'Panarukan', 'Besuki']],
                    'kabupaten-probolinggo' => ['Kabupaten Probolinggo', 'Kabupaten', 'Kraksaan, Paiton & Dringu', ['Kraksaan', 'Paiton', 'Dringu']],
                    'kabupaten-pasuruan' => ['Kabupaten Pasuruan', 'Kabupaten', 'Bangil, Pandaan & Gempol', ['Bangil', 'Pandaan', 'Gempol', 'Purwosari']],
                    'kabupaten-mojokerto' => ['Kabupaten Mojokerto', 'Kabupaten', 'Mojosari, Puri & Sooko', ['Mojosari', 'Puri', 'Sooko', 'Ngoro']],
                    'kabupaten-jombang' => ['Kabupaten Jombang', 'Kabupaten', 'Peterongan, Diwek & Mojoagung', ['Peterongan', 'Diwek', 'Mojoagung', 'Ploso']],
                    'kabupaten-nganjuk' => ['Kabupaten Nganjuk', 'Kabupaten', 'Kertosono, Baron & Tanjunganom', ['Kertosono', 'Baron', 'Tanjunganom']],
                    'kabupaten-madiun' => ['Kabupaten Madiun', 'Kabupaten', 'Mejayan, Caruban & Jiwan', ['Mejayan', 'Caruban', 'Jiwan']],
                    'kabupaten-magetan' => ['Kabupaten Magetan', 'Kabupaten', 'Maospati, Plaosan & Barat', ['Maospati', 'Plaosan', 'Barat']],
                    'kabupaten-ngawi' => ['Kabupaten Ngawi', 'Kabupaten', 'Paron, Geneng & Widodaren', ['Paron', 'Geneng', 'Widodaren']],
                    'kabupaten-bojonegoro' => ['Kabupaten Bojonegoro', 'Kabupaten', 'Kapas, Kalitidu & Padangan', ['Kapas', 'Kalitidu', 'Padangan']],
                    'kabupaten-tuban' => ['Kabupaten Tuban', 'Kabupaten', 'Semanding, Palang & Jenu', ['Semanding', 'Palang', 'Jenu']],
                    'kabupaten-lamongan' => ['Kabupaten Lamongan', 'Kabupaten', 'Babat, Deket & Paciran', ['Babat', 'Deket', 'Tikung', 'Paciran']],
                    'kabupaten-bangkalan' => ['Kabupaten Bangkalan', 'Kabupaten', 'Kamal, Burneh & Socah', ['Kamal', 'Burneh', 'Socah']],
                    'kabupaten-sampang' => ['Kabupaten Sampang', 'Kabupaten', 'Torjun, Camplong & Ketapang', ['Torjun', 'Camplong', 'Ketapang']],
                    'kabupaten-pamekasan' => ['Kabupaten Pamekasan', 'Kabupaten', 'Pademawu, Tlanakan & Proppo', ['Pademawu', 'Tlanakan', 'Proppo']],
                    'kabupaten-sumenep' => ['Kabupaten Sumenep', 'Kabupaten', 'Kalianget, Saronggi & Batuan', ['Kalianget', 'Saronggi', 'Batuan']],
                ]),
            ],
            'sumatera-utara' => [
                'name' => 'Sumatera Utara',
                'slug' => 'sumatera-utara',
                'type' => 'Provinsi',
                'description' => 'Hub ekspansi armada siaga Pulau Sumatera di Provinsi Sumatera Utara mencakup seluruh 33 kota dan kabupaten dari Kota Medan (21 kecamatan penuh), Mebidangro (Deli Serdang, Binjai, Karo), Pematangsiantar, Tebing Tinggi, kawasan Danau Toba hingga Kepulauan Nias tanpa bongkar keramik.',
                'cities' => self::buildExpandedCities('Sumatera Utara', 'sumatera-utara', [
                    'medan' => ['Kota Medan', 'Kota', 'Medan Petisah, Medan Johor, Ring Road & Belawan', [
                        'Medan Amplas', 'Medan Area', 'Medan Barat', 'Medan Baru', 'Medan Belawan',
                        'Medan Deli', 'Medan Denai', 'Medan Helvetia', 'Medan Johor', 'Medan Kota',
                        'Medan Labuhan', 'Medan Maimun', 'Medan Marelan', 'Medan Perjuangan', 'Medan Petisah',
                        'Medan Polonia', 'Medan Selayang', 'Medan Sunggal', 'Medan Tembung', 'Medan Timur',
                        'Medan Tuntungan',
                    ]],
                    'kabupaten-deli-serdang' => ['Kabupaten Deli Serdang', 'Kabupaten', 'Lubuk Pakam, Percut Sei Tuan & Tanjung Morawa', ['Lubuk Pakam', 'Percut Sei Tuan', 'Sunggal', 'Tanjung Morawa', 'Deli Tua', 'Patumbak', 'Hamparan Perak', 'Labuhan Deli', 'Batang Kuis', 'Beringin']],
                    'binjai' => ['Kota Binjai', 'Kota', 'Binjai Kota, Binjai Timur & Binjai Utara', ['Binjai Barat', 'Binjai Kota', 'Binjai Selatan', 'Binjai Timur', 'Binjai Utara']],
                    'pematangsiantar' => ['Kota Pematangsiantar', 'Kota', 'Siantar Barat, Siantar Timur & Siantar Martoba', ['Siantar Barat', 'Siantar Marihat', 'Siantar Marimbun', 'Siantar Martoba', 'Siantar Selatan', 'Siantar Sitalasari', 'Siantar Timur', 'Siantar Utara']],
                    'tebing-tinggi' => ['Kota Tebing Tinggi', 'Kota', 'Tebing Tinggi Kota, Padang Hilir & Rambutan', ['Bajenis', 'Padang Hilir', 'Padang Hulu', 'Rambutan', 'Tebing Tinggi Kota']],
                    'kabupaten-karo' => ['Kabupaten Karo', 'Kabupaten', 'Kabanjahe, Berastagi & Tigapanah', ['Kabanjahe', 'Berastagi', 'Tigapanah', 'Simpang Empat', 'Payung', 'Merek']],
                    'kabupaten-serdang-bedagai' => ['Kabupaten Serdang Bedagai', 'Kabupaten', 'Sei Rampah, Perbaungan & Pantai Cermin', ['Sei Rampah', 'Perbaungan', 'Teluk Mengkudu', 'Pantai Cermin', 'Tebing Syahbandar', 'Dolok Masihul']],
                    'kabupaten-langkat' => ['Kabupaten Langkat', 'Kabupaten', 'Stabat, Selesai & Tanjung Pura', ['Stabat', 'Selesai', 'Secanggang', 'Tanjung Pura', 'Pangkalan Brandan', 'Hinai']],
                    'tanjungbalai' => ['Kota Tanjungbalai', 'Kota', 'Datuk Bandar & Tanjungbalai Selatan', ['Datuk Bandar', 'Datuk Bandar Timur', 'Sei Tualang Raso', 'Tanjungbalai Selatan', 'Tanjungbalai Utara']],
                    'sibolga' => ['Kota Sibolga', 'Kota', 'Sibolga Kota & Sibolga Sambas', ['Sibolga Kota', 'Sibolga Sambas', 'Sibolga Selatan', 'Sibolga Utara']],
                    'padangsidimpuan' => ['Kota Padangsidimpuan', 'Kota', 'Padangsidimpuan Utara & Selatan', ['Padangsidimpuan Utara', 'Padangsidimpuan Selatan', 'Padangsidimpuan Tenggara', 'Padangsidimpuan Batunadua']],
                    'gunungsitoli' => ['Kota Gunungsitoli', 'Kota', 'Gunungsitoli Utara, Selatan & Idanoi', ['Gunungsitoli Idanoi', 'Gunungsitoli Selatan', 'Gunungsitoli Utara', 'Gunungsitoli Barat']],
                    'kabupaten-simalungun' => ['Kabupaten Simalungun', 'Kabupaten', 'Raya, Perdagangan & Parapat', ['Raya', 'Siantar', 'Girsang Sipangan Bolon', 'Perdagangan']],
                    'kabupaten-asahan' => ['Kabupaten Asahan', 'Kabupaten', 'Kisaran Barat, Kisaran Timur & Air Joman', ['Kisaran Barat', 'Kisaran Timur', 'Air Joman', 'Simpang Empat']],
                    'kabupaten-batu-bara' => ['Kabupaten Batu Bara', 'Kabupaten', 'Lima Puluh, Air Putih & Sei Suka', ['Lima Puluh', 'Air Putih', 'Sei Suka', 'Tanjung Tiram']],
                    'kabupaten-labuhanbatu' => ['Kabupaten Labuhanbatu', 'Kabupaten', 'Rantau Utara, Rantau Selatan & Bilah Hulu', ['Rantau Utara', 'Rantau Selatan', 'Bilah Barat', 'Bilah Hulu']],
                    'kabupaten-labuhanbatu-utara' => ['Kabupaten Labuhanbatu Utara', 'Kabupaten', 'Kualuh Hulu, Kualuh Selatan & Marbau', ['Kualuh Hulu', 'Kualuh Selatan', 'Aek Kuo', 'Marbau']],
                    'kabupaten-labuhanbatu-selatan' => ['Kabupaten Labuhanbatu Selatan', 'Kabupaten', 'Kotapinang, Torgamba & Kampung Rakyat', ['Kotapinang', 'Torgamba', 'Kampung Rakyat', 'Sungai Kanan']],
                    'kabupaten-dairi' => ['Kabupaten Dairi', 'Kabupaten', 'Sidikalang, Sitinjo & Parbuluan', ['Sidikalang', 'Sitinjo', 'Parbuluan', 'Silima Pungga-Pungga']],
                    'kabupaten-pakpak-bharat' => ['Kabupaten Pakpak Bharat', 'Kabupaten', 'Salak & Kerajaan', ['Salak', 'Kerajaan', 'Sitellu Tali Urang Jehe']],
                    'kabupaten-toba' => ['Kabupaten Toba', 'Kabupaten', 'Balige, Laguboti & Porsea', ['Balige', 'Laguboti', 'Porsea', 'Ajibata']],
                    'kabupaten-samosir' => ['Kabupaten Samosir', 'Kabupaten', 'Pangururan, Simanindo & Nainggolan', ['Pangururan', 'Simanindo', 'Nainggolan', 'Palipi']],
                    'kabupaten-tapanuli-utara' => ['Kabupaten Tapanuli Utara', 'Kabupaten', 'Tarutung, Siborongborong & Sipoholon', ['Tarutung', 'Siborongborong', 'Sipoholon', 'Siatas Barita']],
                    'kabupaten-humbang-hasundutan' => ['Kabupaten Humbang Hasundutan', 'Kabupaten', 'Doloksanggul & Lintongnihuta', ['Doloksanggul', 'Lintongnihuta', 'Pollung']],
                    'kabupaten-tapanuli-tengah' => ['Kabupaten Tapanuli Tengah', 'Kabupaten', 'Pandan, Pinangsori & Tukka', ['Pandan', 'Pinangsori', 'Tukka', 'Barus']],
                    'kabupaten-tapanuli-selatan' => ['Kabupaten Tapanuli Selatan', 'Kabupaten', 'Sipirok, Batang Toru & Angkola Timur', ['Sipirok', 'Batang Toru', 'Angkola Timur', 'Sayur Matinggi']],
                    'kabupaten-padang-lawas' => ['Kabupaten Padang Lawas', 'Kabupaten', 'Barumun & Sosa', ['Barumun', 'Sosa', 'Ulu Barumun']],
                    'kabupaten-padang-lawas-utara' => ['Kabupaten Padang Lawas Utara', 'Kabupaten', 'Padang Bolak & Portibi', ['Padang Bolak', 'Portibi', 'Halongonan']],
                    'kabupaten-mandailing-natal' => ['Kabupaten Mandailing Natal', 'Kabupaten', 'Panyabungan, Kotanopan & Siabu', ['Panyabungan', 'Kotanopan', 'Siabu', 'Natal']],
                    'kabupaten-nias' => ['Kabupaten Nias', 'Kabupaten', 'Gido, Hili Serangkai & Idanogawo', ['Gido', 'Hili Serangkai', 'Idanogawo']],
                    'kabupaten-nias-selatan' => ['Kabupaten Nias Selatan', 'Kabupaten', 'Teluk Dalam & Fanayama', ['Teluk Dalam', 'Fanayama', 'Amandraya']],
                    'kabupaten-nias-utara' => ['Kabupaten Nias Utara', 'Kabupaten', 'Lotu, Lahewa & Afulu', ['Lotu', 'Lahewa', 'Afulu']],
                    'kabupaten-nias-barat' => ['Kabupaten Nias Barat', 'Kabupaten', 'Lahomi, Sirombu & Mandrehe', ['Lahomi', 'Sirombu', 'Mandrehe']],
                ]),
            ],
            'lampung' => [
                'name' => 'Lampung',
                'slug' => 'lampung',
                'type' => 'Provinsi',
                'description' => 'Armada siaga pulau Sumatera berpusat di Bandar Lampung dengan peralatan spiral mekanis lengkap dan garansi 30 hari.',
                'cities' => [
                    'bandar-lampung' => [
                        'name' => 'Bandar Lampung',
                        'slug' => 'bandar-lampung',
                        'type' => 'Kota',
                        'province_name' => 'Lampung',
                        'province_slug' => 'lampung',
                        'posko_address' => 'Posko Armada Siaga Bandar Lampung (Area Kedaton & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Kedaton',
                            'Tanjung Karang Pusat',
                            'Tanjung Karang Timur',
                            'Way Halim',
                            'Teluk Betung',
                            'Sukarame',
                            'Rajabasa',
                            'Kemiling',
                        ],
                    ],
                ],
            ],
            'bali' => [
                'name' => 'Bali',
                'slug' => 'bali',
                'type' => 'Provinsi',
                'description' => 'Layanan pembersihan pipa saluran mampet tanpa bongkar di seluruh Provinsi Bali dengan armada posko siaga respon cepat untuk villa, restoran, hotel, dan hunian.',
                'cities' => [
                    'kota-denpasar' => [
                        'name' => 'Kota Denpasar',
                        'slug' => 'kota-denpasar',
                        'type' => 'Kota',
                        'province_name' => 'Bali',
                        'province_slug' => 'bali',
                        'posko_address' => 'Posko Armada Siaga Denpasar (Area Teuku Umar, Sanur & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Sanur',
                            'Denpasar Selatan',
                            'Denpasar Barat',
                            'Denpasar Timur',
                            'Denpasar Utara',
                        ],
                    ],
                    'kabupaten-badung' => [
                        'name' => 'Kabupaten Badung',
                        'slug' => 'kabupaten-badung',
                        'type' => 'Kabupaten',
                        'province_name' => 'Bali',
                        'province_slug' => 'bali',
                        'posko_address' => 'Posko Armada Siaga Badung Selatan (Kawasan Kuta, Sunset Road & Nusa Dua)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Kuta',
                            'Seminyak',
                            'Canggu',
                            'Jimbaran',
                            'Nusa Dua',
                            'Kuta Utara',
                            'Kuta Selatan',
                            'Mengwi',
                            'Abiansemal',
                        ],
                    ],
                    'kabupaten-gianyar' => [
                        'name' => 'Kabupaten Gianyar',
                        'slug' => 'kabupaten-gianyar',
                        'type' => 'Kabupaten',
                        'province_name' => 'Bali',
                        'province_slug' => 'bali',
                        'posko_address' => 'Posko Armada Siaga Gianyar (Area Ubud, Batubulan & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Ubud',
                            'Sukawati',
                            'Blahbatuh',
                            'Gianyar',
                            'Tegallalang',
                        ],
                    ],
                    'kabupaten-tabanan' => [
                        'name' => 'Kabupaten Tabanan',
                        'slug' => 'kabupaten-tabanan',
                        'type' => 'Kabupaten',
                        'province_name' => 'Bali',
                        'province_slug' => 'bali',
                        'posko_address' => 'Posko Armada Siaga Tabanan (Kediri, Kota Tabanan & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Tabanan',
                            'Kediri',
                            'Baturiti',
                            'Marga',
                        ],
                    ],
                    'kabupaten-buleleng' => [
                        'name' => 'Kabupaten Buleleng',
                        'slug' => 'kabupaten-buleleng',
                        'type' => 'Kabupaten',
                        'province_name' => 'Bali',
                        'province_slug' => 'bali',
                        'posko_address' => 'Posko Armada Siaga Bali Utara (Singaraja, Lovina & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Buleleng',
                            'Lovina',
                            'Seririt',
                        ],
                    ],
                    'kabupaten-bangli' => [
                        'name' => 'Kabupaten Bangli',
                        'slug' => 'kabupaten-bangli',
                        'type' => 'Kabupaten',
                        'province_name' => 'Bali',
                        'province_slug' => 'bali',
                        'posko_address' => 'Posko Armada Siaga Bangli (Pusat Kota Bangli & Kintamani)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Bangli',
                            'Kintamani',
                        ],
                    ],
                    'kabupaten-klungkung' => [
                        'name' => 'Kabupaten Klungkung',
                        'slug' => 'kabupaten-klungkung',
                        'type' => 'Kabupaten',
                        'province_name' => 'Bali',
                        'province_slug' => 'bali',
                        'posko_address' => 'Posko Siaga Klungkung (Semarapura & Sekitarnya)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Klungkung',
                            'Dawan',
                            'Nusa Penida',
                        ],
                    ],
                    'kabupaten-karangasem' => [
                        'name' => 'Kabupaten Karangasem',
                        'slug' => 'kabupaten-karangasem',
                        'type' => 'Kabupaten',
                        'province_name' => 'Bali',
                        'province_slug' => 'bali',
                        'posko_address' => 'Posko Armada Siaga Karangasem (Amlapura & Kawasan Pesisir Timur)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Karangasem',
                            'Candidasa',
                            'Padangbai',
                        ],
                    ],
                    'kabupaten-jembrana' => [
                        'name' => 'Kabupaten Jembrana',
                        'slug' => 'kabupaten-jembrana',
                        'type' => 'Kabupaten',
                        'province_name' => 'Bali',
                        'province_slug' => 'bali',
                        'posko_address' => 'Posko Armada Siaga Jembrana (Negara & Jalur Gilimanuk)',
                        'phone' => config('app.whatsapp_number', '6285609009009'),
                        'eta_minutes' => 'Respon Cepat',
                        'districts' => [
                            'Negara',
                            'Gilimanuk',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Build standardized city entries for expanded Java regions without duplicating config keys.
     *
     * @param  array<string, array{0: string, 1: string, 2: string, 3: array<int, string>}>  $definitions
     * @return array<string, array<string, mixed>>
     */
    private static function buildExpandedCities(string $provinceName, string $provinceSlug, array $definitions): array
    {
        $phone = config('app.whatsapp_number', '6285609009009');
        $cities = [];

        foreach ($definitions as $slug => [$name, $type, $poskoArea, $districts]) {
            $cities[$slug] = [
                'name' => $name,
                'slug' => $slug,
                'type' => $type,
                'province_name' => $provinceName,
                'province_slug' => $provinceSlug,
                'posko_address' => "Posko Armada Siaga {$name} (Area {$poskoArea} & Sekitarnya)",
                'phone' => $phone,
                'eta_minutes' => 'Respon Cepat',
                'districts' => $districts,
            ];
        }

        return $cities;
    }

    public static function districtType(array $city, string $district): string
    {
        $types = [
            'jakarta-timur' => ['rawamangun' => 'Kelurahan'],
            'jakarta-barat' => ['puri-kembangan' => 'Kawasan'],
            'jakarta-utara' => ['pantai-indah-kapuk' => 'Kawasan', 'sunter' => 'Kawasan', 'pluit' => 'Kelurahan'],
            'bogor' => ['sentul-city' => 'Kawasan', 'kota-bogor' => 'Kota'],
            'depok-cinere' => ['margonda' => 'Kawasan'],
            'bekasi-cikarang' => ['harapan-indah' => 'Kawasan'],
            'bandung' => ['dago' => 'Kelurahan'],
            'tangerang-selatan' => ['bsd-city' => 'Kawasan', 'bintaro' => 'Kawasan'],
            'semarang' => ['simpang-lima' => 'Kawasan'],
            'bandar-lampung' => ['teluk-betung' => 'Kawasan'],
        ];

        $slug = Str::slug($district);
        $known = collect($city['districts'] ?? [])->contains(fn (string $name) => Str::slug($name) === $slug);

        return $types[$city['slug'] ?? ''][$slug] ?? ($known ? 'Kecamatan' : 'Area');
    }

    /**
     * Find a province by slug.
     */
    public static function findProvince(string $slug): ?array
    {
        $all = self::all();
        $normalized = Str::slug($slug);
        return $all[$normalized] ?? null;
    }

    /**
     * Get a flattened list of all cities across all provinces.
     *
     * @return array<int, array{name: string, slug: string, province_name: string, province_slug: string}>
     */
    public static function allCities(): array
    {
        $cities = [];
        foreach (self::all() as $province) {
            foreach ($province['cities'] as $city) {
                $cities[] = [
                    'name' => $city['name'],
                    'slug' => $city['slug'],
                    'province_name' => $province['name'],
                    'province_slug' => $province['slug'],
                ];
            }
        }

        return $cities;
    }

    /**
     * Find a city by slug across all provinces.
     */
    public static function findCity(string $citySlug): ?array
    {
        $normalized = Str::slug($citySlug);
        $aliases = [
            'jaksel' => 'jakarta-selatan',
            'jaktim' => 'jakarta-timur',
            'jakbar' => 'jakarta-barat',
            'jakut' => 'jakarta-utara',
            'jakpus' => 'jakarta-pusat',
            'tangsel' => 'tangerang-selatan',
            'tangerang' => 'tangerang-kota',
            'depok' => 'depok-cinere',
            'bekasi' => 'bekasi-cikarang',
            'cikarang' => 'bekasi-cikarang',
            'kota-semarang' => 'semarang',
            'kota-bandung' => 'bandung',
            'kab-bandung' => 'kabupaten-bandung',
            'cimahi' => 'kota-cimahi',
            'kab-semarang' => 'kabupaten-semarang',
            'kabupaten-demak' => 'demak',
            'demak-kota' => 'demak',
            'kab-tangerang' => 'kabupaten-tangerang',
            'kab-bogor' => 'kabupaten-bogor',
            'kab-bekasi' => 'kabupaten-bekasi',
            'karawang' => 'kabupaten-karawang',
            'kota-cirebon' => 'cirebon',
            'bandung-barat' => 'kabupaten-bandung-barat',
            'kota-serang' => 'serang',
            'kota-cilegon' => 'cilegon',
            'solo' => 'surakarta',
            'kota-surakarta' => 'surakarta',
            'kota-magelang' => 'magelang',
            'purwokerto' => 'kabupaten-banyumas',
            'banyumas' => 'kabupaten-banyumas',
            'kudus' => 'kabupaten-kudus',
            'kota-tegal' => 'tegal',
            'kota-pekalongan' => 'pekalongan',
            'jogja' => 'yogyakarta',
            'jogjakarta' => 'yogyakarta',
            'kota-yogyakarta' => 'yogyakarta',
            'sleman' => 'kabupaten-sleman',
            'bantul' => 'kabupaten-bantul',
            'kota-surabaya' => 'surabaya',
            'sidoarjo' => 'kabupaten-sidoarjo',
            'gresik' => 'kabupaten-gresik',
            'kota-malang' => 'malang',
            'kota-batu' => 'batu',
            'kota-medan' => 'medan',
            'deli-serdang' => 'kabupaten-deli-serdang',
            'kota-binjai' => 'binjai',
            'siantar' => 'pematangsiantar',
            'kota-pematangsiantar' => 'pematangsiantar',
            'kota-tebing-tinggi' => 'tebing-tinggi',
            'karo' => 'kabupaten-karo',
            'serdang-bedagai' => 'kabupaten-serdang-bedagai',
            'langkat' => 'kabupaten-langkat',
            'toba' => 'kabupaten-toba',
            'samosir' => 'kabupaten-samosir',
            'asahan' => 'kabupaten-asahan',
            'simalungun' => 'kabupaten-simalungun',
            'kota-tanjungbalai' => 'tanjungbalai',
            'kota-sibolga' => 'sibolga',
            'kota-padangsidimpuan' => 'padangsidimpuan',
            'kota-gunungsitoli' => 'gunungsitoli',
        ];

        $targetSlug = $aliases[$normalized] ?? $normalized;

        foreach (self::all() as $province) {
            if (isset($province['cities'][$targetSlug])) {
                return $province['cities'][$targetSlug];
            }
        }

        return null;
    }

    /**
     * Resolve a city name or alias to its canonical city slug.
     */
    public static function resolveCitySlug(?string $city): ?string
    {
        if (! is_string($city) || trim($city) === '') {
            return null;
        }

        $cityData = self::findCity($city);

        return $cityData['slug'] ?? null;
    }

    /**
     * Check whether a city/district slug pair is one of the duplicate slugs forced to 301 to its city hub.
     */
    public static function isForcedCityRedirect(string $citySlug, string $districtSlug): bool
    {
        $forced = config('area_priority.forced_city_redirects', []);
        $normalizedCity = Str::slug($citySlug);
        $normalizedDistrict = Str::slug($districtSlug);

        return in_array($normalizedDistrict, $forced[$normalizedCity] ?? [], true);
    }

    /**
     * Check whether a city/district slug pair is in the 53 GSC/case-study recommended priority list.
     */
    public static function isRecommendedPriorityDistrict(string $citySlug, string $districtSlug): bool
    {
        $recommended = config('area_priority.recommended_priority_districts', []);
        $normalizedCity = Str::slug($citySlug);
        $normalizedDistrict = Str::slug($districtSlug);

        return in_array($normalizedDistrict, $recommended[$normalizedCity] ?? [], true);
    }

    /**
     * Check whether a city slug is in the tiered secondary launch list (city hub 200 OK; districts 301 unless promoted in DB).
     */
    public static function isTieredSecondaryCity(string $citySlug): bool
    {
        $secondary = config('area_priority.tiered_secondary_cities', []);

        return in_array(Str::slug($citySlug), $secondary, true);
    }

    /**
     * Determine whether a district page should render 200 OK & appear in sitemap.xml (true)
     * or consolidate via 301 redirect to its parent city hub (false).
     */
    public static function isIndexableDistrict(string $citySlug, string $districtSlug, ?\App\Models\CoverageArea $record = null): bool
    {
        if (self::isForcedCityRedirect($citySlug, $districtSlug)) {
            return false;
        }

        if ($record !== null && $record->is_priority === false) {
            return false;
        }

        if (self::isTieredSecondaryCity($citySlug)) {
            return $record !== null && $record->is_priority === true;
        }

        if ((bool) config('area_priority.prune_non_priority', false)) {
            return self::isRecommendedPriorityDistrict($citySlug, $districtSlug);
        }

        return true;
    }

    /**
     * Flatten searchable items for Alpine.js Quick Area Finder.
     * Orders: Provinces first, then Cities, then Districts.
     */
    public static function getSearchableItems(): array
    {
        $items = [];
        $nonPriorityMap = [];
        $promotedSecondaryMap = [];

        try {
            $districtFlags = \App\Models\CoverageArea::where('type', 'district')
                ->get(['city', 'district', 'is_priority']);

            foreach ($districtFlags as $row) {
                $cityData = self::findCity((string) $row->city);
                $cSlug = $cityData['slug'] ?? Str::slug((string) $row->city);
                $key = $cSlug . '|' . Str::slug((string) $row->district);
                if ($row->is_priority === false) {
                    $nonPriorityMap[$key] = true;
                } elseif ($row->is_priority === true && self::isTieredSecondaryCity($cSlug)) {
                    $promotedSecondaryMap[$key] = true;
                }
            }
        } catch (\Throwable) {
            // Graceful fallback during zero-DB renders
        }

        foreach (self::all() as $provSlug => $prov) {
            $items[] = [
                'type' => 'Provinsi',
                'badge' => 'PROVINSI',
                'name' => 'Provinsi ' . $prov['name'],
                'short_name' => $prov['name'],
                'subtitle' => count($prov['cities']) . ' Kota / Wilayah Siaga',
                'url' => route('area.province', ['province' => $provSlug]),
                'eta' => '24 JAM',
                'search' => strtolower('provinsi ' . $prov['name'] . ' ' . $prov['slug']),
            ];

            foreach ($prov['cities'] as $citySlug => $city) {
                $items[] = [
                    'type' => $city['type'],
                    'badge' => strtoupper($city['type']),
                    'name' => $city['name'],
                    'short_name' => $city['name'],
                    'subtitle' => $prov['name'] . ' &bull; ' . count($city['districts']) . ' Area Layanan',
                    'url' => route('area.city', ['city' => $citySlug]),
                    'eta' => 'Respon Cepat',
                    'search' => strtolower($city['name'] . ' ' . $citySlug),
                ];

                foreach ($city['districts'] as $district) {
                    $districtSlug = Str::slug($district);
                    $key = $citySlug . '|' . $districtSlug;
                    $isConsolidated = isset($nonPriorityMap[$key])
                        || (! isset($promotedSecondaryMap[$key]) && ! self::isIndexableDistrict($citySlug, $districtSlug));

                    $items[] = [
                        'type' => self::districtType($city, $district),
                        'badge' => strtoupper(self::districtType($city, $district)),
                        'name' => $district,
                        'short_name' => $district,
                        'subtitle' => $city['name'] . ', ' . $prov['name'],
                        'url' => $isConsolidated
                            ? route('area.city', ['city' => $citySlug])
                            : route('area.detail', ['city' => $citySlug, 'district' => $districtSlug]),
                        'eta' => 'Respon Cepat',
                        'search' => strtolower($district),
                    ];
                }
            }
        }

        return $items;
    }

    /**
     * Map province slug to official ISO 3166-2 Indonesian subdivision code.
     */
    public static function isoRegion(?string $provinceSlug): string
    {
        return match ($provinceSlug) {
            'dki-jakarta' => 'ID-JK',
            'jawa-barat' => 'ID-JB',
            'banten' => 'ID-BT',
            'jawa-tengah' => 'ID-JT',
            'di-yogyakarta' => 'ID-YO',
            'jawa-timur' => 'ID-JI',
            'sumatera-utara' => 'ID-SU',
            'lampung' => 'ID-LA',
            'bali' => 'ID-BA',
            default => 'ID',
        };
    }

    /**
     * Get official centroid geographic coordinates for a given city and optional district.
     * Always returns valid latitude and longitude for 100% Geo SEO coverage.
     *
     * @return array{lat: float, lng: float}
     */
    public static function centroid(string $citySlug, ?string $districtName = null): array
    {
        $cityCentroids = [
            'jakarta-timur' => ['lat' => -6.2250, 'lng' => 106.9004],
            'jakarta-selatan' => ['lat' => -6.2615, 'lng' => 106.8106],
            'jakarta-barat' => ['lat' => -6.1683, 'lng' => 106.7589],
            'jakarta-utara' => ['lat' => -6.1384, 'lng' => 106.8640],
            'jakarta-pusat' => ['lat' => -6.1865, 'lng' => 106.8341],
            'bogor' => ['lat' => -6.5971, 'lng' => 106.8060],
            'depok-cinere' => ['lat' => -6.4025, 'lng' => 106.7942],
            'bekasi-cikarang' => ['lat' => -6.2383, 'lng' => 106.9756],
            'bandung' => ['lat' => -6.9175, 'lng' => 107.6191],
            'kabupaten-bandung' => ['lat' => -7.0253, 'lng' => 107.5198],
            'kota-cimahi' => ['lat' => -6.8722, 'lng' => 107.5422],
            'tangerang-kota' => ['lat' => -6.1783, 'lng' => 106.6319],
            'tangerang-selatan' => ['lat' => -6.2887, 'lng' => 106.7179],
            'semarang' => ['lat' => -6.9667, 'lng' => 110.4167],
            'kabupaten-semarang' => ['lat' => -7.1396, 'lng' => 110.4039],
            'demak' => ['lat' => -6.8944, 'lng' => 110.6386],
            'bandar-lampung' => ['lat' => -5.4500, 'lng' => 105.2667],
            'kota-denpasar' => ['lat' => -8.6705, 'lng' => 115.2126],
            'kabupaten-badung' => ['lat' => -8.5833, 'lng' => 115.1833],
            'kabupaten-gianyar' => ['lat' => -8.5433, 'lng' => 115.3267],
            'kabupaten-tabanan' => ['lat' => -8.5394, 'lng' => 115.1239],
            'kabupaten-buleleng' => ['lat' => -8.1120, 'lng' => 115.0882],
            'kabupaten-bangli' => ['lat' => -8.4542, 'lng' => 115.3547],
            'kabupaten-klungkung' => ['lat' => -8.5367, 'lng' => 115.4050],
            'kabupaten-karangasem' => ['lat' => -8.4483, 'lng' => 115.6133],
            'kabupaten-jembrana' => ['lat' => -8.3583, 'lng' => 114.6500],
            // DKI Jakarta expansion
            'kepulauan-seribu' => ['lat' => -5.7458, 'lng' => 106.6147],
            // Banten expansion
            'kabupaten-tangerang' => ['lat' => -6.2650, 'lng' => 106.4860],
            'serang' => ['lat' => -6.1200, 'lng' => 106.1503],
            'cilegon' => ['lat' => -6.0025, 'lng' => 106.0111],
            'kabupaten-serang' => ['lat' => -6.1170, 'lng' => 106.2350],
            'kabupaten-lebak' => ['lat' => -6.3592, 'lng' => 106.2494],
            'kabupaten-pandeglang' => ['lat' => -6.3084, 'lng' => 106.1067],
            // Jawa Barat expansion
            'kabupaten-karawang' => ['lat' => -6.3227, 'lng' => 107.3376],
            'cirebon' => ['lat' => -6.7063, 'lng' => 108.5570],
            'kabupaten-bandung-barat' => ['lat' => -6.8452, 'lng' => 107.5150],
            'kabupaten-bogor' => ['lat' => -6.4797, 'lng' => 106.8249],
            'kabupaten-bekasi' => ['lat' => -6.3646, 'lng' => 107.1725],
            'sukabumi' => ['lat' => -6.9277, 'lng' => 106.9300],
            'kabupaten-sukabumi' => ['lat' => -6.9890, 'lng' => 106.5510],
            'kabupaten-cianjur' => ['lat' => -6.8168, 'lng' => 107.1425],
            'kabupaten-garut' => ['lat' => -7.2279, 'lng' => 107.9087],
            'tasikmalaya' => ['lat' => -7.3274, 'lng' => 108.2207],
            'kabupaten-tasikmalaya' => ['lat' => -7.3506, 'lng' => 108.1117],
            'kabupaten-ciamis' => ['lat' => -7.3257, 'lng' => 108.3534],
            'kabupaten-pangandaran' => ['lat' => -7.6844, 'lng' => 108.6500],
            'banjar' => ['lat' => -7.3708, 'lng' => 108.5342],
            'kabupaten-kuningan' => ['lat' => -6.9759, 'lng' => 108.4831],
            'kabupaten-cirebon' => ['lat' => -6.7644, 'lng' => 108.4789],
            'kabupaten-majalengka' => ['lat' => -6.8364, 'lng' => 108.2278],
            'kabupaten-sumedang' => ['lat' => -6.8586, 'lng' => 107.9206],
            'kabupaten-indramayu' => ['lat' => -6.3276, 'lng' => 108.3249],
            'kabupaten-subang' => ['lat' => -6.5714, 'lng' => 107.7587],
            'kabupaten-purwakarta' => ['lat' => -6.5569, 'lng' => 107.4433],
            // Jawa Tengah expansion
            'surakarta' => ['lat' => -7.5755, 'lng' => 110.8243],
            'magelang' => ['lat' => -7.4797, 'lng' => 110.2177],
            'kabupaten-banyumas' => ['lat' => -7.4245, 'lng' => 109.2396],
            'kabupaten-kudus' => ['lat' => -6.8048, 'lng' => 110.8405],
            'tegal' => ['lat' => -6.8694, 'lng' => 109.1402],
            'pekalongan' => ['lat' => -6.8898, 'lng' => 109.6746],
            'salatiga' => ['lat' => -7.3305, 'lng' => 110.5084],
            'kabupaten-cilacap' => ['lat' => -7.7274, 'lng' => 109.0059],
            'kabupaten-purbalingga' => ['lat' => -7.3881, 'lng' => 109.3636],
            'kabupaten-banjarnegara' => ['lat' => -7.3997, 'lng' => 109.6967],
            'kabupaten-kebumen' => ['lat' => -7.6675, 'lng' => 109.6515],
            'kabupaten-purworejo' => ['lat' => -7.7114, 'lng' => 110.0080],
            'kabupaten-wonosobo' => ['lat' => -7.3632, 'lng' => 109.9001],
            'kabupaten-magelang' => ['lat' => -7.5727, 'lng' => 110.2333],
            'kabupaten-boyolali' => ['lat' => -7.5333, 'lng' => 110.5958],
            'kabupaten-klaten' => ['lat' => -7.7058, 'lng' => 110.6064],
            'kabupaten-sukoharjo' => ['lat' => -7.6833, 'lng' => 110.8333],
            'kabupaten-wonogiri' => ['lat' => -7.8169, 'lng' => 110.9261],
            'kabupaten-karanganyar' => ['lat' => -7.5964, 'lng' => 110.9508],
            'kabupaten-sragen' => ['lat' => -7.4281, 'lng' => 111.0222],
            'kabupaten-grobogan' => ['lat' => -7.0867, 'lng' => 110.9167],
            'kabupaten-blora' => ['lat' => -6.9697, 'lng' => 111.4186],
            'kabupaten-rembang' => ['lat' => -6.7086, 'lng' => 111.3417],
            'kabupaten-pati' => ['lat' => -6.7559, 'lng' => 111.0380],
            'kabupaten-jepara' => ['lat' => -6.5888, 'lng' => 110.6684],
            'kabupaten-temanggung' => ['lat' => -7.3167, 'lng' => 110.1750],
            'kabupaten-kendal' => ['lat' => -6.9261, 'lng' => 110.2039],
            'kabupaten-batang' => ['lat' => -6.9125, 'lng' => 109.7294],
            'kabupaten-pekalongan' => ['lat' => -7.0267, 'lng' => 109.5914],
            'kabupaten-pemalang' => ['lat' => -6.8894, 'lng' => 109.3808],
            'kabupaten-tegal' => ['lat' => -6.9889, 'lng' => 109.1367],
            'kabupaten-brebes' => ['lat' => -6.8711, 'lng' => 109.0425],
            // D.I. Yogyakarta
            'yogyakarta' => ['lat' => -7.7956, 'lng' => 110.3695],
            'kabupaten-sleman' => ['lat' => -7.7160, 'lng' => 110.3556],
            'kabupaten-bantul' => ['lat' => -7.8881, 'lng' => 110.3289],
            'kabupaten-kulon-progo' => ['lat' => -7.8577, 'lng' => 110.1583],
            'kabupaten-gunungkidul' => ['lat' => -7.9666, 'lng' => 110.6026],
            // Jawa Timur
            'surabaya' => ['lat' => -7.2575, 'lng' => 112.7521],
            'kabupaten-sidoarjo' => ['lat' => -7.4478, 'lng' => 112.7183],
            'kabupaten-gresik' => ['lat' => -7.1566, 'lng' => 112.6555],
            'malang' => ['lat' => -7.9666, 'lng' => 112.6326],
            'batu' => ['lat' => -7.8712, 'lng' => 112.5269],
            'kabupaten-malang' => ['lat' => -8.1319, 'lng' => 112.5724],
            'kediri' => ['lat' => -7.8480, 'lng' => 112.0178],
            'blitar' => ['lat' => -8.0955, 'lng' => 112.1609],
            'mojokerto' => ['lat' => -7.4722, 'lng' => 112.4336],
            'madiun' => ['lat' => -7.6298, 'lng' => 111.5239],
            'pasuruan' => ['lat' => -7.6453, 'lng' => 112.9075],
            'probolinggo' => ['lat' => -7.7543, 'lng' => 113.2159],
            'kabupaten-pacitan' => ['lat' => -8.1944, 'lng' => 111.1056],
            'kabupaten-ponorogo' => ['lat' => -7.8686, 'lng' => 111.4619],
            'kabupaten-trenggalek' => ['lat' => -8.0500, 'lng' => 111.7167],
            'kabupaten-tulungagung' => ['lat' => -8.0657, 'lng' => 111.9025],
            'kabupaten-blitar' => ['lat' => -8.1281, 'lng' => 112.2194],
            'kabupaten-kediri' => ['lat' => -7.8167, 'lng' => 112.1500],
            'kabupaten-lumajang' => ['lat' => -8.1333, 'lng' => 113.2247],
            'kabupaten-jember' => ['lat' => -8.1724, 'lng' => 113.7007],
            'kabupaten-banyuwangi' => ['lat' => -8.2192, 'lng' => 114.3691],
            'kabupaten-bondowoso' => ['lat' => -7.9135, 'lng' => 113.8214],
            'kabupaten-situbondo' => ['lat' => -7.7062, 'lng' => 114.0098],
            'kabupaten-probolinggo' => ['lat' => -7.7611, 'lng' => 113.4150],
            'kabupaten-pasuruan' => ['lat' => -7.6517, 'lng' => 112.7850],
            'kabupaten-mojokerto' => ['lat' => -7.5175, 'lng' => 112.5567],
            'kabupaten-jombang' => ['lat' => -7.5459, 'lng' => 112.2331],
            'kabupaten-nganjuk' => ['lat' => -7.6051, 'lng' => 111.9036],
            'kabupaten-madiun' => ['lat' => -7.5458, 'lng' => 111.6531],
            'kabupaten-magetan' => ['lat' => -7.6494, 'lng' => 111.3381],
            'kabupaten-ngawi' => ['lat' => -7.4036, 'lng' => 111.4461],
            'kabupaten-bojonegoro' => ['lat' => -7.1502, 'lng' => 111.8817],
            'kabupaten-tuban' => ['lat' => -6.8976, 'lng' => 112.0649],
            'kabupaten-lamongan' => ['lat' => -7.1167, 'lng' => 112.4167],
            'kabupaten-bangkalan' => ['lat' => -7.0455, 'lng' => 112.7351],
            'kabupaten-sampang' => ['lat' => -7.1872, 'lng' => 113.2394],
            'kabupaten-pamekasan' => ['lat' => -7.1568, 'lng' => 113.4746],
            'kabupaten-sumenep' => ['lat' => -7.0083, 'lng' => 113.8597],
            // Sumatera Utara (33 Kota & Kabupaten)
            'medan' => ['lat' => 3.5952, 'lng' => 98.6722],
            'kabupaten-deli-serdang' => ['lat' => 3.5536, 'lng' => 98.8672],
            'binjai' => ['lat' => 3.6001, 'lng' => 98.4854],
            'pematangsiantar' => ['lat' => 2.9595, 'lng' => 99.0687],
            'tebing-tinggi' => ['lat' => 3.3285, 'lng' => 99.1625],
            'kabupaten-karo' => ['lat' => 3.1003, 'lng' => 98.4906],
            'kabupaten-serdang-bedagai' => ['lat' => 3.4673, 'lng' => 99.0294],
            'kabupaten-langkat' => ['lat' => 3.7606, 'lng' => 98.4525],
            'tanjungbalai' => ['lat' => 2.9667, 'lng' => 99.8000],
            'sibolga' => ['lat' => 1.7427, 'lng' => 98.7792],
            'padangsidimpuan' => ['lat' => 1.3795, 'lng' => 99.2720],
            'gunungsitoli' => ['lat' => 1.2833, 'lng' => 97.6167],
            'kabupaten-simalungun' => ['lat' => 2.9686, 'lng' => 98.8422],
            'kabupaten-asahan' => ['lat' => 2.9845, 'lng' => 99.6261],
            'kabupaten-batu-bara' => ['lat' => 3.1794, 'lng' => 99.4178],
            'kabupaten-labuhanbatu' => ['lat' => 2.1000, 'lng' => 99.8333],
            'kabupaten-labuhanbatu-utara' => ['lat' => 2.5700, 'lng' => 99.6350],
            'kabupaten-labuhanbatu-selatan' => ['lat' => 1.8942, 'lng' => 100.0956],
            'kabupaten-dairi' => ['lat' => 2.7486, 'lng' => 98.3106],
            'kabupaten-pakpak-bharat' => ['lat' => 2.5594, 'lng' => 98.3214],
            'kabupaten-toba' => ['lat' => 2.3333, 'lng' => 99.0667],
            'kabupaten-samosir' => ['lat' => 2.6167, 'lng' => 98.6986],
            'kabupaten-tapanuli-utara' => ['lat' => 2.0167, 'lng' => 98.9667],
            'kabupaten-humbang-hasundutan' => ['lat' => 2.2653, 'lng' => 98.7486],
            'kabupaten-tapanuli-tengah' => ['lat' => 1.6939, 'lng' => 98.8267],
            'kabupaten-tapanuli-selatan' => ['lat' => 1.6083, 'lng' => 99.2725],
            'kabupaten-padang-lawas' => ['lat' => 1.0706, 'lng' => 99.7408],
            'kabupaten-padang-lawas-utara' => ['lat' => 1.5175, 'lng' => 99.6242],
            'kabupaten-mandailing-natal' => ['lat' => 0.8553, 'lng' => 99.5614],
            'kabupaten-nias' => ['lat' => 1.1186, 'lng' => 97.7056],
            'kabupaten-nias-selatan' => ['lat' => 0.5625, 'lng' => 97.8194],
            'kabupaten-nias-utara' => ['lat' => 1.4392, 'lng' => 97.3728],
            'kabupaten-nias-barat' => ['lat' => 1.0056, 'lng' => 97.4886],
        ];

        $districtCentroids = [
            'tebet' => ['lat' => -6.2297, 'lng' => 106.8553],
            'cilandak' => ['lat' => -6.2941, 'lng' => 106.7997],
            'kebayoran-baru' => ['lat' => -6.2435, 'lng' => 106.8041],
            'kebayoran-lama' => ['lat' => -6.2577, 'lng' => 106.7758],
            'mampang-prapatan' => ['lat' => -6.2541, 'lng' => 106.8256],
            'pancoran' => ['lat' => -6.2514, 'lng' => 106.8483],
            'pasar-minggu' => ['lat' => -6.2858, 'lng' => 106.8378],
            'pesanggrahan' => ['lat' => -6.2483, 'lng' => 106.7611],
            'setiabudi' => ['lat' => -6.2117, 'lng' => 106.8292],
            'jagakarsa' => ['lat' => -6.3314, 'lng' => 106.8236],
            'ciracas' => ['lat' => -6.3317, 'lng' => 106.8778],
            'duren-sawit' => ['lat' => -6.2274, 'lng' => 106.9189],
            'cakung' => ['lat' => -6.1917, 'lng' => 106.9450],
            'rawamangun' => ['lat' => -6.1964, 'lng' => 106.8872],
            'jatinegara' => ['lat' => -6.2297, 'lng' => 106.8731],
            'kramat-jati' => ['lat' => -6.2731, 'lng' => 106.8681],
            'matraman' => ['lat' => -6.2056, 'lng' => 106.8583],
            'pasar-rebo' => ['lat' => -6.3214, 'lng' => 106.8617],
            'pulo-gadung' => ['lat' => -6.1906, 'lng' => 106.8964],
            'cipayung' => ['lat' => -6.3208, 'lng' => 106.9022],
            'makasar' => ['lat' => -6.2742, 'lng' => 106.8833],
            'kebon-jeruk' => ['lat' => -6.1951, 'lng' => 106.7722],
            'puri-kembangan' => ['lat' => -6.1883, 'lng' => 106.7450],
            'kembangan' => ['lat' => -6.1883, 'lng' => 106.7450],
            'grogol-petamburan' => ['lat' => -6.1667, 'lng' => 106.7867],
            'palmerah' => ['lat' => -6.1950, 'lng' => 106.7933],
            'cengkareng' => ['lat' => -6.1517, 'lng' => 106.7317],
            'kalideres' => ['lat' => -6.1483, 'lng' => 106.7033],
            'tambora' => ['lat' => -6.1467, 'lng' => 106.8050],
            'taman-sari' => ['lat' => -6.1433, 'lng' => 106.8183],
            'kelapa-gading' => ['lat' => -6.1627, 'lng' => 106.9061],
            'pantai-indah-kapuk' => ['lat' => -6.1111, 'lng' => 106.7408],
            'sunter' => ['lat' => -6.1417, 'lng' => 106.8750],
            'pluit' => ['lat' => -6.1217, 'lng' => 106.7917],
            'tanjung-priok' => ['lat' => -6.1214, 'lng' => 106.8825],
            'penjaringan' => ['lat' => -6.1283, 'lng' => 106.7850],
            'pademangan' => ['lat' => -6.1367, 'lng' => 106.8400],
            'koja' => ['lat' => -6.1283, 'lng' => 106.9083],
            'cilincing' => ['lat' => -6.1250, 'lng' => 106.9400],
            'kemayoran' => ['lat' => -6.1583, 'lng' => 106.8583],
            'cempaka-putih' => ['lat' => -6.1800, 'lng' => 106.8700],
            'menteng' => ['lat' => -6.1983, 'lng' => 106.8333],
            'gambir' => ['lat' => -6.1750, 'lng' => 106.8250],
            'sawah-besar' => ['lat' => -6.1550, 'lng' => 106.8300],
            'senen' => ['lat' => -6.1867, 'lng' => 106.8450],
            'tanah-abang' => ['lat' => -6.1917, 'lng' => 106.8167],
            'johar-baru' => ['lat' => -6.1850, 'lng' => 106.8550],
            'cibinong' => ['lat' => -6.4817, 'lng' => 106.8542],
            'sentul-city' => ['lat' => -6.5583, 'lng' => 106.8833],
            'kota-bogor' => ['lat' => -6.5971, 'lng' => 106.8060],
            'bojonggede' => ['lat' => -6.4950, 'lng' => 106.7983],
            'gunung-putri' => ['lat' => -6.4467, 'lng' => 106.9200],
            'cileungsi' => ['lat' => -6.4167, 'lng' => 106.9667],
            'sukaraja' => ['lat' => -6.5667, 'lng' => 106.8500],
            'babakan-madang' => ['lat' => -6.5667, 'lng' => 106.9000],
            'cinere' => ['lat' => -6.3250, 'lng' => 106.7833],
            'margonda' => ['lat' => -6.3725, 'lng' => 106.8322],
            'sawangan' => ['lat' => -6.4167, 'lng' => 106.7667],
            'beji' => ['lat' => -6.3717, 'lng' => 106.8217],
            'pancoran-mas' => ['lat' => -6.3983, 'lng' => 106.8117],
            'sukmajaya' => ['lat' => -6.4017, 'lng' => 106.8450],
            'cimanggis' => ['lat' => -6.3667, 'lng' => 106.8750],
            'tapos' => ['lat' => -6.4250, 'lng' => 106.8833],
            'cikarang-selatan' => ['lat' => -6.3417, 'lng' => 107.1333],
            'cikarang-utara' => ['lat' => -6.2667, 'lng' => 107.1667],
            'bekasi-barat' => ['lat' => -6.2367, 'lng' => 106.9800],
            'bekasi-timur' => ['lat' => -6.2550, 'lng' => 107.0150],
            'bekasi-selatan' => ['lat' => -6.2617, 'lng' => 106.9867],
            'bekasi-utara' => ['lat' => -6.2083, 'lng' => 107.0083],
            'tambun-selatan' => ['lat' => -6.2650, 'lng' => 107.0583],
            'harapan-indah' => ['lat' => -6.1833, 'lng' => 106.9833],
            'cibitung' => ['lat' => -6.2667, 'lng' => 107.1000],
            'cipondoh' => ['lat' => -6.1833, 'lng' => 106.6833],
            'karawaci' => ['lat' => -6.2167, 'lng' => 106.6000],
            'ciledug' => ['lat' => -6.2283, 'lng' => 106.7117],
            'tangerang' => ['lat' => -6.1783, 'lng' => 106.6319],
            'batuceper' => ['lat' => -6.1667, 'lng' => 106.6667],
            'benda' => ['lat' => -6.1250, 'lng' => 106.6833],
            'pinang' => ['lat' => -6.2250, 'lng' => 106.6833],
            'cibodas' => ['lat' => -6.2000, 'lng' => 106.5833],
            'larangan' => ['lat' => -6.2417, 'lng' => 106.7333],
            'serpong' => ['lat' => -6.3167, 'lng' => 106.6667],
            'bsd-city' => ['lat' => -6.3017, 'lng' => 106.6533],
            'bintaro' => ['lat' => -6.2833, 'lng' => 106.7167],
            'pondok-aren' => ['lat' => -6.2750, 'lng' => 106.7083],
            'pamulang' => ['lat' => -6.3417, 'lng' => 106.7333],
            'ciputat' => ['lat' => -6.3117, 'lng' => 106.7483],
            'setu' => ['lat' => -6.3483, 'lng' => 106.6833],
            'candisari' => ['lat' => -7.0167, 'lng' => 110.4333],
            'banyumanik' => ['lat' => -7.0667, 'lng' => 110.4167],
            'simpang-lima' => ['lat' => -6.9903, 'lng' => 110.4228],
            'tembalang' => ['lat' => -7.0500, 'lng' => 110.4500],
            'gajahmungkur' => ['lat' => -7.0117, 'lng' => 110.4117],
            'semarang-tengah' => ['lat' => -6.9800, 'lng' => 110.4200],
            'semarang-barat' => ['lat' => -6.9833, 'lng' => 110.3833],
            'pedurungan' => ['lat' => -7.0083, 'lng' => 110.4750],
            'ngaliyan' => ['lat' => -7.0000, 'lng' => 110.3333],
            'kedaton' => ['lat' => -5.3833, 'lng' => 105.2500],
            'tanjung-karang-pusat' => ['lat' => -5.4167, 'lng' => 105.2583],
            'tanjung-karang-timur' => ['lat' => -5.4117, 'lng' => 105.2750],
            'way-halim' => ['lat' => -5.3883, 'lng' => 105.2833],
            'teluk-betung' => ['lat' => -5.4500, 'lng' => 105.2667],
            'sukarame' => ['lat' => -5.3833, 'lng' => 105.3000],
            'rajabasa' => ['lat' => -5.3583, 'lng' => 105.2333],
            'kemiling' => ['lat' => -5.4000, 'lng' => 105.2167],
            'soreang' => ['lat' => -7.0253, 'lng' => 107.5198],
            'baleendah' => ['lat' => -6.9944, 'lng' => 107.6322],
            'bojongsoang' => ['lat' => -6.9800, 'lng' => 107.6400],
            'cileunyi' => ['lat' => -6.9389, 'lng' => 107.7444],
            'cimahi-selatan' => ['lat' => -6.8900, 'lng' => 107.5300],
            'cimahi-tengah' => ['lat' => -6.8722, 'lng' => 107.5422],
            'cimahi-utara' => ['lat' => -6.8500, 'lng' => 107.5500],
            'ungaran-barat' => ['lat' => -7.1396, 'lng' => 110.4039],
            'ungaran-timur' => ['lat' => -7.1300, 'lng' => 110.4200],
            'ambarawa' => ['lat' => -7.2600, 'lng' => 110.4000],
            'bawen' => ['lat' => -7.2500, 'lng' => 110.4300],
            'mranggen' => ['lat' => -7.0250, 'lng' => 110.5100],
            'sayung' => ['lat' => -6.9200, 'lng' => 110.5000],
            'bonang' => ['lat' => -6.8333, 'lng' => 110.6167],
            // Bali Districts
            'sanur' => ['lat' => -8.6882, 'lng' => 115.2625],
            'denpasar-selatan' => ['lat' => -8.6980, 'lng' => 115.2280],
            'denpasar-barat' => ['lat' => -8.6650, 'lng' => 115.1950],
            'denpasar-timur' => ['lat' => -8.6500, 'lng' => 115.2400],
            'denpasar-utara' => ['lat' => -8.6250, 'lng' => 115.2150],
            'kuta' => ['lat' => -8.7275, 'lng' => 115.1726],
            'seminyak' => ['lat' => -8.6894, 'lng' => 115.1583],
            'canggu' => ['lat' => -8.6478, 'lng' => 115.1385],
            'jimbaran' => ['lat' => -8.7712, 'lng' => 115.1687],
            'nusa-dua' => ['lat' => -8.7963, 'lng' => 115.2253],
            'kuta-utara' => ['lat' => -8.6400, 'lng' => 115.1600],
            'kuta-selatan' => ['lat' => -8.8100, 'lng' => 115.1650],
            'mengwi' => ['lat' => -8.5450, 'lng' => 115.1700],
            'abiansemal' => ['lat' => -8.5300, 'lng' => 115.2100],
            'ubud' => ['lat' => -8.5069, 'lng' => 115.2625],
            'sukawati' => ['lat' => -8.5950, 'lng' => 115.2817],
            'blahbatuh' => ['lat' => -8.5700, 'lng' => 115.3000],
            'gianyar' => ['lat' => -8.5433, 'lng' => 115.3267],
            'tegallalang' => ['lat' => -8.4350, 'lng' => 115.2800],
            'tabanan' => ['lat' => -8.5394, 'lng' => 115.1239],
            'kediri' => ['lat' => -8.5567, 'lng' => 115.1483],
            'baturiti' => ['lat' => -8.3267, 'lng' => 115.1883],
            'marga' => ['lat' => -8.4733, 'lng' => 115.1950],
            'buleleng' => ['lat' => -8.1120, 'lng' => 115.0882],
            'lovina' => ['lat' => -8.1567, 'lng' => 115.0250],
            'seririt' => ['lat' => -8.1967, 'lng' => 114.9350],
            'bangli' => ['lat' => -8.4542, 'lng' => 115.3547],
            'kintamani' => ['lat' => -8.2450, 'lng' => 115.3283],
            // Kota Bandung Districts
            'dago' => ['lat' => -6.8797, 'lng' => 107.6186],
            'buahbatu' => ['lat' => -6.9533, 'lng' => 107.6433],
            'sukajadi' => ['lat' => -6.8850, 'lng' => 107.5933],
            'antapani' => ['lat' => -6.9150, 'lng' => 107.6600],
            'arcamanik' => ['lat' => -6.9200, 'lng' => 107.6767],
            'cibiru' => ['lat' => -6.9250, 'lng' => 107.7167],
            'lengkong' => ['lat' => -6.9350, 'lng' => 107.6200],
            'regol' => ['lat' => -6.9367, 'lng' => 107.6083],
            'batununggal' => ['lat' => -6.9450, 'lng' => 107.6283],
            'sukasari' => ['lat' => -6.8700, 'lng' => 107.5883],
            'coblong' => ['lat' => -6.8833, 'lng' => 107.6167],
            'andir' => ['lat' => -6.9133, 'lng' => 107.5850],
            'cicendo' => ['lat' => -6.9033, 'lng' => 107.5933],
            'cidadap' => ['lat' => -6.8600, 'lng' => 107.5983],
            'cibeunying-kaler' => ['lat' => -6.8917, 'lng' => 107.6300],
            'cibeunying-kidul' => ['lat' => -6.9033, 'lng' => 107.6400],
            'sumur-bandung' => ['lat' => -6.9150, 'lng' => 107.6133],
            'bandung-wetan' => ['lat' => -6.9050, 'lng' => 107.6167],
            'bandung-kulon' => ['lat' => -6.9283, 'lng' => 107.5700],
            'bandung-kidul' => ['lat' => -6.9600, 'lng' => 107.6300],
            'astanaanyar' => ['lat' => -6.9367, 'lng' => 107.6000],
            'babakan-ciparay' => ['lat' => -6.9383, 'lng' => 107.5800],
            'bojongloa-kaler' => ['lat' => -6.9300, 'lng' => 107.5900],
            'bojongloa-kidul' => ['lat' => -6.9500, 'lng' => 107.5950],
            'cinambo' => ['lat' => -6.9283, 'lng' => 107.6900],
            'gedebage' => ['lat' => -6.9583, 'lng' => 107.6850],
            'kiaracondong' => ['lat' => -6.9317, 'lng' => 107.6467],
            'mandalajati' => ['lat' => -6.9067, 'lng' => 107.6700],
            'panyileukan' => ['lat' => -6.9350, 'lng' => 107.7050],
            'rancasari' => ['lat' => -6.9550, 'lng' => 107.6650],
            'ujungberung' => ['lat' => -6.9150, 'lng' => 107.6983],
            // Java Anchor Districts (city-scoped keys prevent collisions across cities)
            'surabaya/gubeng' => ['lat' => -7.2735, 'lng' => 112.7521],
            'surabaya/wonokromo' => ['lat' => -7.2958, 'lng' => 112.7378],
            'surabaya/rungkut' => ['lat' => -7.3208, 'lng' => 112.7850],
            'surabaya/sukolilo' => ['lat' => -7.2892, 'lng' => 112.7950],
            'surabaya/wiyung' => ['lat' => -7.3119, 'lng' => 112.6956],
            'kabupaten-sidoarjo/waru' => ['lat' => -7.3564, 'lng' => 112.7425],
            'kabupaten-sidoarjo/taman' => ['lat' => -7.3500, 'lng' => 112.6958],
            'kabupaten-sidoarjo/buduran' => ['lat' => -7.4236, 'lng' => 112.7250],
            'kabupaten-sidoarjo/candi' => ['lat' => -7.4822, 'lng' => 112.7128],
            'kabupaten-sidoarjo/krian' => ['lat' => -7.4086, 'lng' => 112.5789],
            'kabupaten-gresik/kebomas' => ['lat' => -7.1672, 'lng' => 112.6331],
            'kabupaten-gresik/manyar' => ['lat' => -7.1258, 'lng' => 112.6033],
            'kabupaten-gresik/driyorejo' => ['lat' => -7.3589, 'lng' => 112.6164],
            'kabupaten-gresik/menganti' => ['lat' => -7.2967, 'lng' => 112.5831],
            'malang/klojen' => ['lat' => -7.9778, 'lng' => 112.6339],
            'malang/lowokwaru' => ['lat' => -7.9436, 'lng' => 112.6156],
            'malang/blimbing' => ['lat' => -7.9408, 'lng' => 112.6461],
            'malang/sukun' => ['lat' => -7.9978, 'lng' => 112.6175],
            'malang/kedungkandang' => ['lat' => -8.0067, 'lng' => 112.6581],
            'batu/bumiaji' => ['lat' => -7.8350, 'lng' => 112.5364],
            'batu/junrejo' => ['lat' => -7.9039, 'lng' => 112.5644],
            'batu/sisir' => ['lat' => -7.8719, 'lng' => 112.5264],
            'yogyakarta/gondokusuman' => ['lat' => -7.7847, 'lng' => 110.3822],
            'yogyakarta/umbulharjo' => ['lat' => -7.8136, 'lng' => 110.3883],
            'yogyakarta/kotagede' => ['lat' => -7.8286, 'lng' => 110.3983],
            'yogyakarta/jetis' => ['lat' => -7.7825, 'lng' => 110.3631],
            'yogyakarta/wirobrajan' => ['lat' => -7.8017, 'lng' => 110.3506],
            'kabupaten-sleman/depok' => ['lat' => -7.7689, 'lng' => 110.4050],
            'kabupaten-sleman/mlati' => ['lat' => -7.7372, 'lng' => 110.3547],
            'kabupaten-sleman/ngaglik' => ['lat' => -7.7175, 'lng' => 110.4036],
            'kabupaten-sleman/kalasan' => ['lat' => -7.7675, 'lng' => 110.4728],
            'kabupaten-sleman/gamping' => ['lat' => -7.7989, 'lng' => 110.3208],
            'kabupaten-bantul/kasihan' => ['lat' => -7.8275, 'lng' => 110.3336],
            'kabupaten-bantul/sewon' => ['lat' => -7.8489, 'lng' => 110.3600],
            'kabupaten-bantul/banguntapan' => ['lat' => -7.8189, 'lng' => 110.4150],
            'kabupaten-bantul/sedayu' => ['lat' => -7.8178, 'lng' => 110.2583],
            'kabupaten-bantul/piyungan' => ['lat' => -7.8364, 'lng' => 110.4678],
            'surakarta/laweyan' => ['lat' => -7.5694, 'lng' => 110.7931],
            'surakarta/serengan' => ['lat' => -7.5819, 'lng' => 110.8189],
            'surakarta/pasar-kliwon' => ['lat' => -7.5811, 'lng' => 110.8314],
            'surakarta/jebres' => ['lat' => -7.5608, 'lng' => 110.8511],
            'surakarta/banjarsari' => ['lat' => -7.5514, 'lng' => 110.8150],
            'kabupaten-banyumas/purwokerto-timur' => ['lat' => -7.4244, 'lng' => 109.2478],
            'kabupaten-banyumas/purwokerto-barat' => ['lat' => -7.4211, 'lng' => 109.2167],
            'kabupaten-banyumas/purwokerto-selatan' => ['lat' => -7.4450, 'lng' => 109.2417],
            'kabupaten-banyumas/purwokerto-utara' => ['lat' => -7.4025, 'lng' => 109.2456],
            'kabupaten-banyumas/sokaraja' => ['lat' => -7.4547, 'lng' => 109.2939],
            'kabupaten-karawang/karawang-barat' => ['lat' => -6.3061, 'lng' => 107.2947],
            'kabupaten-karawang/karawang-timur' => ['lat' => -6.3189, 'lng' => 107.3389],
            'kabupaten-karawang/telukjambe-timur' => ['lat' => -6.3319, 'lng' => 107.2856],
            'kabupaten-karawang/klari' => ['lat' => -6.3578, 'lng' => 107.3672],
            'kabupaten-karawang/cikampek' => ['lat' => -6.4178, 'lng' => 107.4556],
            'cirebon/kejaksan' => ['lat' => -6.7058, 'lng' => 108.5553],
            'cirebon/kesambi' => ['lat' => -6.7278, 'lng' => 108.5528],
            'cirebon/harjamukti' => ['lat' => -6.7525, 'lng' => 108.5597],
            'cirebon/lemahwungkuk' => ['lat' => -6.7222, 'lng' => 108.5736],
            'kabupaten-bandung-barat/lembang' => ['lat' => -6.8117, 'lng' => 107.6175],
            'kabupaten-bandung-barat/padalarang' => ['lat' => -6.8428, 'lng' => 107.4792],
            'kabupaten-bandung-barat/ngamprah' => ['lat' => -6.8453, 'lng' => 107.5161],
            'kabupaten-bandung-barat/parongpong' => ['lat' => -6.8150, 'lng' => 107.5750],
            'kabupaten-bandung-barat/batujajar' => ['lat' => -6.9061, 'lng' => 107.4889],
            'kabupaten-tangerang/kelapa-dua' => ['lat' => -6.2456, 'lng' => 106.6156],
            'kabupaten-tangerang/cikupa' => ['lat' => -6.2300, 'lng' => 106.5197],
            'kabupaten-tangerang/curug' => ['lat' => -6.2611, 'lng' => 106.5586],
            'kabupaten-tangerang/pasar-kemis' => ['lat' => -6.1667, 'lng' => 106.5269],
            'kabupaten-tangerang/balaraja' => ['lat' => -6.2008, 'lng' => 106.4589],
            // Expanded Kota Surabaya & Yogyakarta Anchor Districts
            'surabaya/genteng' => ['lat' => -7.2603, 'lng' => 112.7436],
            'surabaya/tegalsari' => ['lat' => -7.2747, 'lng' => 112.7383],
            'surabaya/sawahan' => ['lat' => -7.2719, 'lng' => 112.7192],
            'surabaya/tambaksari' => ['lat' => -7.2533, 'lng' => 112.7689],
            'surabaya/mulyorejo' => ['lat' => -7.2672, 'lng' => 112.7936],
            'surabaya/dukuh-pakis' => ['lat' => -7.2917, 'lng' => 112.7072],
            'surabaya/wonocolo' => ['lat' => -7.3219, 'lng' => 112.7392],
            'surabaya/gayungan' => ['lat' => -7.3331, 'lng' => 112.7258],
            'surabaya/lakarsantri' => ['lat' => -7.3022, 'lng' => 112.6486],
            'surabaya/tandes' => ['lat' => -7.2572, 'lng' => 112.6817],
            'yogyakarta/danurejan' => ['lat' => -7.7911, 'lng' => 110.3728],
            'yogyakarta/gedongtengen' => ['lat' => -7.7908, 'lng' => 110.3611],
            'yogyakarta/kraton' => ['lat' => -7.8086, 'lng' => 110.3642],
            'yogyakarta/mergangsan' => ['lat' => -7.8167, 'lng' => 110.3736],
            'yogyakarta/mantrijeron' => ['lat' => -7.8192, 'lng' => 110.3597],
            // Sumatera Utara: Kota Medan (21 Kecamatan) & Mebidangro Anchors
            'medan/medan-amplas' => ['lat' => 3.5364, 'lng' => 98.7169],
            'medan/medan-area' => ['lat' => 3.5750, 'lng' => 98.7056],
            'medan/medan-barat' => ['lat' => 3.6061, 'lng' => 98.6714],
            'medan/medan-baru' => ['lat' => 3.5703, 'lng' => 98.6556],
            'medan/medan-belawan' => ['lat' => 3.7753, 'lng' => 98.6836],
            'medan/medan-deli' => ['lat' => 3.6611, 'lng' => 98.6689],
            'medan/medan-denai' => ['lat' => 3.5681, 'lng' => 98.7208],
            'medan/medan-helvetia' => ['lat' => 3.6094, 'lng' => 98.6361],
            'medan/medan-johor' => ['lat' => 3.5333, 'lng' => 98.6736],
            'medan/medan-kota' => ['lat' => 3.5786, 'lng' => 98.6908],
            'medan/medan-labuhan' => ['lat' => 3.7267, 'lng' => 98.6750],
            'medan/medan-maimun' => ['lat' => 3.5689, 'lng' => 98.6819],
            'medan/medan-marelan' => ['lat' => 3.7028, 'lng' => 98.6514],
            'medan/medan-perjuangan' => ['lat' => 3.6039, 'lng' => 98.6989],
            'medan/medan-petisah' => ['lat' => 3.5919, 'lng' => 98.6589],
            'medan/medan-polonia' => ['lat' => 3.5675, 'lng' => 98.6711],
            'medan/medan-selayang' => ['lat' => 3.5567, 'lng' => 98.6369],
            'medan/medan-sunggal' => ['lat' => 3.5836, 'lng' => 98.6256],
            'medan/medan-tembung' => ['lat' => 3.6064, 'lng' => 98.7169],
            'medan/medan-timur' => ['lat' => 3.6122, 'lng' => 98.6853],
            'medan/medan-tuntungan' => ['lat' => 3.5125, 'lng' => 98.6131],
            'kabupaten-deli-serdang/lubuk-pakam' => ['lat' => 3.5561, 'lng' => 98.8758],
            'kabupaten-deli-serdang/percut-sei-tuan' => ['lat' => 3.6267, 'lng' => 98.7611],
            'kabupaten-deli-serdang/sunggal' => ['lat' => 3.5892, 'lng' => 98.5872],
            'kabupaten-deli-serdang/tanjung-morawa' => ['lat' => 3.5269, 'lng' => 98.7917],
            'kabupaten-deli-serdang/deli-tua' => ['lat' => 3.4936, 'lng' => 98.6761],
            'binjai/binjai-kota' => ['lat' => 3.6019, 'lng' => 98.4856],
            'binjai/binjai-timur' => ['lat' => 3.6042, 'lng' => 98.5086],
            'pematangsiantar/siantar-barat' => ['lat' => 2.9597, 'lng' => 99.0608],
            'pematangsiantar/siantar-timur' => ['lat' => 2.9617, 'lng' => 99.0761],
            'tebing-tinggi/tebing-tinggi-kota' => ['lat' => 3.3286, 'lng' => 99.1625],
            'kabupaten-karo/berastagi' => ['lat' => 3.1853, 'lng' => 98.5042],
            'kabupaten-karo/kabanjahe' => ['lat' => 3.1003, 'lng' => 98.4906],
            'kabupaten-langkat/stabat' => ['lat' => 3.7606, 'lng' => 98.4525],
            'kabupaten-serdang-bedagai/sei-rampah' => ['lat' => 3.4883, 'lng' => 99.1319],
        ];

        if ($districtName !== null) {
            $districtSlug = Str::slug($districtName);
            $scopedKey = Str::slug($citySlug) . '/' . $districtSlug;
            if (isset($districtCentroids[$scopedKey])) {
                return $districtCentroids[$scopedKey];
            }
            if (isset($districtCentroids[$districtSlug])) {
                return $districtCentroids[$districtSlug];
            }
        }

        if (isset($cityCentroids[$citySlug])) {
            return $cityCentroids[$citySlug];
        }

        return ['lat' => -6.2250, 'lng' => 106.9004]; // Default to Jakarta pusat/timur hub
    }

    /**
     * Resolve the best-matching image URL for a given region hierarchy.
     */
    public static function resolveAreaImage(?string $provinceSlug, ?string $citySlug = null, ?string $district = null): string
    {
        return AreaImageResolver::resolveUrl(null, $provinceSlug, $citySlug, $district);
    }

    /**
     * Sub-regions clustering for Bandung Raya.
     *
     * @return array<string, array<int, string>>
     */
    public static function bandungSubregions(): array
    {
        return [
            'Bandung Utara' => ['Coblong', 'Sukajadi', 'Sukasari', 'Cidadap', 'Cibeunying Kaler', 'Dago'],
            'Bandung Barat' => ['Cicendo', 'Andir', 'Bandung Kulon', 'Babakan Ciparay', 'Bojongloa Kaler'],
            'Bandung Tengah' => ['Sumur Bandung', 'Bandung Wetan', 'Regol', 'Lengkong', 'Astanaanyar', 'Bojongloa Kidul'],
            'Bandung Timur' => ['Antapani', 'Arcamanik', 'Cibiru', 'Cinambo', 'Gedebage', 'Kiaracondong', 'Mandalajati', 'Panyileukan', 'Rancasari', 'Ujungberung'],
        ];
    }
}
