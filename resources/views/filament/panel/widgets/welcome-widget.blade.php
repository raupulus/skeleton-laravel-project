<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600 dark:bg-primary-500/10 dark:text-primary-400">
                <x-filament::icon icon="heroicon-o-user-circle" class="h-5 w-5" />
            </div>

            <div class="min-w-0 flex-1">
                <h2 class="fi-account-widget-heading text-sm font-semibold leading-6 text-gray-950 dark:text-white">
                    {{ __('messages.welcome_greeting', ['name' => $userName]) }}
                </h2>
                <div class="mt-1 flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <x-filament::icon icon="heroicon-m-key" class="h-3.5 w-3.5 text-gray-400 dark:text-gray-500" />
                    <span>{{ __('messages.active_tokens_count', ['count' => $tokenCount]) }}</span>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
