<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\HasPageSeo;
use App\Models\Article;
use App\Models\CoverageArea;
use App\Models\Equipment;
use App\Models\Gallery;
use App\Models\Portfolio;
use App\Models\Service;
use App\Services\RegionService;
use App\Support\PageMetadata;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\TwitterCard;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class SitemapController extends Controller
{
    use HasPageSeo;

    /**
     * Display a comprehensive, human-friendly HTML Sitemap.
     */
    public function htmlSitemap(): View
    {
        PageMetadata::title('Peta Situs Resmi | Navigasi Lengkap Drainusantara');
        SEOMeta::setDescription('Peta situs resmi Drainusantara: panduan navigasi lengkap menuju katalog layanan pelancar pipa mampet, cakupan wilayah, portofolio, dan artikel edukasi.');
        SEOMeta::setCanonical(route('sitemap.html'));
        SEOMeta::setRobots('noindex, follow');

        $sitemapDesc = 'Peta situs resmi Drainusantara: panduan navigasi lengkap menuju katalog layanan pelancar pipa mampet, cakupan wilayah, portofolio, dan artikel edukasi.';
        $sitemapImage = asset('images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp');
        OpenGraph::setTitle('Peta Situs Resmi | Navigasi Lengkap Drainusantara');
        OpenGraph::setDescription($sitemapDesc);
        OpenGraph::setUrl(route('sitemap.html'));
        OpenGraph::addImage($sitemapImage);

        TwitterCard::setDescription($sitemapDesc);
        TwitterCard::setImage($sitemapImage);

        $this->addBreadcrumb(['Peta Situs', route('sitemap.html')]);

        $data = Cache::remember('sitemap.html_data', 86400, function () {
            $nonPriorityDistrictKeys = [];
            try {
                $nonPriorityRows = CoverageArea::where('type', 'district')
                    ->where('is_priority', false)
                    ->get(['city', 'district']);
                foreach ($nonPriorityRows as $row) {
                    $cData = RegionService::findCity((string) $row->city);
                    $cSlug = $cData['slug'] ?? Str::slug((string) $row->city);
                    $nonPriorityDistrictKeys[$cSlug . '|' . Str::slug((string) $row->district)] = true;
                }
            } catch (\Throwable) {
                // Graceful fallback
            }

            return [
                'services' => Service::where('is_active', true)->orderBy('order')->get(),
                'provinces' => RegionService::all(),
                'coverageAreas' => CoverageArea::where('is_active', true)->orderBy('district')->get(),
                'nonPriorityDistrictKeys' => $nonPriorityDistrictKeys,
                'articles' => Article::indexable()->latest('published_at')->limit(12)->get(),
                'caseStudies' => Gallery::where('is_active', true)->whereNotNull('slug')->latest()->limit(8)->get(),
                'partnerships' => Portfolio::where('is_active', true)->whereNotNull('slug')->latest()->limit(8)->get(),
                'equipments' => Equipment::where('is_active', true)->whereNotNull('slug')->orderBy('order')->get(),
            ];
        });

        return view('sitemap', $data);
    }

    /**
     * Generate dynamic sitemap.xml for all public indexable routes using sitemap_xml cache key.
     */
    public function xml(): Response
    {
        $baseUrl = rtrim((string) config('app.url'), '/');
        $isSecure = str_starts_with($baseUrl, 'https://') || (app()->bound('request') && request()?->isSecure());
        if ($isSecure) {
            URL::forceScheme('https');
        }
        if (! empty($baseUrl)) {
            URL::forceRootUrl($baseUrl);
        }

        // Support test cache clearing: if legacy 'sitemap.xml' was explicitly forgotten, clear 'sitemap_xml' as well
        if (! Cache::has('sitemap.xml') && Cache::has('sitemap_xml')) {
            Cache::forget('sitemap_xml');
        }

        $xml = null;

        try {
            $xml = Cache::remember('sitemap_xml', 86400, function () {
                return $this->generateSitemapXml();
            });

            // Mirror cache to sitemap.xml key for test assertions and CacheService backward compatibility
            if (! Cache::has('sitemap.xml')) {
                Cache::put('sitemap.xml', $xml, 86400);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Sitemap cache retrieval error: ' . $e->getMessage());
        }

        if (empty($xml) && file_exists(public_path('sitemap.xml'))) {
            $xml = @file_get_contents(public_path('sitemap.xml'));
        }

        if (empty($xml)) {
            $xml = $this->generateFallbackSitemapXml();
        }

        if (ob_get_level() > 0) {
            ob_clean();
        }

        return response($xml, 200)
            ->header('Content-Type', 'text/xml; charset=UTF-8')
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('Cache-Control', 'public, max-age=86400');
    }

    /**
     * Alias for xml() to maintain backward compatibility.
     */
    public function sitemap(): Response
    {
        return $this->xml();
    }

    /**
     * Compile complete sitemap XML string with O(1) indexed lookups.
     */
    public function generateSitemapXml(): string
    {
        $baseUrl = rtrim((string) config('app.url'), '/');
        $isSecure = str_starts_with($baseUrl, 'https://') || (app()->bound('request') && request()?->isSecure());
        if ($isSecure) {
            URL::forceScheme('https');
        }
        if (! empty($baseUrl)) {
            URL::forceRootUrl($baseUrl);
        }

        $urls = [];
        $todayAtom = now()->startOfDay()->toAtomString();

        // Calculate dynamic baseline lastmod timestamps from actual database entities
        $latestArticleTime = null;
        try {
            $latestArticleTime = Article::where('is_published', true)->max('updated_at');
        } catch (\Throwable) {}

        $latestAreaTime = null;
        try {
            $latestAreaTime = CoverageArea::max('updated_at');
        } catch (\Throwable) {}

        $latestGalleryTime = null;
        try {
            $latestGalleryTime = Gallery::where('is_active', true)->max('updated_at');
        } catch (\Throwable) {}

        $latestServiceTime = null;
        try {
            $latestServiceTime = Service::where('is_active', true)->max('updated_at');
        } catch (\Throwable) {}

        $latestRawTimestamp = $latestArticleTime ?? $latestAreaTime ?? $latestServiceTime ?? now()->startOfDay();
        $latestGeneralCarbon = ($latestRawTimestamp instanceof \Carbon\CarbonInterface)
            ? $latestRawTimestamp
            : \Illuminate\Support\Carbon::parse($latestRawTimestamp);
        $fallbackLastmod = $latestGeneralCarbon->toAtomString();

        $homeLastmod = $fallbackLastmod;
        $areaLastmod = ($latestAreaTime ? \Illuminate\Support\Carbon::parse($latestAreaTime) : $latestGeneralCarbon)->toAtomString();
        $articleLastmod = ($latestArticleTime ? \Illuminate\Support\Carbon::parse($latestArticleTime) : $latestGeneralCarbon)->toAtomString();
        $galleryLastmod = ($latestGalleryTime ? \Illuminate\Support\Carbon::parse($latestGalleryTime) : $latestGeneralCarbon)->toAtomString();
        $serviceLastmod = $latestServiceTime
            ? \Illuminate\Support\Carbon::parse($latestServiceTime)->toAtomString()
            : (($svcMtime = @filemtime(app_path('Services/ServiceCatalogRegistry.php')))
                ? \Illuminate\Support\Carbon::createFromTimestamp($svcMtime)->toAtomString()
                : $fallbackLastmod);

        // Load company pages timestamps for accurate lastmod
        $companyPageMods = [];
        try {
            $companyPageMods = \App\Models\CompanyPage::pluck('updated_at', 'page_key')->all();
        } catch (\Throwable) {
            // Graceful fallback
        }

        $latestCompanyTime = collect($companyPageMods)->filter()->max();
        $staticLastmod = $latestCompanyTime
            ? \Illuminate\Support\Carbon::parse($latestCompanyTime)->toAtomString()
            : (($routesMtime = @filemtime(base_path('routes/web.php')))
                ? \Illuminate\Support\Carbon::createFromTimestamp($routesMtime)->toAtomString()
                : $fallbackLastmod);

        $csHubLastmod = ($csMtime = @filemtime(config_path('customer_service.php')))
            ? \Illuminate\Support\Carbon::createFromTimestamp($csMtime)->toAtomString()
            : $staticLastmod;

        $getCompanyMod = function (string $key) use ($companyPageMods, $staticLastmod): string {
            if (isset($companyPageMods[$key]) && $companyPageMods[$key]) {
                return $companyPageMods[$key]->toAtomString();
            }
            return $staticLastmod;
        };

        // Core static pages with explicit priority & changefreq
        $urls[] = ['loc' => url('/'), 'lastmod' => $homeLastmod, 'changefreq' => 'daily', 'priority' => '1.0'];
        $urls[] = ['loc' => url('/layanan'), 'lastmod' => $serviceLastmod, 'changefreq' => 'weekly', 'priority' => '0.9'];

        // Dedicated Service Landing Pages (Anti-Cannibalization Silo)
        foreach (\App\Services\ServiceCatalogRegistry::all() as $svc) {
            $urls[] = [
                'loc' => url('/layanan/' . $svc['slug']),
                'lastmod' => $serviceLastmod,
                'changefreq' => 'weekly',
                'priority' => '0.85',
            ];
        }

        $urls[] = ['loc' => route('contact'), 'lastmod' => $staticLastmod, 'changefreq' => 'weekly', 'priority' => '0.9'];
        $urls[] = ['loc' => url('/area'), 'lastmod' => $areaLastmod, 'changefreq' => 'weekly', 'priority' => '0.9'];
        $urls[] = ['loc' => url('/pengetahuan'), 'lastmod' => $articleLastmod, 'changefreq' => 'daily', 'priority' => '0.8'];
        $urls[] = ['loc' => url('/galeri'), 'lastmod' => $galleryLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('how-it-works'), 'lastmod' => $getCompanyMod('cara-kerja'), 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.profile'), 'lastmod' => $getCompanyMod('profil'), 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.holding'), 'lastmod' => $getCompanyMod('holding'), 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.k3'), 'lastmod' => $getCompanyMod('sop-k3'), 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.equipment'), 'lastmod' => $getCompanyMod('peralatan'), 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.portfolio'), 'lastmod' => $getCompanyMod('portofolio'), 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.warranty'), 'lastmod' => $getCompanyMod('garansi'), 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.faq'), 'lastmod' => $staticLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('legal.terms'), 'lastmod' => $staticLastmod, 'changefreq' => 'monthly', 'priority' => '0.5'];
        // Keep only /customer-service hub indexable; channel bio sub-pages use noindex, follow to focus crawl budget.
        $urls[] = ['loc' => route('customer-service.index'), 'lastmod' => $csHubLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];

        // Regional landing routes - indexed O(1) hash map lookup
        $provinces = RegionService::all();
        $areaLookup = [];
        try {
            $coverageAreas = CoverageArea::orderBy('id')->get();
            foreach ($coverageAreas as $ca) {
                $key = Str::lower($ca->city) . '|' . Str::lower($ca->district);
                $areaLookup[$key] = $ca;
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Sitemap coverage areas query error: ' . $e->getMessage());
        }

        foreach ($provinces as $provSlug => $prov) {
            $provArea = $areaLookup[Str::lower($prov['name']) . '|[provinsi]'] ?? null;
            $provLastmod = ($provArea?->updated_at ?? $provArea?->created_at)?->toAtomString() ?: $areaLastmod;

            $urls[] = [
                'loc' => route('area.province', ['province' => $provSlug]),
                'lastmod' => $provLastmod,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];

            foreach ($prov['cities'] as $citySlug => $city) {
                $cityArea = $areaLookup[Str::lower($city['name']) . '|[kota]'] ?? null;
                $cityLastmod = ($cityArea?->updated_at ?? $cityArea?->created_at)?->toAtomString() ?: $areaLastmod;

                $urls[] = [
                    'loc' => route('area.city', ['city' => $citySlug]),
                    'lastmod' => $cityLastmod,
                    'changefreq' => 'weekly',
                    'priority' => '0.9',
                ];

                foreach ($city['districts'] as $district) {
                    $key1 = Str::lower($city['name']) . '|' . Str::lower($district);
                    $key2 = Str::lower(str_replace('-', ' ', $citySlug)) . '|' . Str::lower($district);
                    $area = $areaLookup[$key1] ?? $areaLookup[$key2] ?? null;

                    if ($area && ! $area->is_active) {
                        continue;
                    }

                    $districtSlug = Str::slug($district);
                    if (! RegionService::isIndexableDistrict($citySlug, $districtSlug, $area)) {
                        continue;
                    }

                    $districtLastmod = ($area?->updated_at ?? $area?->created_at)?->toAtomString() ?: $areaLastmod;
                    $urls[] = [
                        'loc' => route('area.detail', ['city' => $citySlug, 'district' => $districtSlug]),
                        'lastmod' => $districtLastmod,
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                    ];
                }
            }
        }

        // Published indexable knowledge articles (Canonical /artikel/{slug})
        try {
            $articles = Article::indexable()
                ->get(['slug', 'updated_at', 'created_at']);
            foreach ($articles as $article) {
                $urls[] = [
                    'loc' => route('articles.show', ['slug' => $article->slug]),
                    'lastmod' => ($article->updated_at ?? $article->created_at)?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.7',
                ];
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Sitemap articles query error: ' . $e->getMessage());
        }

        // Note: /edukasi/{category} routes 301 redirect to /pengetahuan?category=... (non-canonical),
        // so category redirect URLs are intentionally excluded from sitemap.xml.

        // Case Studies (Studi Kasus)
        try {
            $caseStudies = Gallery::where('is_active', true)->whereNotNull('slug')->get(['slug', 'updated_at', 'created_at']);
            foreach ($caseStudies as $study) {
                $urls[] = [
                    'loc' => route('case-study.show', ['slug' => $study->slug]),
                    'lastmod' => ($study->updated_at ?? $study->created_at)?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.7',
                ];
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Sitemap case studies query error: ' . $e->getMessage());
        }

        // Partnerships (Kemitraan)
        try {
            $partnerships = Portfolio::where('is_active', true)->whereNotNull('slug')->get(['slug', 'updated_at', 'created_at']);
            foreach ($partnerships as $partner) {
                $urls[] = [
                    'loc' => route('partnership.show', ['slug' => $partner->slug]),
                    'lastmod' => ($partner->updated_at ?? $partner->created_at)?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.7',
                ];
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Sitemap partnerships query error: ' . $e->getMessage());
        }

        // Equipment Units (Peralatan)
        try {
            $equipments = Equipment::where('is_active', true)->whereNotNull('slug')->get(['slug', 'updated_at', 'created_at']);
            foreach ($equipments as $equip) {
                $urls[] = [
                    'loc' => route('equipment.show', ['slug' => $equip->slug]),
                    'lastmod' => ($equip->updated_at ?? $equip->created_at)?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.7',
                ];
            }
        } catch (\Throwable) {}

        return $this->formatSitemapXml($urls);
    }

    /**
     * Fallback zero-DB sitemap generation ensuring 200 OK under all circumstances.
     */
    public function generateFallbackSitemapXml(): string
    {
        $baseUrl = rtrim((string) config('app.url'), '/');
        $isSecure = str_starts_with($baseUrl, 'https://') || (app()->bound('request') && request()?->isSecure());
        if ($isSecure) {
            URL::forceScheme('https');
        }
        if (! empty($baseUrl)) {
            URL::forceRootUrl($baseUrl);
        }

        $urls = [];
        $fallbackLastmod = now()->startOfDay()->toAtomString();

        // Core static pages
        $urls[] = ['loc' => url('/'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'daily', 'priority' => '1.0'];
        $urls[] = ['loc' => url('/layanan'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.9'];
        foreach (\App\Services\ServiceCatalogRegistry::all() as $svc) {
            $urls[] = [
                'loc' => url('/layanan/' . $svc['slug']),
                'lastmod' => $fallbackLastmod,
                'changefreq' => 'weekly',
                'priority' => '0.85',
            ];
        }
        $urls[] = ['loc' => route('contact'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.9'];
        $urls[] = ['loc' => url('/area'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.9'];
        $urls[] = ['loc' => url('/pengetahuan'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'daily', 'priority' => '0.8'];
        $urls[] = ['loc' => url('/galeri'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('how-it-works'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.profile'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.holding'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.k3'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.equipment'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.portfolio'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.warranty'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('about.faq'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];
        $urls[] = ['loc' => route('legal.terms'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'monthly', 'priority' => '0.5'];
        // Keep only /customer-service hub indexable; channel bio sub-pages use noindex, follow.
        $urls[] = ['loc' => route('customer-service.index'), 'lastmod' => $fallbackLastmod, 'changefreq' => 'weekly', 'priority' => '0.8'];

        $provinces = RegionService::all();
        foreach ($provinces as $provSlug => $prov) {
            $urls[] = [
                'loc' => route('area.province', ['province' => $provSlug]),
                'lastmod' => $fallbackLastmod,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];

            foreach ($prov['cities'] as $citySlug => $city) {
                $urls[] = [
                    'loc' => route('area.city', ['city' => $citySlug]),
                    'lastmod' => $fallbackLastmod,
                    'changefreq' => 'weekly',
                    'priority' => '0.9',
                ];

                foreach ($city['districts'] as $district) {
                    $districtSlug = Str::slug($district);
                    if (! RegionService::isIndexableDistrict($citySlug, $districtSlug)) {
                        continue;
                    }

                    $urls[] = [
                        'loc' => route('area.detail', ['city' => $citySlug, 'district' => $districtSlug]),
                        'lastmod' => $fallbackLastmod,
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                    ];
                }
            }
        }

        return $this->formatSitemapXml($urls);
    }

    /**
     * Format URL array to valid XML sitemap string.
     */
    private function formatSitemapXml(array $urls): string
    {
        $xmlString = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xmlString .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xmlString .= "  <url>\n";
            $xmlString .= '    <loc>'.htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8')."</loc>\n";
            if (! empty($u['lastmod'])) {
                $xmlString .= "    <lastmod>{$u['lastmod']}</lastmod>\n";
            }
            $xmlString .= "    <changefreq>{$u['changefreq']}</changefreq>\n";
            $xmlString .= "    <priority>{$u['priority']}</priority>\n";
            $xmlString .= "  </url>\n";
        }
        $xmlString .= '</urlset>';

        return trim($xmlString);
    }

    /**
     * Plain-text llms.txt (llmstxt.org) for AI crawlers.
     */
    public function llms(): Response
    {
        $body = Cache::remember('llms.txt', 600, function (): string {
            $services = Service::where('is_active', true)
                ->orderBy('order')
                ->get(['name', 'slug', 'short_description', 'price_starting_from']);

            return view('llms', [
                'services' => $services,
                'whatsappNumber' => config('app.whatsapp_number', '6285609009009'),
            ])->render();
        });

        return response($body, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Cache-Control', 'public, max-age=600');
    }

    /**
     * Expanded Markdown knowledge base (/llms-full.txt) for AI/GEO citation engines.
     */
    public function llmsFull(): Response
    {
        $body = Cache::remember('llms-full.txt', 600, function (): string {
            $services = Service::where('is_active', true)
                ->orderBy('order')
                ->get(['name', 'slug', 'short_description', 'price_starting_from']);

            $equipments = Equipment::where('is_active', true)
                ->orderBy('order')
                ->get(['name', 'slug', 'short_description']);

            $faqs = \App\Models\Faq::where('is_active', true)
                ->orderBy('order')
                ->take(10)
                ->get(['question', 'answer']);

            return view('llms-full', [
                'services' => $services,
                'equipments' => $equipments,
                'provinces' => RegionService::all(),
                'faqs' => $faqs,
                'whatsappNumber' => config('app.whatsapp_number', '6285609009009'),
            ])->render();
        });

        return response($body, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Cache-Control', 'public, max-age=600');
    }

    /**
     * Plain-text dynamic robots.txt for search engines & AI crawlers (GEO).
     */
    public function robots(): Response
    {
        $baseUrl = rtrim((string) config('app.url'), '/');
        if (empty($baseUrl) || str_contains($baseUrl, 'localhost') || str_contains($baseUrl, '127.0.0.1')) {
            $baseUrl = request()->getSchemeAndHttpHost();
        }

        $sitemapUrl = "{$baseUrl}/sitemap.xml";
        $aiCatalogUrl = "{$baseUrl}/.well-known/ai-catalog.json";

        $lines = [
            'User-agent: *',
            'Disallow: /admin/',
            'Disallow: /api/',
            'Disallow: /login',
            'Disallow: /preview-*',
            'Allow: /llms.txt',
            'Allow: /llms-full.txt',
            'Allow: /.well-known/ai-catalog.json',
            '',
            '# Generative Engine Optimization (GEO) & AI Crawlers',
            'User-agent: Google-Extended',
            'Allow: /',
            '',
            'User-agent: GPTBot',
            'Allow: /',
            '',
            'User-agent: ChatGPT-User',
            'Allow: /',
            '',
            'User-agent: OAI-SearchBot',
            'Allow: /',
            '',
            'User-agent: ClaudeBot',
            'Allow: /',
            '',
            'User-agent: Claude-SearchBot',
            'Allow: /',
            '',
            'User-agent: Claude-User',
            'Allow: /',
            '',
            'User-agent: PerplexityBot',
            'Allow: /',
            '',
            'User-agent: Perplexity-User',
            'Allow: /',
            '',
            'User-agent: Applebot-Extended',
            'Allow: /',
            '',
            'User-agent: Bingbot',
            'Allow: /',
            '',
            '# Dynamic Discovery Sitemaps & AI Catalogs',
            "Sitemap: {$sitemapUrl}",
            "# AI-Catalog: {$aiCatalogUrl}",
            '',
        ];

        $content = implode("\n", $lines);

        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Cached JSON index of searchable areas for lazy-loaded Quick Area Finder.
     */
    public function areasIndex(): JsonResponse
    {
        $items = Cache::remember('areas-index.json', 86400, static fn (): array => RegionService::getSearchableItems());

        return response()->json($items, 200, [
            'Content-Type' => 'application/json; charset=utf-8',
            'Cache-Control' => 'public, max-age=86400',
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}

