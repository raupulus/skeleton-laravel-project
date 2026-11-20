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
        // Cargar secciones y slides de la zona home desde caché determinista (invalidada en eventos de modelo)
        $sections = Cache::remember('sections_home', 3600, static fn () => Section::forZone('home')->get());
        $slides = Cache::remember('slides_home', 3600, static fn () => Slide::forZone('home')->get());

        // Obtener los últimos 6 posts publicados con sus categorías (eager loading para evitar N+1)
        $latestPosts = Post::publishedAndActive()
            ->with('categories:id,slug,name')
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        // Configurar meta tags SEO con los datos del sitio
        $seo->setTitle(setting('site_title', config('app.name')))
            ->setDescription(setting('site_description', ''));

        return view('home', compact('sections', 'slides', 'latestPosts', 'seo'));
    }
}
