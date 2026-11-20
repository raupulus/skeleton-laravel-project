<header class="bg-white shadow-sm border-b border-gray-200">
    <nav aria-label="{{ __('messages.nav_primary') }}" x-data="{ open: false }" x-effect="document.documentElement.classList.toggle('overflow-hidden', open)" @keydown.escape.window="open = false">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 gap-4">
                <div class="flex items-center min-w-0">
                    <a href="{{ route('home') }}" class="text-lg sm:text-xl font-bold text-indigo-600 truncate">{{ setting('site_title', config('app.name')) }}</a>
                    <div class="hidden lg:ml-8 lg:flex lg:items-center lg:space-x-4">
                        <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif class="px-3 py-2 text-sm font-medium whitespace-nowrap {{ request()->routeIs('home') ? 'text-indigo-600 font-semibold' : 'text-gray-700 hover:text-indigo-600' }}">{{ __('messages.home') }}</a>
                        <a href="{{ route('blog.index') }}" @if(request()->routeIs('blog.*')) aria-current="page" @endif class="px-3 py-2 text-sm font-medium whitespace-nowrap {{ request()->routeIs('blog.*') ? 'text-indigo-600 font-semibold' : 'text-gray-700 hover:text-indigo-600' }}">{{ __('messages.blog') }}</a>
                        <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif class="px-3 py-2 text-sm font-medium whitespace-nowrap {{ request()->routeIs('about') ? 'text-indigo-600 font-semibold' : 'text-gray-700 hover:text-indigo-600' }}">{{ __('messages.about') }}</a>
                        <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif class="px-3 py-2 text-sm font-medium whitespace-nowrap {{ request()->routeIs('contact') ? 'text-indigo-600 font-semibold' : 'text-gray-700 hover:text-indigo-600' }}">{{ __('messages.contact') }}</a>
                    </div>
                </div>
                <div class="hidden lg:flex lg:items-center lg:space-x-3 shrink-0">
                    <x-language-switcher />
                    @auth
                        @if(auth()->user()?->isActiveAdmin())
                            <a href="{{ route('filament.admin.pages.dashboard') }}" class="text-sm font-medium text-orange-700 hover:text-orange-800 whitespace-nowrap">{{ __('messages.admin_panel') }}</a>
                        @endif
                        <a href="{{ route('filament.panel.pages.dashboard') }}" class="text-sm text-gray-700 hover:text-indigo-600 whitespace-nowrap">{{ __('messages.profile') }}</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button type="submit" class="text-sm text-gray-700 hover:text-indigo-600 whitespace-nowrap">{{ __('messages.logout') }}</button></form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-indigo-600 whitespace-nowrap">{{ __('messages.login') }}</a>
                        <x-primary-button :href="route('register')" variant="indigo" class="whitespace-nowrap">{{ __('messages.register') }}</x-primary-button>
                    @endauth
                </div>
                <div class="flex items-center lg:hidden shrink-0">
                    <button
                        type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-menu"
                        :aria-label="open ? '{{ __('messages.menu_close') }}' : '{{ __('messages.menu_open') }}'"
                        class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center p-2 text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    >
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" x-cloak x-show="open" class="lg:hidden border-t border-gray-200 max-h-[calc(100dvh-4rem)] overflow-y-auto">
            <div class="px-4 py-3 space-y-1">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif class="flex items-center min-h-[44px] py-2 {{ request()->routeIs('home') ? 'text-indigo-600 font-semibold' : 'text-gray-700' }}">{{ __('messages.home') }}</a>
                <a href="{{ route('blog.index') }}" @if(request()->routeIs('blog.*')) aria-current="page" @endif class="flex items-center min-h-[44px] py-2 {{ request()->routeIs('blog.*') ? 'text-indigo-600 font-semibold' : 'text-gray-700' }}">{{ __('messages.blog') }}</a>
                <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif class="flex items-center min-h-[44px] py-2 {{ request()->routeIs('about') ? 'text-indigo-600 font-semibold' : 'text-gray-700' }}">{{ __('messages.about') }}</a>
                <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif class="flex items-center min-h-[44px] py-2 {{ request()->routeIs('contact') ? 'text-indigo-600 font-semibold' : 'text-gray-700' }}">{{ __('messages.contact') }}</a>
                <div class="pt-3 mt-3 border-t border-gray-200 flex flex-wrap items-center justify-between gap-3">
                    <x-language-switcher />
                    <div class="flex items-center gap-3">
                        @auth
                            @if(auth()->user()?->isActiveAdmin())
                                <a href="{{ route('filament.admin.pages.dashboard') }}" class="inline-flex items-center min-h-[44px] text-sm font-medium text-orange-700 hover:text-orange-800">{{ __('messages.admin_panel') }}</a>
                            @endif
                            <a href="{{ route('filament.panel.pages.dashboard') }}" class="inline-flex items-center min-h-[44px] text-sm font-medium text-gray-700 hover:text-indigo-600">{{ __('messages.profile') }}</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button type="submit" class="inline-flex items-center min-h-[44px] text-sm font-medium text-gray-700 hover:text-indigo-600">{{ __('messages.logout') }}</button></form>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center min-h-[44px] text-sm font-medium text-gray-700 hover:text-indigo-600">{{ __('messages.login') }}</a>
                            <x-primary-button :href="route('register')" variant="indigo" class="min-h-[44px]">{{ __('messages.register') }}</x-primary-button>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
