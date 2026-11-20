@props(['href' => null, 'variant' => 'dark'])

@php
    $variantClasses = match ($variant) {
        'indigo' => 'bg-indigo-600 hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800',
        default => 'bg-gray-800 hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900',
    };

    $classes = "inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150 {$variantClasses}";
@endphp

@if ($href)
    <a {{ $attributes->merge(['href' => $href, 'class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
