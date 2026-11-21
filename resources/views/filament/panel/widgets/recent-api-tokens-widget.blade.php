<x-filament-widgets::widget>
    <x-filament::section
        icon="heroicon-o-key"
        :heading="__('filament.recent_api_tokens_heading')"
        :description="__('filament.recent_api_tokens_description')"
    >
        @if($tokens->isEmpty())
            <div class="flex flex-col items-center justify-center py-6 text-center">
                <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-gray-100 dark:bg-white/5">
                    <x-filament::icon icon="heroicon-o-key" class="h-5 w-5 text-gray-400 dark:text-gray-500" />
                </div>
                <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('filament.recent_api_tokens_empty') }}
                </p>
                <x-filament::button
                    size="sm"
                    color="primary"
                    icon="heroicon-m-plus"
                    tag="a"
                    :href="\App\Filament\Panel\Pages\ApiTokens::getUrl()"
                >
                    {{ __('filament.create_first_token') }}
                </x-filament::button>
            </div>
        @else
            <div class="divide-y divide-gray-100 dark:divide-white/10">
                @foreach($tokens as $token)
                    <div class="flex items-start justify-between gap-3 py-3 first:pt-0 last:pb-0">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-gray-950 dark:text-white">
                                {{ $token->name }}
                            </p>
                            <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                @foreach(($token->abilities ?: ['*']) as $ability)
                                    <x-filament::badge color="gray" size="sm">{{ $ability }}</x-filament::badge>
                                @endforeach
                            </div>
                        </div>
                        <div class="shrink-0 text-right text-xs text-gray-500 dark:text-gray-400">
                            <p>{{ $token->last_used_at ? format_date($token->last_used_at, 'd/m/Y H:i') : __('messages.api_tokens_never') }}</p>
                            <p class="mt-0.5 text-[11px] text-gray-400 dark:text-gray-500">
                                {{ $token->expires_at ? format_date($token->expires_at, 'd/m/Y') : __('messages.api_tokens_no_expiry') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 pt-3 dark:border-white/10">
                <x-filament::button
                    size="sm"
                    color="primary"
                    icon="heroicon-m-key"
                    tag="a"
                    :href="\App\Filament\Panel\Pages\ApiTokens::getUrl()"
                >
                    {{ __('filament.manage_tokens') }}
                </x-filament::button>
                <x-filament::button
                    size="sm"
                    color="gray"
                    icon="heroicon-m-code-bracket"
                    tag="a"
                    :href="url('/docs')"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    {{ __('filament.api_docs') }}
                </x-filament::button>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
