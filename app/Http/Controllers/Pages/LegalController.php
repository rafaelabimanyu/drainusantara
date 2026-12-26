<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Support\PageMetadata;
use Artesaos\SEOTools\Facades\JsonLdMulti;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\TwitterCard;
use Illuminate\Contracts\View\View;

class LegalController extends Controller
{
    /**
     * Display the Privacy Policy page.
     */
    public function privacy(): View
    {
        $description = 'Kebijakan privasi resmi Drainusantara PT JAWA JAYA GROUP. Komitmen perlindungan data pelanggan, kerahasiaan informasi kontak, dan keamanan privasi layanan.';
        $image = asset('images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp');

        PageMetadata::title('Kebijakan Privasi (Privacy Policy)');
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('legal.privacy'));
        SEOMeta::setRobots('noindex, follow');

        OpenGraph::setDescription($description);
        OpenGraph::setUrl(route('legal.privacy'));
        OpenGraph::addImage($image);

        TwitterCard::setDescription($description);
        TwitterCard::setImage($image);

        JsonLdMulti::setTitle('Kebijakan Privasi (Privacy Policy) - Drainusantara');
        JsonLdMulti::setDescription($description);
        JsonLdMulti::setType('WebPage');

        return view('legal.privacy');
    }

    /**
     * Display the Terms of Service page.
     */
    public function terms(): View
    {
        $description = 'Syarat dan ketentuan resmi pengerjaan saluran pipa mampet Drainusantara PT JAWA JAYA GROUP. Standar mekanis tanpa bongkar, ketentuan garansi 30 hari, dan transparansi biaya.';
        $image = asset('images/drainusantara-jasa-saluran-pipa-mampet-teknisi-profesional.webp');

        PageMetadata::title('Syarat & Ketentuan Layanan (Terms of Service)');
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(route('legal.terms'));

        OpenGraph::setDescription($description);
        OpenGraph::setUrl(route('legal.terms'));
        OpenGraph::addImage($image);

        TwitterCard::setDescription($description);
        TwitterCard::setImage($image);

        JsonLdMulti::setTitle('Syarat & Ketentuan Layanan (Terms of Service) - Drainusantara');
        JsonLdMulti::setDescription($description);
        JsonLdMulti::setType('WebPage');

        return view('legal.terms');
    }
}

