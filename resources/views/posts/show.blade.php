@extends('layouts.app')
@section('content')
@php
    $postTitle = $post->getTranslation('title', app()->getLocale());
    $coverUrl = $post->image_url;
    $youtubeEmbedUrl = $post->youtube_embed_url;
    $galleryFiles = $post->relationLoaded('files') ? $post->galleryFiles() : collect();
    $postTags = $post->relationLoaded('tags') ? $post->tags : collect();
@endphp
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumbs :items="$seo->getBreadcrumbs()" />

    @if($coverUrl)
        <img src="{{ $coverUrl }}" alt="{{ $postTitle }}" width="1200" height="675" fetchpriority="high" decoding="async" class="w-full h-64 md:h-96 object-cover rounded-xl mb-8">
    @endif
    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">{{ $postTitle }}</h1>
    <div class="flex flex-wrap items-center text-sm text-gray-600 mb-8 gap-4">
        @if($post->user)<span>{{ $post->user->name }}</span>@endif
        @if($post->published_at)
            <time datetime="{{ $post->published_at->toIso8601String() }}">{{ format_date($post->published_at) }}</time>
        @endif
        @foreach($post->categories as $cat)
            <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded text-xs">{{ $cat->getTranslation('name', app()->getLocale()) ?: $cat->slug }}</span>
        @endforeach
    </div>
    <x-content-blocks :content="$post->getTranslation('content', app()->getLocale())" />

    @if($youtubeEmbedUrl)
        <div class="my-10">
            <div class="relative w-full aspect-video rounded-xl overflow-hidden shadow-sm bg-gray-900">
                <iframe
                    src="{{ $youtubeEmbedUrl }}"
                    title="{{ __('messages.video_embed') }}: {{ $postTitle }}"
                    class="absolute inset-0 w-full h-full border-0"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen
                    loading="lazy"
                ></iframe>
            </div>
        </div>
    @endif

    @if($galleryFiles->isNotEmpty())
        <section aria-label="{{ __('messages.gallery') }}" class="mt-10">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">{{ __('messages.gallery') }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach($galleryFiles as $galleryItem)
                    <figure class="overflow-hidden rounded-xl border border-gray-200 bg-gray-50">
                        <img
                            src="{{ $galleryItem->thumbnailUrl('normal') }}"
                            alt="{{ $galleryItem->pivot?->getAttribute('alt') ?: ($galleryItem->alt ?: $postTitle) }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-56 object-cover"
                        >
                        @if($galleryItem->pivot?->getAttribute('caption'))
                            <figcaption class="px-4 py-2 text-sm text-gray-600">
                                {{ $galleryItem->pivot->getAttribute('caption') }}
                            </figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    @if($postTags->isNotEmpty())
        <section aria-label="{{ __('messages.tags') }}" class="mt-8 flex flex-wrap items-center gap-2">
            <span class="text-sm font-medium text-gray-600">{{ __('messages.tags') }}:</span>
            @foreach($postTags as $tagItem)
                <span class="bg-gray-100 text-gray-700 px-2.5 py-1 rounded-full text-xs">#{{ $tagItem->getTranslation('name', app()->getLocale()) ?: $tagItem->slug }}</span>
            @endforeach
        </section>
    @endif

    <div class="mt-12">
        <a href="{{ route('blog.index') }}" aria-label="{{ __('messages.back_to_blog') }}: {{ $postTitle }}" class="inline-flex items-center min-h-[44px] text-indigo-600 hover:underline">
            <span aria-hidden="true" class="mr-1">&larr;</span> {{ __('messages.back') }}
        </a>
    </div>
</article>
@endsection
