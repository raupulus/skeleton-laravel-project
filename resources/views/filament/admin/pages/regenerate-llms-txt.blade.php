<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('filament.regenerate_llms_txt') }}
        </x-slot>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ __('filament.regenerate_llms_txt_desc') }}
        </p>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            {{ __('filament.regenerate_llms_txt_location') }}
            <code class="rounded bg-gray-100 px-2 py-0.5 font-mono text-xs text-gray-900 dark:bg-white/10 dark:text-gray-200">public/llms.txt</code>
        </p>
    </x-filament::section>
</x-filament-panels::page>
