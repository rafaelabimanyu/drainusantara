<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Global Pruning Switch for Non-Priority District Pages
    |--------------------------------------------------------------------------
    |
    | Default false (Opsi 2): seluruh 239 kecamatan non-kembar tetap aktif
    | 200 OK dan masuk sitemap.xml (kecuali 7 slug kembar di bawah atau
    | kecamatan yang secara manual diset is_priority = false di CMS Admin).
    | Jika suatu saat diset true via env AREA_PRUNE_THIN_DISTRICTS=true,
    | hanya kecamatan di recommended_priority_districts yang tetap 200 OK.
    |
    */
    'prune_non_priority' => (bool) env('AREA_PRUNE_THIN_DISTRICTS', false),

    /*
    |--------------------------------------------------------------------------
    | Forced 301 Redirects for Duplicate City/District Slugs
    |--------------------------------------------------------------------------
    |
    | 7 slug kecamatan yang namanya identik/kembar dengan hub kota/kabupaten.
    | Selalu di-301 ke /area/{city} dan dikecualikan dari sitemap.xml.
    | Catatan: kabupaten-klungkung/klungkung sengaja dipertahankan aktif.
    |
    */
    'forced_city_redirects' => [
        'demak' => ['demak'],
        'bogor' => ['kota-bogor'],
        'kabupaten-gianyar' => ['gianyar'],
        'kabupaten-tabanan' => ['tabanan'],
        'kabupaten-buleleng' => ['buleleng'],
        'kabupaten-bangli' => ['bangli'],
        'kabupaten-karangasem' => ['karangasem'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Tiered Secondary Cities (83 New Java Kota/Kab)
    |--------------------------------------------------------------------------
    |
    | Kota/kabupaten ekspansi Jawa tahap sekunder: halaman hub kota (/area/{kota})
    | langsung 200 OK & masuk sitemap.xml, sementara halaman kecamatan detailnya
    | dikonsolidasi via 301 ke /area/{kota} (tidak masuk sitemap.xml) sampai
    | dipromosikan secara eksplisit di CMS Admin (is_priority = true).
    |
    */
    'tiered_secondary_cities' => [
        // DKI Jakarta (1)
        'kepulauan-seribu',

        // Banten (3)
        'kabupaten-serang',
        'kabupaten-lebak',
        'kabupaten-pandeglang',

        // Jawa Barat (18)
        'kabupaten-bogor',
        'kabupaten-bekasi',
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
        'kabupaten-cirebon',
        'kabupaten-majalengka',
        'kabupaten-sumedang',
        'kabupaten-indramayu',
        'kabupaten-subang',
        'kabupaten-purwakarta',

        // Jawa Tengah (26)
        'salatiga',
        'kabupaten-cilacap',
        'kabupaten-purbalingga',
        'kabupaten-banjarnegara',
        'kabupaten-kebumen',
        'kabupaten-purworejo',
        'kabupaten-wonosobo',
        'kabupaten-magelang',
        'kabupaten-boyolali',
        'kabupaten-klaten',
        'kabupaten-sukoharjo',
        'kabupaten-wonogiri',
        'kabupaten-karanganyar',
        'kabupaten-sragen',
        'kabupaten-grobogan',
        'kabupaten-blora',
        'kabupaten-rembang',
        'kabupaten-pati',
        'kabupaten-jepara',
        'kabupaten-temanggung',
        'kabupaten-kendal',
        'kabupaten-batang',
        'kabupaten-pekalongan',
        'kabupaten-pemalang',
        'kabupaten-tegal',
        'kabupaten-brebes',

        // D.I. Yogyakarta (2)
        'kabupaten-kulon-progo',
        'kabupaten-gunungkidul',

        // Jawa Timur (33)
        'kediri',
        'blitar',
        'mojokerto',
        'madiun',
        'pasuruan',
        'probolinggo',
        'kabupaten-malang',
        'kabupaten-pacitan',
        'kabupaten-ponorogo',
        'kabupaten-trenggalek',
        'kabupaten-tulungagung',
        'kabupaten-blitar',
        'kabupaten-kediri',
        'kabupaten-lumajang',
        'kabupaten-jember',
        'kabupaten-banyuwangi',
        'kabupaten-bondowoso',
        'kabupaten-situbondo',
        'kabupaten-probolinggo',
        'kabupaten-pasuruan',
        'kabupaten-mojokerto',
        'kabupaten-jombang',
        'kabupaten-nganjuk',
        'kabupaten-madiun',
        'kabupaten-magetan',
        'kabupaten-ngawi',
        'kabupaten-bojonegoro',
        'kabupaten-tuban',
        'kabupaten-lamongan',
        'kabupaten-bangkalan',
        'kabupaten-sampang',
        'kabupaten-pamekasan',
        'kabupaten-sumenep',

        // Sumatera Utara (25 Secondary Cities/Regencies — 8 Anchor Hubs Remain Direct Index)
        'tanjungbalai',
        'sibolga',
        'padangsidimpuan',
        'gunungsitoli',
        'kabupaten-simalungun',
        'kabupaten-asahan',
        'kabupaten-batu-bara',
        'kabupaten-labuhanbatu',
        'kabupaten-labuhanbatu-utara',
        'kabupaten-labuhanbatu-selatan',
        'kabupaten-dairi',
        'kabupaten-pakpak-bharat',
        'kabupaten-toba',
        'kabupaten-samosir',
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
        'kabupaten-nias-barat',
    ],

    /*
    |--------------------------------------------------------------------------
    | Recommended Priority Districts (53 Verified GSC / Case-Study Slugs)
    |--------------------------------------------------------------------------
    |
    | Referensi 53 kecamatan dengan bukti tayangan/klik GSC atau studi kasus.
    | Ditampilkan sebagai indikator "Prioritas GSC" di CMS Admin dan dipakai
    | sebagai preset jika AREA_PRUNE_THIN_DISTRICTS=true.
    |
    */
    'recommended_priority_districts' => [
        'jakarta-timur' => [
            'pulo-gadung',
            'ciracas',
            'cipayung',
            'makasar',
            'cakung',
            'pasar-rebo',
            'kramat-jati',
            'jatinegara',
            'duren-sawit',
        ],
        'jakarta-selatan' => [
            'kebayoran-baru',
            'tebet',
            'pasar-minggu',
            'cilandak',
            'mampang-prapatan',
        ],
        'jakarta-utara' => [
            'penjaringan',
            'kelapa-gading',
            'pantai-indah-kapuk',
            'pademangan',
            'sunter',
        ],
        'jakarta-pusat' => [
            'gambir',
            'senen',
            'menteng',
            'kemayoran',
        ],
        'jakarta-barat' => [
            'puri-kembangan',
            'kebon-jeruk',
            'grogol-petamburan',
        ],
        'tangerang-selatan' => [
            'bintaro',
            'bsd-city',
            'serpong',
        ],
        'depok-cinere' => [
            'cinere',
            'sukmajaya',
            'cimanggis',
        ],
        'bekasi-cikarang' => [
            'bekasi-selatan',
            'cikarang-selatan',
            'cikarang-utara',
        ],
        'bogor' => [
            'cibinong',
            'sentul-city',
        ],
        'tangerang-kota' => [
            'cipondoh',
            'pinang',
        ],
        'bandung' => [
            'dago',
            'buahbatu',
        ],
        'kabupaten-bandung' => [
            'rancaekek',
        ],
        'kota-cimahi' => [
            'cimahi-tengah',
        ],
        'semarang' => [
            'semarang-selatan',
            'banyumanik',
            'gayamsari',
            'tembalang',
            'tugu',
            'candisari',
        ],
        'kabupaten-semarang' => [
            'ungaran-barat',
        ],
        'demak' => [
            'sayung',
            'bonang',
            'mranggen',
            'dempet',
            'mijen',
        ],
        'bandar-lampung' => [
            'sukarame',
            'kedaton',
            'tanjung-karang-pusat',
        ],
        'kota-denpasar' => [
            'denpasar-selatan',
        ],
        'kabupaten-badung' => [
            'kuta-selatan',
            'canggu',
            'kuta',
            'seminyak',
        ],
        'kabupaten-gianyar' => [
            'ubud',
        ],
        'kabupaten-jembrana' => [
            'gilimanuk',
        ],
        'kabupaten-klungkung' => [
            'klungkung',
        ],
    ],
];
