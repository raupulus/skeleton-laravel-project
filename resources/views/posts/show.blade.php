@extends('layouts.app')
@section('content')
@php
    $postTitle = $post->getTranslation('title', app()->getLocale());
    $coverUrl = $post->image_url;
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
            <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded text-xs">{{ $cat->getTranslation('name', app()->getLocale()) }}</span>
        @endforeach
    </div>
    <x-content-blocks :content="$post->getTranslation('content', app()->getLocale())" />
    <div class="mt-12">
        <a href="{{ route('blog.index') }}" aria-label="{{ __('messages.back_to_blog') }}: {{ $postTitle }}" class="inline-flex items-center min-h-[44px] text-indigo-600 hover:underline">
            <span aria-hidden="true" class="mr-1">&larr;</span> {{ __('messages.back') }}
        </a>
    </div>
</article>
@endsection
