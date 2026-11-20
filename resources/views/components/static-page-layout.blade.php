@props([
    'title',
    'page' => null,
    'sections' => null,
    'breadcrumbs' => [],
    'fallbackText' => null,
    'maxWidth' => 'max-w-4xl',
])

<div class="{{ $maxWidth }} mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumbs :items="$breadcrumbs" />

    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-8">
        {{ $page ? ($page->getTranslation('title', app()->getLocale()) ?: $title) : $title }}
    </h1>

    @if ($page)
        @if ($page->image)
            <img
                src="{{ media_url($page->image) }}"
                alt="{{ $page->getTranslation('title', app()->getLocale()) ?: $title }}"
                width="1200"
                height="675"
                fetchpriority="high"
                decoding="async"
                class="w-full h-64 md:h-96 object-cover rounded-xl mb-8"
            >
        @endif
        <x-content-blocks :content="$page->getTranslation('content', app()->getLocale())" />
    @elseif ($sections && $sections->isNotEmpty())
        @foreach ($sections as $section)
            <x-section-block :block="$section" />
        @endforeach
    @elseif ($fallbackText)
        <div class="prose max-w-none text-gray-600">
            <p>{{ $fallbackText }}</p>
        </div>
    @endif

    <div class="mt-12">
        <a href="{{ route('home') }}" aria-label="{{ __('messages.back_home') }}" class="inline-flex items-center min-h-[44px] text-indigo-600 hover:underline">
            <span aria-hidden="true" class="mr-1">&larr;</span> {{ __('messages.back_home') }}
        </a>
    </div>
</div>
