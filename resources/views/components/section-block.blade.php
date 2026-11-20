@props(['block' => null, 'section' => null])
@php $block = $block ?? $section; @endphp
@if($block)
<section class="py-12">
    @if($block->getTranslation('title', app()->getLocale()))
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">{{ $block->getTranslation('title', app()->getLocale()) }}</h2>
    @endif
    @if($block->getTranslation('description', app()->getLocale()))
        <p class="text-gray-600 mb-6">{{ $block->getTranslation('description', app()->getLocale()) }}</p>
    @endif
    @if($block->getTranslation('content', app()->getLocale()))
        <x-content-blocks :content="$block->getTranslation('content', app()->getLocale())" />
    @endif
    @if($block->image)
        <img src="{{ media_url($block->image) }}" alt="{{ $block->getTranslation('title', app()->getLocale()) ?: '' }}" loading="lazy" decoding="async" width="1200" height="675" class="mt-6 w-full h-auto rounded-lg">
    @endif
</section>
@endif
