@php
    try {
        $featuredFooterPages = \Illuminate\Support\Facades\Cache::remember(
            'footer_featured_pages',
            3600,
            static fn () => \App\Models\Page::publishedAndActive()
                ->where('featured', true)
                ->whereNotIn('slug', ['about', 'privacy', 'cookies', 'terms'])
                ->orderBy('id')
                ->limit(4)
                ->get(['id', 'slug', 'title'])
        );
    } catch (\Throwable) {
        $featuredFooterPages = collect();
    }
@endphp
<footer class="bg-gray-800 text-gray-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 {{ $featuredFooterPages->isNotEmpty() ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }} gap-8">
            <div>
                <h2 class="text-white text-lg font-semibold mb-4">{{ setting('site_title', config('app.name')) }}</h2>
                <p class="text-sm leading-relaxed">{{ setting('site_description', '') }}</p>
            </div>
            <div>
                <h2 class="text-white text-lg font-semibold mb-4">{{ __('messages.footer_links') }}</h2>
                <ul class="space-y-1 text-sm">
                    <li><a href="{{ route('about') }}" class="inline-flex items-center min-h-[44px] py-1 hover:text-white">{{ __('messages.about') }}</a></li>
                    <li><a href="{{ route('contact') }}" class="inline-flex items-center min-h-[44px] py-1 hover:text-white">{{ __('messages.contact') }}</a></li>
                    <li><a href="{{ route('privacy') }}" class="inline-flex items-center min-h-[44px] py-1 hover:text-white">{{ __('messages.privacy') }}</a></li>
                    <li><a href="{{ route('cookies') }}" class="inline-flex items-center min-h-[44px] py-1 hover:text-white">{{ __('messages.cookies') }}</a></li>
                    <li><a href="{{ route('terms') }}" class="inline-flex items-center min-h-[44px] py-1 hover:text-white">{{ __('messages.terms') }}</a></li>
                </ul>
            </div>
            @if($featuredFooterPages->isNotEmpty())
                <div>
                    <h2 class="text-white text-lg font-semibold mb-4">{{ __('messages.footer_pages') }}</h2>
                    <ul class="space-y-1 text-sm">
                        @foreach($featuredFooterPages as $footerPage)
                            <li>
                                <a href="{{ route('pages.show', $footerPage->slug) }}" class="inline-flex items-center min-h-[44px] py-1 hover:text-white">
                                    {{ $footerPage->getTranslation('title', app()->getLocale()) }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div>
                <h2 class="text-white text-lg font-semibold mb-4">{{ __('messages.footer_social') }}</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach ([
                        'facebook_url' => 'Facebook',
                        'twitter_url' => 'Twitter',
                        'instagram_url' => 'Instagram',
                        'linkedin_url' => 'LinkedIn',
                        'github_url' => 'GitHub',
                    ] as $settingKey => $networkLabel)
                        @if(setting($settingKey))
                            <a href="{{ setting($settingKey) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center min-h-[44px] px-2 hover:text-white">
                                {{ $networkLabel }}
                                <span class="sr-only"> ({{ __('messages.opens_in_new_tab') }})</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm">
            <p>&copy; {{ date('Y') }} {{ setting('site_title', config('app.name')) }}. {{ __('messages.all_rights_reserved') }}.</p>
        </div>
    </div>
</footer>
