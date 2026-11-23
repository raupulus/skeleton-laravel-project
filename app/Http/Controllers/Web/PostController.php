<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Services\SeoService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Controlador para las vistas públicas del blog (listado con filtros y detalle de posts).
 */
class PostController extends Controller
{
    /**
     * Muestra el listado paginado de posts publicados con filtro por categoría y búsqueda textual.
     *
     * @param  Request  $request  Petición HTTP con filtros opcionales (?category=, ?q=, ?page=)
     * @param  SeoService  $seo  Servicio para gestión de meta tags SEO
     * @return View Vista del listado de posts
     */
    public function index(Request $request, SeoService $seo): View
    {
        $categorySlug = trim((string) $request->query('category', ''));
        $searchQuery = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $locale = in_array(app()->getLocale(), (array) config('locales.available', ['es', 'en']), true)
            ? app()->getLocale()
            : 'es';

        $query = Post::publishedAndActive()
            ->with(['categories:id,slug,name', 'files.thumbnails']);

        if ($categorySlug !== '') {
            $query->whereHas('categories', static function (Builder $categoryQuery) use ($categorySlug): void {
                $categoryQuery->where('slug', $categorySlug)->where('is_active', true);
            });
        }

        if ($searchQuery !== '') {
            $escaped = addcslashes($searchQuery, '%_\\');
            $likePattern = '%'.$escaped.'%';

            $query->where(static function (Builder $searchBuilder) use ($locale, $likePattern): void {
                $searchBuilder
                    ->whereRaw("COALESCE(NULLIF(title->>?, ''), title->>'es', '') ILIKE ?", [$locale, $likePattern])
                    ->orWhereRaw("COALESCE(NULLIF(excerpt->>?, ''), excerpt->>'es', '') ILIKE ?", [$locale, $likePattern])
                    ->orWhereRaw("COALESCE(NULLIF(content->>?, ''), content->>'es', '') ILIKE ?", [$locale, $likePattern]);
            });
        }

        $posts = $query->orderByDesc('published_at')
            ->paginate(12)
            ->withQueryString();

        // Devolver 404 en páginas fuera de rango para evitar contenido vacío indexado
        if ($request->integer('page', 1) > 1 && $posts->isEmpty()) {
            abort(404);
        }

        $categories = Category::active()
            ->whereHas('posts', static fn (Builder $postQuery) => $postQuery->publishedAndActive())
            ->ordered()
            ->get(['id', 'slug', 'name']);

        $currentPage = $posts->currentPage();
        $siteTitle = (string) setting('site_title', config('app.name'));
        $baseTitle = __('messages.blog').' - '.$siteTitle;
        $title = $currentPage > 1
            ? __('messages.blog').' ('.__('messages.page_number', ['page' => $currentPage]).') - '.$siteTitle
            : $baseTitle;

        $canonicalUrl = ($currentPage > 1 || $categorySlug !== '' || $searchQuery !== '')
            ? $posts->url($currentPage)
            : route('blog.index');

        $seo->setTitle($title)
            ->setDescription(__('messages.blog_seo_description'))
            ->setUrl($canonicalUrl)
            ->setBreadcrumbs([
                ['name' => (string) __('messages.home'), 'url' => route('home')],
                ['name' => (string) __('messages.blog'), 'url' => route('blog.index')],
            ]);

        if ($searchQuery !== '') {
            $seo->setRobots('noindex,follow');
        }

        return view('posts.index', compact('posts', 'categories', 'categorySlug', 'searchQuery', 'seo'));
    }

    /**
     * Muestra el detalle de un post específico por su slug.
     * Devuelve 404 si el post no existe, no está publicado o no está activo.
     *
     * @param  string  $slug  El slug del post
     * @param  SeoService  $seo  Servicio para gestión de meta tags SEO
     * @return View Vista del detalle del post
     */
    public function show(string $slug, SeoService $seo): View
    {
        $post = Post::where('slug', $slug)
            ->publishedAndActive()
            ->with(['categories:id,slug,name', 'tags:id,slug,name', 'user:id,name', 'files.thumbnails'])
            ->firstOrFail();

        $seo->fromModel($post)
            ->setType('article')
            ->setUrl(route('blog.show', $post->slug))
            ->setBreadcrumbs([
                ['name' => (string) __('messages.home'), 'url' => route('home')],
                ['name' => (string) __('messages.blog'), 'url' => route('blog.index')],
                ['name' => (string) $post->title, 'url' => route('blog.show', $post->slug)],
            ]);

        return view('posts.show', compact('post', 'seo'));
    }
}
