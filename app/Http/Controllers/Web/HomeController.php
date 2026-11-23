<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Section;
use App\Models\Slide;
use App\Services\SeoService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;

/**
 * Controlador para la página de inicio del sitio web.
 * Carga las secciones dinámicas, slides y últimos posts publicados.
 */
class HomeController extends Controller
{
    /**
     * Muestra la página principal del sitio.
     *
     * @param  SeoService  $seo  Servicio para gestión de meta tags SEO
     * @return View Vista de la página de inicio
     */
    public function index(SeoService $seo): View
    {
        // Cargar filas escalares desde caché (compatible con serializable_classes=false) e hidratar modelos
        /** @var array<int, array<string, mixed>> $sectionRows */
        $sectionRows = Cache::remember(
            'sections_home',
            3600,
            static fn (): array => Section::forZone('home')->toBase()->get()->map(static fn (object $row): array => (array) $row)->all()
        );
        $sections = Section::hydrate($sectionRows);

        /** @var array<int, array<string, mixed>> $slideRows */
        $slideRows = Cache::remember(
            'slides_home',
            3600,
            static fn (): array => Slide::forZone('home')->toBase()->get()->map(static fn (object $row): array => (array) $row)->all()
        );
        $slides = Slide::hydrate($slideRows);

        // Obtener los últimos 6 posts publicados con sus categorías y portadas (eager loading para evitar N+1)
        $latestPosts = Post::publishedAndActive()
            ->with(['categories:id,slug,name', 'files.thumbnails'])
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        // Configurar meta tags SEO con los datos del sitio
        $seo->setTitle(setting('site_title', config('app.name')))
            ->setDescription(setting('site_description', ''));

        return view('home', compact('sections', 'slides', 'latestPosts', 'seo'));
    }
}
