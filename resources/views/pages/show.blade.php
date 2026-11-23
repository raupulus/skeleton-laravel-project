@extends('layouts.app')
@section('content')
@php
    $pageTitle = $page->getTranslation('title', app()->getLocale());
    $pageContent = $page->getTranslation('content', app()->getLocale());
    $coverUrl = $page->image_url;
@endphp
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumbs :items="$seo->getBreadcrumbs()" />

    @if($coverUrl)
        <img src="{{ $coverUrl }}" alt="{{ $pageTitle }}" width="1200" height="675" fetchpriority="high" decoding="async" class="w-full h-64 md:h-96 object-cover rounded-xl mb-8">
    @endif
    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-6">{{ $pageTitle }}</h1>
    <x-content-blocks :content="$pageContent" />
    <div class="mt-12">
        <a href="{{ route('home') }}" aria-label="{{ __('messages.back_home') }}" class="inline-flex items-center min-h-[44px] text-indigo-600 hover:underline">
            <span aria-hidden="true" class="mr-1">&larr;</span> {{ __('messages.back_home') }}
        </a>
    </div>
</article>
@endsection
