@php
    $seoInstance = isset($seo) && $seo instanceof \App\Services\SeoService ? $seo : app(\App\Services\SeoService::class);
    $seoData = $seoInstance->toArray();
    $pageTitle = $seoData['title'] ?? setting('site_title', config('app.name'));
    $pageDescription = $seoData['description'] ?? setting('site_description', '');
    $pageImage = $seoData['image'] ?? asset('images/redes-sociales/og-preview-1200x630.webp');
    $baseUrl = $seoData['baseUrl'] ?? url()->current();
    $hreflangUrls = is_array($seoData['hreflangUrls'] ?? null) ? $seoData['hreflangUrls'] : [];
    $pageUrl = $seoData['url'] ?? url()->current();
    $pageType = $seoData['type'] ?? 'website';
    $isErrorPage = (isset($exception) && $exception instanceof \Throwable) || trim($__env->yieldContent('robots')) === 'noindex,nofollow';
    $pageRobots = $isErrorPage ? 'noindex,nofollow' : (trim($__env->yieldContent('robots')) ?: ($seoData['robots'] ?? 'index,follow'));
    $currentLocale = app()->getLocale();
    $availableLocales = config('locales.available', ['es', 'en']);
    $ogLocales = config('locales.og_locales', ['es' => 'es_ES', 'en' => 'en_US']);
    $currentOgLocale = $ogLocales[$currentLocale] ?? $currentLocale;

    $twitterHandle = null;
    $rawTwitterUrl = (string) setting('twitter_url', '');
    if ($rawTwitterUrl !== '') {
        $twitterPath = trim((string) parse_url($rawTwitterUrl, PHP_URL_PATH), '/');
        $twitterSegment = ltrim(explode('/', $twitterPath)[0] ?? '', '@');
        if ($twitterSegment !== '' && preg_match('/^[A-Za-z0-9_]{1,15}$/', $twitterSegment) === 1) {
            $twitterHandle = '@'.$twitterSegment;
        }
    }
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#4f46e5">
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
<meta name="author" content="{{ $seoData['author'] ?? setting('site_title', config('app.name')) }}">
<meta name="robots" content="{{ $pageRobots }}">
@unless($isErrorPage)
<link rel="canonical" href="{{ $pageUrl }}">
@foreach($availableLocales as $loc)
<link rel="alternate" hreflang="{{ $loc }}" href="{{ $hreflangUrls[$loc] ?? request()->fullUrlWithQuery(['lang' => $loc]) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ $baseUrl }}">
@endunless
<meta property="og:locale" content="{{ $currentOgLocale }}">
@foreach($availableLocales as $loc)
@if($loc !== $currentLocale)
<meta property="og:locale:alternate" content="{{ $ogLocales[$loc] ?? $loc }}">
@endif
@endforeach
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:site_name" content="{{ setting('site_title', config('app.name')) }}">
<meta property="og:type" content="{{ $pageType }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:image" content="{{ $pageImage }}">
@if(!empty($seoData['imageType']))
<meta property="og:image:type" content="{{ $seoData['imageType'] }}">
@endif
@if(!empty($seoData['imageWidth']) && !empty($seoData['imageHeight']))
<meta property="og:image:width" content="{{ $seoData['imageWidth'] }}">
<meta property="og:image:height" content="{{ $seoData['imageHeight'] }}">
@endif
<meta property="og:image:alt" content="{{ $pageTitle }}">
<meta property="og:url" content="{{ $pageUrl }}">
<meta name="twitter:card" content="summary_large_image">
@if($twitterHandle)
<meta name="twitter:site" content="{{ $twitterHandle }}">
@endif
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
<meta name="twitter:image" content="{{ $pageImage }}">
<meta name="twitter:image:alt" content="{{ $pageTitle }}">
@if($pageType === 'article')
@if(!empty($seoData['publishedAt']))
<meta property="article:published_time" content="{{ $seoData['publishedAt'] }}">
@endif
@if(!empty($seoData['modifiedAt']))
<meta property="article:modified_time" content="{{ $seoData['modifiedAt'] }}">
@endif
@if(!empty($seoData['author']))
<meta property="article:author" content="{{ $seoData['author'] }}">
@endif
@endif
@unless($isErrorPage)
<script type="application/ld+json">
{!! json_encode($seoInstance->toJsonLd(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endunless
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logos/logo-180x180.png') }}">
<link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/logos/logo-64x64.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logos/logo-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logos/logo-16x16.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
