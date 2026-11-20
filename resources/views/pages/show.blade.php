@extends('layouts.app')
@section('content')
@php
    $pageTitle = $page->getTranslation('title', app()->getLocale());
    $pageContent = $page->getTranslation('content', app()->getLocale());
@endphp
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($page->image)
        <img src="{{ media_url($page->image) }}" alt="{{ $pageTitle }}" width="1200" height="675" fetchpriority="high" decoding="async" class="w-full h-64 md:h-96 object-cover rounded-xl mb-8">
    @endif
    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-6">{{ $pageTitle }}</h1>
    <x-content-blocks :content="$pageContent" />
</article>
@endsection
