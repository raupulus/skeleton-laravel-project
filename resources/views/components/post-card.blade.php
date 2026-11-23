@props(['post'])
@php
    $postTitle = $post->getTranslation('title', app()->getLocale());
    $cardImageUrl = $post->relationLoaded('files') && ($cover = $post->coverFile())
        ? $cover->thumbnailUrl('normal')
        : ($post->image ? media_thumb_url($post->image) : null);
@endphp
<article class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition h-full flex flex-col">
    @if($cardImageUrl)
        <img src="{{ $cardImageUrl }}" alt="{{ $postTitle }}" loading="lazy" decoding="async" width="800" height="450" class="w-full h-48 object-cover shrink-0">
    @endif
    <div class="p-6 flex-1 flex flex-col">
        <div class="flex flex-wrap gap-2 mb-2">
            @foreach($post->categories as $cat)
                <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded">{{ $cat->getTranslation('name', app()->getLocale()) ?: $cat->slug }}</span>
            @endforeach
        </div>
        <h2 class="text-lg font-semibold text-gray-900 mb-2">
            <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-indigo-600">{{ $postTitle }}</a>
        </h2>
        <p class="text-gray-600 text-sm mb-4">{{ Str::limit(strip_tags($post->getTranslation('excerpt', app()->getLocale()) ?: $post->getTranslation('content', app()->getLocale())), 120) }}</p>
        <div class="mt-auto pt-2 flex justify-between items-center text-xs text-gray-600">
            @if($post->published_at)
                <time datetime="{{ $post->published_at->toIso8601String() }}">{{ format_date($post->published_at) }}</time>
            @else
                <span></span>
            @endif
            <a href="{{ route('blog.show', $post->slug) }}" aria-label="{{ __('messages.read_more') }}: {{ $postTitle }}" class="font-medium text-indigo-600 hover:underline">{{ __('messages.read_more') }} <span aria-hidden="true">&rarr;</span></a>
        </div>
    </div>
</article>
