@php
    $sanitizedBody = \App\Services\HtmlSanitizerService::sanitize((string) ($getState() ?? ''));
@endphp

<div class="w-full space-y-2">
    <p class="text-sm font-medium leading-6 text-gray-950 dark:text-white">
        {{ __('filament.body') }}
    </p>

    @if($sanitizedBody !== '')
        <iframe
            sandbox=""
            referrerpolicy="no-referrer"
            title="{{ __('filament.body') }}"
            srcdoc="{{ $sanitizedBody }}"
            class="h-[500px] w-full rounded-lg border border-gray-200 bg-white sm:h-[600px] dark:border-white/10"
        ></iframe>
    @else
        <p class="text-sm italic text-gray-500 dark:text-gray-400">
            —
        </p>
    @endif
</div>
