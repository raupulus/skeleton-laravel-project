@props([
    'code',
    'message',
    'colorClass' => 'text-indigo-600',
])

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">
    <h1 class="text-6xl font-bold {{ $colorClass }}">{{ $code }}</h1>
    <p class="mt-4 text-xl text-gray-600">{{ $message }}</p>
    <x-primary-button :href="route('home')" variant="indigo" class="mt-8 px-6 py-3 min-h-[44px] text-sm">
        {{ __('messages.back_home') }}
    </x-primary-button>
</div>
