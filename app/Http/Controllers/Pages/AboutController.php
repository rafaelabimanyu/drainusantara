<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\HasPageSeo;
use App\Models\CompanyPage;
use App\Models\Equipment;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\Staff;
use App\Support\PageMetadata;
use Artesaos\SEOTools\Facades\JsonLdMulti;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\TwitterCard;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AboutController extends Controller
{
    use HasPageSeo;

    /**
     * Redirect /tentang-kami to canonical /tentang-kami/profil page.
     */
    public function about(): RedirectResponse
    {
        return redirect()->route('about.profile', [], 301);
    }

    /**
     * Sub-Page 1: Profil Perusahaan
     */
    public function aboutProfile(): View
    {
        $companyPage = CompanyPage::getByKey('profil');

        PageMetadata::title($companyPage->meta_title ?: 'Profil Perusahaan: Spesialis Pipa Tanpa Bongkar');
        SEOMeta::setDescription($companyPage->meta_description ?: 'Profil resmi Drainusantara: spesialis pelancaran pipa mampet tanpa bongkar keramik berstandar mutu tinggi, integritas teknis, dan jaminan garansi 30 hari.');
        SEOMeta::setCanonical(route('about.profile'));

        OpenGraph::setDescription($companyPage->meta_description ?: 'Mengenal integritas, visi, misi, dan pilar keunggulan teknik Drainusantara dalam melayani perumahan dan komersial.');
        OpenGraph::setUrl(route('about.profile'));
        OpenGraph::addImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        TwitterCard::setDescription($companyPage->meta_description ?: 'Spesialis pelancaran pipa mampet tanpa bongkar keramik bergaransi 30 hari.');
        TwitterCard::setImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        JsonLdMulti::setTitle($companyPage->meta_title ?: 'Profil Perusahaan Drainusantara');
        JsonLdMulti::setType('AboutPage');
        $this->addAboutBreadcrumb('Profil Perusahaan', 'about.profile');

        $staffMembers = Cache::remember('staff.all_active', 86400, function () {
            return Staff::where('is_active', true)
                ->orderBy('order')
                ->latest('id')
                ->get();
        });

        return view('about.profile', compact('staffMembers', 'companyPage'));
    }

    /**
     * Sub-Page 2: Struktur Entitas Induk PT Jawa Jaya Group
     */
    public function aboutHolding(): View
    {
        $companyPage = CompanyPage::getByKey('holding');

        PageMetadata::title($companyPage->meta_title ?: 'Struktur Entitas Induk PT Jawa Jaya Group');
        SEOMeta::setDescription($companyPage->meta_description ?: 'Drainusantara bernaung di bawah entitas induk PT Jawa Jaya Group. Sinergi rantai pasok mesin mekanik, kendali mutu, dan standarisasi operasional terpadu.');
        SEOMeta::setCanonical(route('about.holding'));

        OpenGraph::setDescription($companyPage->meta_description ?: 'Fondasi korporasi kokoh di bawah naungan PT Jawa Jaya Group dengan jaringan logistik armada dan pengawasan mutu sanitasi.');
        OpenGraph::setUrl(route('about.holding'));
        OpenGraph::addImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        TwitterCard::setDescription($companyPage->meta_description ?: 'Ekosistem perseroan induk sanitasi dan drainase modern di Indonesia.');
        TwitterCard::setImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        JsonLdMulti::setTitle($companyPage->meta_title ?: 'Struktur Induk PT Jawa Jaya Group - Drainusantara');
        JsonLdMulti::setType('AboutPage');
        $this->addAboutBreadcrumb('Induk PT Jawa Jaya Group', 'about.holding');

        return view('about.holding', compact('companyPage'));
    }

    /**
     * Sub-Page 3: Standar Operasional Prosedur (SOP) K3
     */
    public function aboutK3(): View
    {
        $companyPage = CompanyPage::getByKey('sop-k3');

        PageMetadata::title($companyPage->meta_title ?: 'Standar SOP K3 & Higienitas Teknisi');
        SEOMeta::setDescription($companyPage->meta_description ?: 'Protokol K3 resmi teknisi Drainusantara: pemakaian APD steril, cover sepatu saat masuk hunian, keamanan kelistrikan GFCI, dan uji alir sanitasi.');
        SEOMeta::setCanonical(route('about.k3'));

        OpenGraph::setDescription($companyPage->meta_description ?: 'Disiplin keselamatan kerja dan perlindungan sanitasi ruangan konsumen pada setiap penanganan pipa.');
        OpenGraph::setUrl(route('about.k3'));
        OpenGraph::addImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        TwitterCard::setDescription($companyPage->meta_description ?: 'Protokol higienis, cover sepatu, sarung tangan nitril, dan keamanan kelistrikan.');
        TwitterCard::setImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        JsonLdMulti::setTitle($companyPage->meta_title ?: 'Standar SOP K3 Teknisi - Drainusantara');
        JsonLdMulti::setType('AboutPage');
        $this->addAboutBreadcrumb('SOP K3', 'about.k3');

        return view('about.sop-k3', compact('companyPage'));
    }

    /**
     * Sub-Page 4: Peralatan & Teknologi
     */
    public function aboutEquipment(): View
    {
        $companyPage = CompanyPage::getByKey('peralatan');

        PageMetadata::title($companyPage->meta_title ?: 'Peralatan & Teknologi Mesin Pipa Modern');
        SEOMeta::setDescription($companyPage->meta_description ?: 'Spesifikasi mesin drain rooter Ridgid spiral baja rotary, kamera inspeksi visual CCTV IP68 jangkauan 30 meter, dan water jetting pembersih grease trap.');
        SEOMeta::setCanonical(route('about.equipment'));

        OpenGraph::setDescription($companyPage->meta_description ?: 'Teknologi mekanis spiral baja elastis dan visualisasi kondisi internal pipa dengan kamera endoskopi digital.');
        OpenGraph::setUrl(route('about.equipment'));
        OpenGraph::addImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        TwitterCard::setDescription($companyPage->meta_description ?: 'Mesin spiral Ridgid K-50/K-60 dan kamera pipa CCTV IP68.');
        TwitterCard::setImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        JsonLdMulti::setTitle($companyPage->meta_title ?: 'Peralatan & Teknologi - Drainusantara');
        JsonLdMulti::setType('AboutPage');
        $this->addAboutBreadcrumb('Peralatan & Teknologi', 'about.equipment');

        $equipments = Cache::remember('equipments.all_active', 86400, function () {
            return Equipment::where('is_active', true)->orderBy('order')->get();
        });

        return view('about.equipment', compact('equipments', 'companyPage'));
    }

    /**
     * Map legacy equipment slugs (seeded/historical URLs) to current canonical equipment slugs.
     *
     * @var array<string, string>
     */
    private const LEGACY_EQUIPMENT_SLUG_MAP = [
        'kamera-cctv-endoskopi-pipa-ip68-30-meter' => 'kamera-inspeksi-saluran-pipa',
        'mesin-drain-rooter-spiral-baja-rotary-ridgid-k-50-k-60' => 'mesin-drain-cleaner-spiral-rotary',
        'set-4-jenis-mata-pemotong-spiral-baja-modular' => 'set-mata-bor-pisau-spiral-drain-cleaner',
        'unit-pembersih-saluran-high-pressure-hydro-jetting' => 'mesin-hydro-jetting-tekanan-tinggi',
        'mesin-rooter-ridgid-k-50-cable-spiral' => 'mesin-drain-cleaner-spiral-rotary',
        'inspeksi-kamera-cctv-pipa-saluran' => 'kamera-inspeksi-saluran-pipa',
        'high-pressure-hydro-jetting-unit' => 'mesin-hydro-jetting-tekanan-tinggi',
    ];

    /**
     * Sub-Page: Detail Spesifikasi Mesin & Peralatan
     */
    public function equipmentDetail(string $slug): View|RedirectResponse
    {
        $cacheKey = 'equipment_'.$slug;
        $equipment = Cache::get($cacheKey);

        if (! $equipment instanceof Equipment) {
            $equipment = Equipment::where('slug', $slug)
                ->where('is_active', true)
                ->with(['galleries' => function ($query) {
                    $query->where('is_active', true);
                }])
                ->first();

            if ($equipment) {
                Cache::put($cacheKey, $equipment, 86400);
            }
        }

        if (! $equipment) {
            $canonicalSlug = self::LEGACY_EQUIPMENT_SLUG_MAP[$slug] ?? null;

            if ($canonicalSlug && Equipment::where('slug', $canonicalSlug)->where('is_active', true)->exists()) {
                return redirect()->route('equipment.show', ['slug' => $canonicalSlug], 301);
            }

            abort(404);
        }

        $relatedEquipments = Equipment::where('is_active', true)
            ->where('id', '!=', $equipment->id)
            ->orderBy('order')
            ->take(3)
            ->get();

        $canonicalUrl = route('equipment.show', $slug);
        $pageTitle = $equipment->name.' | Spesifikasi & Teknologi';
        $metaDescription = $equipment->short_description 
            ?: Str::limit(strip_tags((string) ($equipment->description ?? '')), 160)
            ?: "Spesifikasi teknis unit {$equipment->name} armada Drainusantara untuk pelancaran saluran pipa mampet tanpa bongkar.";

        PageMetadata::title($pageTitle);
        SEOMeta::setDescription($metaDescription);
        SEOMeta::setCanonical($canonicalUrl);

        $imageUrl = $equipment->image ? asset($equipment->image) : asset('images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp');

        OpenGraph::setTitle($pageTitle.' Drainusantara');
        OpenGraph::setDescription($metaDescription);
        OpenGraph::setUrl($canonicalUrl);
        OpenGraph::addProperty('type', 'website');
        OpenGraph::addImage($imageUrl);

        TwitterCard::setTitle($pageTitle.' Drainusantara');
        TwitterCard::setDescription($metaDescription);
        TwitterCard::setImage($imageUrl);

        JsonLdMulti::setType('Plumber');
        JsonLdMulti::setTitle('Drainusantara - '.$equipment->name);
        JsonLdMulti::setDescription($metaDescription);
        JsonLdMulti::addValues([
            '@id' => url('/#organization'),
            'name' => 'Drainusantara',
            'legalName' => 'PT Jawa Jaya Group',
            'url' => url('/'),
            'image' => $imageUrl,
            'telephone' => $this->formatInternationalPhone(),
            'email' => (string) config('services.company.email', 'drainusantara@gmail.com'),
            'address' => $this->getHeadquartersAddress(),
            'geo' => $this->getHeadquartersGeo(),
            'priceRange' => \App\Models\SiteSetting::schemaPriceRange(400000),
            'sameAs' => $this->getSameAsUrls(),
            'areaServed' => $this->getAllProvinceNames(),
        ]);

        $serviceJsonLd = JsonLdMulti::newJsonLd();
        $serviceJsonLd->setType('Service');
        $serviceJsonLd->addValues([
            '@id' => $canonicalUrl.'#service',
            'name' => "Layanan Pelancaran Pipa dengan {$equipment->name}",
            'serviceType' => 'Plumbing Service',
            'description' => $metaDescription,
            'url' => $canonicalUrl,
            'image' => $imageUrl,
            'provider' => ['@id' => url('/#organization')],
            'areaServed' => $this->getAllProvinceNames(),
        ]);

        $this->addBreadcrumb(
            ['Tentang Kami', route('about.profile')],
            ['Peralatan & Teknologi', route('about.equipment')],
            [$equipment->name, $canonicalUrl]
        );

        return view('about.equipment-detail', compact('equipment', 'relatedEquipments'));
    }

    /**
     * Sub-Page 5: Klien & Portofolio Rekam Jejak
     */
    public function aboutPortfolio(): View
    {
        $companyPage = CompanyPage::getByKey('kemitraan');

        PageMetadata::title($companyPage->meta_title ?: 'Klien & Portofolio Proyek B2B');
        SEOMeta::setDescription($companyPage->meta_description ?: 'Daftar portofolio klien komersial B2B dan hunian residensial Drainusantara: restoran F&B, hotel bintang, food court, ruko, dan gedung perkantoran.');
        SEOMeta::setCanonical(route('about.portfolio'));

        OpenGraph::setDescription($companyPage->meta_description ?: 'Kepercayaan puluhan entitas komersial F&B dan perhotelan terhadap solusi drainase tanpa bongkar keramik.');
        OpenGraph::setUrl(route('about.portfolio'));
        OpenGraph::addImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        TwitterCard::setDescription($companyPage->meta_description ?: 'Portofolio pembersihan pipa dan grease trap resto, hotel, dan gedung komersial.');
        TwitterCard::setImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        JsonLdMulti::setTitle($companyPage->meta_title ?: 'Klien & Portofolio Proyek - Drainusantara');
        JsonLdMulti::setType('AboutPage');
        $this->addAboutBreadcrumb('Klien & Portofolio', 'about.portfolio');

        $portfolios = Cache::remember('landing.portfolios', 86400, function () {
            return Portfolio::where('is_active', true)
                ->orderBy('order')
                ->get();
        });

        return view('about.portfolio', compact('portfolios', 'companyPage'));
    }

    /**
     * Sub-Page 6: Ketentuan Garansi 30 Hari Kalender
     */
    public function aboutWarranty(): View
    {
        $companyPage = CompanyPage::getByKey('garansi');

        PageMetadata::title($companyPage->meta_title ?: 'Ketentuan Resmi Garansi 30 Hari Kalender');
        SEOMeta::setDescription($companyPage->meta_description ?: 'Syarat dan ketentuan resmi jaminan garansi 30 hari kalender Drainusantara, komitmen No Cure No Pay, serta alur klaim kunjungan ulang bebas biaya.');
        SEOMeta::setCanonical(route('about.warranty'));

        OpenGraph::setDescription($companyPage->meta_description ?: 'Perlindungan purna jual nyata: nota digital resmi, komitmen No Cure No Pay, dan respon klaim prioritas.');
        OpenGraph::setUrl(route('about.warranty'));
        OpenGraph::addImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        TwitterCard::setDescription($companyPage->meta_description ?: 'Jaminan garansi 30 hari kalender dan komitmen No Cure No Pay.');
        TwitterCard::setImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        JsonLdMulti::setTitle($companyPage->meta_title ?: 'Ketentuan Resmi Garansi 30 Hari - Drainusantara');
        JsonLdMulti::setType('AboutPage');
        $this->addAboutBreadcrumb('Ketentuan Garansi', 'about.warranty');

        return view('about.warranty', compact('companyPage'));
    }

    /**
     * Sub-Page 7: FAQ (Tanya Jawab Seputar Layanan)
     */
    public function aboutFaq(): View
    {
        PageMetadata::title('Tanya Jawab (FAQ) Pelancaran Pipa');
        SEOMeta::setDescription('Kumpulan tanya jawab teknis: mengapa soda api merusak pipa PVC, durasi pengerjaan rooter spiral, transparansi biaya, dan cara klaim garansi.');
        SEOMeta::setCanonical(route('about.faq'));

        OpenGraph::setDescription('Informasi transparan seputar metode pengerjaan tanpa bongkar keramik, peralatan, dan jaminan keamanan sanitasi.');
        OpenGraph::setUrl(route('about.faq'));
        OpenGraph::addImage(asset('images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        TwitterCard::setDescription('Tanya jawab teknis seputar pelancaran pipa tanpa bongkar keramik.');
        TwitterCard::setImage(asset('images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        $rawFaqs = Faq::active()->ordered()->get();
        if ($rawFaqs->isEmpty()) {
            $faqs = [
                [
                    'id' => 1,
                    'category' => 'teknis',
                    'question' => 'Apakah benar proses pengerjaan 100% tanpa membongkar keramik lantai atau dinding?',
                    'answer' => 'Benar 100%. Teknisi Drainusantara menggunakan unit mesin spiral rotary Ridgid dengan kabel baja lentur berkecepatan putar terukur serta nozel Hydro-Jetting bertekanan air. Akses pengerjaan langsung melalui lubang afur wastafel, floor drain, kloset, atau bak kontrol eksisting sehingga ubin keramik dan struktur dinding Anda tetap utuh.',
                ],
                [
                    'id' => 2,
                    'category' => 'teknis',
                    'question' => 'Mengapa pemakaian soda api sangat dilarang keras untuk pipa pembuangan PVC?',
                    'answer' => 'Soda api memicu reaksi eksotermik panas ekstrem hingga di atas 90°C yang melunakkan pipa PVC dan merusak sambungan lem elbow. Selain itu, residu kimianya akan mengalami saponifikasi dan mengeras menjadi kerak kapur padat seperti batu semen.',
                ],
                [
                    'id' => 3,
                    'category' => 'durasi',
                    'question' => 'Berapa lama rata-rata durasi pengerjaan pelancaran saluran pipa?',
                    'answer' => config('service_facts.duration_answer'),
                ],
                [
                    'id' => 4,
                    'category' => 'biaya',
                    'question' => 'Bagaimana sistem penentuan biaya jasa dan apakah ada risiko biaya tersembunyi?',
                    'answer' => 'Drainusantara menerapkan sistem harga transparan berdasarkan jenis titik saluran dan estimasi panjang jangkauan meteran pipa. Seluruh rincian biaya dikonfirmasi di awal dengan komitmen No Cure No Pay.',
                ],
                [
                    'id' => 5,
                    'category' => 'garansi',
                    'question' => 'Bagaimana prosedur dan ketentuan klaim garansi 30 hari resmi?',
                    'answer' => 'Setiap pengerjaan dilengkapi nota digital resmi berstempel. Cukup hubungi WhatsApp Customer Care jika terjadi kendala pada titik yang sama dalam 30 hari kalender untuk kunjungan ulang 100% gratis.',
                ],
            ];
        } else {
            $faqs = $rawFaqs->map(fn ($item) => [
                'id' => $item->id,
                'category' => $item->category,
                'question' => $item->question,
                'answer' => $item->answer,
            ])->all();
        }

        JsonLdMulti::setTitle('Tanya Jawab (FAQ) - Drainusantara');
        JsonLdMulti::setType('FAQPage');
        JsonLdMulti::addValues([
            'mainEntity' => array_map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ], $faqs),
        ]);

        $this->addAboutBreadcrumb('FAQ', 'about.faq');
        $categories = Faq::categories();

        return view('about.faq', compact('faqs', 'categories'));
    }

    /**
     * Sub-Page / Standalone Page: Cara Kerja & Standar Proses Non-Destruktif
     */
    public function howItWorks(): View
    {
        $companyPage = CompanyPage::getByKey('cara-kerja');

        PageMetadata::title($companyPage->meta_title ?: 'Cara Kerja & Proses Pelancaran Pipa Tanpa Bongkar');
        SEOMeta::setDescription($companyPage->meta_description ?: 'Pelajari 5 tahap proses kerja mekanis Drainusantara: deteksi CCTV endoskopi, penetrasi spiral baja Ridgid, pengikisan kerak pipa, uji alir debit air, dan garansi 30 hari.');
        SEOMeta::setCanonical(route('how-it-works'));

        OpenGraph::setDescription($companyPage->meta_description ?: 'Standar kerja profesional 100% mekanis tanpa bongkar keramik lantai dan bebas soda api korosif.');
        OpenGraph::setUrl(route('how-it-works'));
        OpenGraph::addImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        TwitterCard::setDescription($companyPage->meta_description ?: 'Metodologi sistematis penanganan saluran pipa mampet tanpa bongkar bergaransi 30 hari.');
        TwitterCard::setImage(asset($companyPage->hero_image ?: 'images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp'));

        JsonLdMulti::setTitle($companyPage->meta_title ?: 'Cara Kerja & Standar Proses Pelancaran Pipa - Drainusantara');
        JsonLdMulti::setType('HowTo');
        JsonLdMulti::addValues([
            'name' => $companyPage->meta_title ?: 'Cara Kerja & Standar Proses Pelancaran Pipa Tanpa Bongkar',
            'description' => '5 tahapan sistematis rekayasa sanitasi mekanis non-destruktif pelancaran saluran pipa mampet tanpa bongkar keramik bergaransi 30 hari.',
            'step' => [
                [
                    '@type' => 'HowToStep',
                    'position' => 1,
                    'name' => 'Diagnosa & Inspeksi Visual Endoskopi CCTV IP68',
                    'text' => 'Teknisi memasukkan kabel probe kamera endoskopi waterproof IP68 ke dalam lubang pipa pembuangan untuk memetakan posisi sumbatan dan mendeteksi kondisi internal pipa.',
                    'url' => route('how-it-works') . '#langkah-1',
                ],
                [
                    '@type' => 'HowToStep',
                    'position' => 2,
                    'name' => 'Penetrasi Spiral Baja Lentur (Ridgid Rotary Rooter)',
                    'text' => 'Kabel spiral baja fleksibel diputar oleh mesin elektrik dengan torsi terukur, meliuk aman mengikuti lekukan leher angsa dan pipa PVC 90 derajat tanpa merusak fitting.',
                    'url' => route('how-it-works') . '#langkah-2',
                ],
                [
                    '@type' => 'HowToStep',
                    'position' => 3,
                    'name' => 'Pengikisan Kerak Lemak & Ekstraksi Sumbatan',
                    'text' => 'Ujung spiral dipasangi mata pisau pemotong khusus untuk mengikis lemak beku, memotong serat akar pohon, atau menarik gumpalan rambut dan kain keluar dari pipa.',
                    'url' => route('how-it-works') . '#langkah-3',
                ],
                [
                    '@type' => 'HowToStep',
                    'position' => 4,
                    'name' => 'Pembilasan Debit Air Deras (Flushing) & Uji Alir Bersama',
                    'text' => 'Mengalirkan debit air deras secara bersamaan dengan pemilik hunian untuk memverifikasi laju aliran air lancar sempurna di bak kontrol pembuangan akhir.',
                    'url' => route('how-it-works') . '#langkah-4',
                ],
                [
                    '@type' => 'HowToStep',
                    'position' => 5,
                    'name' => 'Sanitasi Area Kerja & Penerbitan Surat Garansi 30 Hari',
                    'text' => 'Membersihkan dan mendisinfeksi area kerja pasca operasional serta menerbitkan dokumen surat garansi fisik resmi 30 hari kalender.',
                    'url' => route('how-it-works') . '#langkah-5',
                ],
            ],
        ]);
        $this->addAboutBreadcrumb('Cara Kerja & Proses', 'how-it-works');

        $contextualWaMsg = 'Halo Tim Drainusantara, saya ingin konsultasi standar pengerjaan pelancaran pipa tanpa bongkar.';
        $contextualWaUrl = 'https://wa.me/' . (config('app.whatsapp_number') ?: '6285609009009') . '?text=' . rawurlencode($contextualWaMsg);

        return view('about.how-it-works', compact('companyPage', 'contextualWaMsg', 'contextualWaUrl'));
    }
}

