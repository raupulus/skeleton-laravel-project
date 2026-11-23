<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Section;
use App\Services\SeoService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Controlador consolidado para las páginas corporativas y legales del sitio:
 * About, Privacy, Cookies y Terms. Carga contenido desde Page (con respaldo en Section).
 */
class StaticPageController extends Controller
{
    /**
     * Muestra la página "Sobre nosotros".
     */
    public function about(SeoService $seo): View
    {
        return $this->renderStaticPage(
            slug: 'about',
            viewName: 'about',
            titleKey: 'messages.about',
            descriptionKey: 'messages.about_seo_description',
            routeUrl: route('about'),
            seo: $seo,
            noindex: false,
        );
    }

    /**
     * Muestra la página de Política de Privacidad.
     */
    public function privacy(SeoService $seo): View
    {
        return $this->renderStaticPage(
            slug: 'privacy',
            viewName: 'privacy',
            titleKey: 'messages.privacy',
            descriptionKey: 'messages.privacy_seo_description',
            routeUrl: route('privacy'),
            seo: $seo,
            noindex: true,
        );
    }

    /**
     * Muestra la página de Política de Cookies.
     */
    public function cookies(SeoService $seo): View
    {
        return $this->renderStaticPage(
            slug: 'cookies',
            viewName: 'cookies',
            titleKey: 'messages.cookies',
            descriptionKey: 'messages.cookies_seo_description',
            routeUrl: route('cookies'),
            seo: $seo,
            noindex: true,
        );
    }

    /**
     * Muestra la página de Términos y Condiciones.
     */
    public function terms(SeoService $seo): View
    {
        return $this->renderStaticPage(
            slug: 'terms',
            viewName: 'terms',
            titleKey: 'messages.terms',
            descriptionKey: 'messages.terms_seo_description',
            routeUrl: route('terms'),
            seo: $seo,
            noindex: true,
        );
    }

    /**
     * Resuelve el contenido desde Page (slug canónico) o Section (zona homónima) y configura el SEO.
     */
    private function renderStaticPage(
        string $slug,
        string $viewName,
        string $titleKey,
        string $descriptionKey,
        string $routeUrl,
        SeoService $seo,
        bool $noindex,
    ): View {
        $page = Page::where('slug', $slug)
            ->with(['user:id,name', 'files.thumbnails', 'tags'])
            ->publishedAndActive()
            ->first();

        /** @var array<int, array<string, mixed>> $sectionRows */
        $sectionRows = Cache::remember(
            'sections_'.$slug,
            3600,
            static fn (): array => Section::forZone($slug)->toBase()->get()->map(static fn (object $row): array => (array) $row)->all()
        );
        /** @var Collection<int, Section> $sections */
        $sections = Section::hydrate($sectionRows);

        $fallbackLabel = (string) __($titleKey);
        $siteTitle = (string) setting('site_title', config('app.name'));

        $seo->setTitle($fallbackLabel.' - '.$siteTitle)
            ->setDescription((string) __($descriptionKey));

        if ($page !== null) {
            $seo->fromModel($page);
        }

        $seo->setUrl($routeUrl)
            ->setBreadcrumbs([
                ['name' => (string) __('messages.home'), 'url' => route('home')],
                ['name' => $page ? ((string) $page->title ?: $fallbackLabel) : $fallbackLabel, 'url' => $routeUrl],
            ]);

        if ($noindex) {
            $seo->setRobots('noindex,follow');
        }

        return view($viewName, compact('page', 'sections', 'seo'));
    }
}
