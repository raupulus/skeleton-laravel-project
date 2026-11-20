<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#4f46e5">
        <meta name="robots" content="noindex,follow">

        @php
            $siteTitle = (string) setting('site_title', config('app.name', 'Laravel'));
            $resolvedTitle = filled($title ?? null) ? $title.' - '.$siteTitle : $siteTitle;
            $resolvedDescription = filled($description ?? null) ? $description : (string) setting('site_description', '');
        @endphp

        <title>{{ $resolvedTitle }}</title>
        @if($resolvedDescription !== '')
            <meta name="description" content="{{ $resolvedDescription }}">
        @endif
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-indigo-600 focus:text-white focus:rounded-lg focus:shadow-lg focus:outline-none">
            {{ __('messages.skip_to_content') }}
        </a>
        <div class="min-h-dvh flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4 bg-gray-100">
            <div>
                <a href="{{ route('home') }}" aria-label="{{ $siteTitle }} — {{ __('messages.home') }}">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-600" aria-hidden="true" />
                </a>
            </div>

            <x-flash-messages />

            <main id="main-content" tabindex="-1" class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white border border-gray-200 shadow-md overflow-hidden sm:rounded-lg focus:outline-none">
                {{ $slot }}
            </main>

            <div class="mt-4 mb-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center min-h-[44px] text-sm text-gray-600 hover:text-indigo-600 transition">
                    <span aria-hidden="true" class="mr-1">&larr;</span> {{ __('messages.back_home') }}
                </a>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
