@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumbs :items="$seo->getBreadcrumbs()" />

    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-6">{{ __('messages.blog') }}</h1>

    <div class="mb-8 space-y-4">
        <form action="{{ route('blog.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            @if(! empty($categorySlug))
                <input type="hidden" name="category" value="{{ $categorySlug }}">
            @endif
            <div class="flex-1">
                <label for="blog-search" class="sr-only">{{ __('messages.blog_search_label') }}</label>
                <x-text-input
                    id="blog-search"
                    name="q"
                    type="search"
                    :value="$searchQuery ?? ''"
                    maxlength="100"
                    :placeholder="__('messages.blog_search_placeholder')"
                    class="w-full min-h-[44px]"
                />
            </div>
            <div class="flex gap-2">
                <x-primary-button variant="indigo" class="min-h-[44px]">
                    {{ __('messages.search') }}
                </x-primary-button>
                @if(! empty($categorySlug) || ! empty($searchQuery))
                    <x-secondary-button :href="route('blog.index')" class="min-h-[44px]">
                        {{ __('messages.blog_clear_filters') }}
                    </x-secondary-button>
                @endif
            </div>
        </form>

        @if(isset($categories) && $categories->isNotEmpty())
            <div class="flex flex-wrap gap-2" role="navigation" aria-label="{{ __('messages.blog_all_categories') }}">
                <a
                    href="{{ route('blog.index', array_filter(['q' => ! empty($searchQuery) ? $searchQuery : null])) }}"
                    class="inline-flex items-center min-h-[44px] px-3.5 py-2 rounded-lg text-sm font-medium border transition {{ empty($categorySlug) ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}"
                >
                    {{ __('messages.blog_all_categories') }}
                </a>
                @foreach($categories as $category)
                    @php $isSelected = ($categorySlug ?? '') === $category->slug; @endphp
                    <a
                        href="{{ route('blog.index', array_filter(['category' => $category->slug, 'q' => ! empty($searchQuery) ? $searchQuery : null])) }}"
                        @if($isSelected) aria-current="true" @endif
                        class="inline-flex items-center min-h-[44px] px-3.5 py-2 rounded-lg text-sm font-medium border transition {{ $isSelected ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}"
                    >
                        {{ $category->getTranslation('name', app()->getLocale()) ?: $category->slug }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($posts as $post)
            <x-post-card :post="$post" />
        @empty
            <p class="text-gray-600 col-span-3">{{ __('messages.no_results') }}</p>
        @endforelse
    </div>

    <x-pagination :paginator="$posts" />
</div>
@endsection
