@extends('layouts.app')
@section('content')
<article class="max-w-4xl mx-auto px-4 py-12">
    @if($page->image)
        <img src="{{ $page->image_url }}" alt="{{ $page->getTranslation('title', app()->getLocale()) }}" width="1200" height="675" fetchpriority="high" decoding="async" class="w-full h-64 md:h-96 object-cover rounded-xl mb-8" />
    @endif
    <h1 class="text-4xl font-bold text-gray-800 mb-6">{{ $page->getTranslation('title', app()->getLocale()) }}</h1>
    @php
        $pageContent = $page->getTranslation('content', app()->getLocale());
    @endphp
    <div class="prose max-w-none">
        @if(is_array($pageContent))
            @foreach($pageContent as $block)
                @if(is_array($block) && ! empty($block['data']['content'] ?? $block['data']['body'] ?? null))
                    {!! $block['data']['content'] ?? $block['data']['body'] !!}
                @endif
            @endforeach
        @else
            {!! $pageContent !!}
        @endif
    </div>
</article>
@endsection
