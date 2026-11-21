<x-filament-widgets::widget>
    <x-filament::section
        icon="heroicon-o-newspaper"
        :heading="__('filament.latest_posts_heading')"
        :description="__('filament.latest_posts_description')"
    >
        @if($posts->isEmpty())
            <div class="flex flex-col items-center justify-center py-6 text-center">
                <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-gray-100 dark:bg-white/5">
                    <x-filament::icon icon="heroicon-o-newspaper" class="h-5 w-5 text-gray-400 dark:text-gray-500" />
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ __('filament.latest_posts_empty') }}
                </p>
            </div>
        @else
            <div class="divide-y divide-gray-100 dark:divide-white/10">
                @foreach($posts as $post)
                    <a
                        href="{{ route('blog.show', $post->slug) }}"
                        class="group flex items-start justify-between gap-3 py-3 first:pt-0 last:pb-0 transition-colors"
                    >
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-gray-950 group-hover:text-primary-600 dark:text-white dark:group-hover:text-primary-400">
                                {{ $post->getTranslation('title', app()->getLocale()) }}
                            </p>
                            <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                @foreach($post->categories->take(2) as $category)
                                    <x-filament::badge color="gray" size="sm">
                                        {{ $category->getTranslation('name', app()->getLocale()) }}
                                    </x-filament::badge>
                                @endforeach
                                @if($post->published_at)
                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ format_date($post->published_at, 'd/m/Y') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <x-filament::icon
                            icon="heroicon-m-arrow-top-right-on-square"
                            class="mt-0.5 h-4 w-4 shrink-0 text-gray-400 transition-colors group-hover:text-primary-600 dark:text-gray-500 dark:group-hover:text-primary-400"
                        />
                    </a>
                @endforeach
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 pt-3 dark:border-white/10">
                <x-filament::button
                    size="sm"
                    color="gray"
                    icon="heroicon-m-newspaper"
                    tag="a"
                    :href="route('blog.index')"
                >
                    {{ __('filament.view_all_blog') }}
                </x-filament::button>
                <x-filament::button
                    size="sm"
                    color="gray"
                    icon="heroicon-m-envelope"
                    tag="a"
                    :href="route('contact')"
                >
                    {{ __('filament.contact_support') }}
                </x-filament::button>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
