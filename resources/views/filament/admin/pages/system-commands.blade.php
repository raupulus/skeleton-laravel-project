<x-filament-panels::page>
    <div class="flex flex-col gap-6">
        <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ __('filament.system_commands_desc') }}
        </p>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            {{-- Tarjeta: Limpiar Caché --}}
            <x-filament::section class="flex h-full flex-col">
                <div class="flex h-full flex-col justify-between gap-5">
                    <div class="flex flex-col gap-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-warning-50 text-warning-600 dark:bg-warning-500/10 dark:text-warning-400">
                                <x-filament::icon icon="heroicon-o-trash" class="h-6 w-6" />
                            </div>
                            <x-filament::badge color="gray" size="sm">
                                optimize:clear
                            </x-filament::badge>
                        </div>

                        <div>
                            <h3 class="text-base font-semibold text-gray-950 dark:text-white">
                                {{ __('filament.clear_cache') }}
                            </h3>
                            <p class="mt-1 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                                {{ __('filament.clear_cache_card_desc') }}
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-4 dark:border-white/10">
                        {{ $this->clearCacheAction }}
                    </div>
                </div>
            </x-filament::section>

            {{-- Tarjeta: Regenerar Sitemap --}}
            <x-filament::section class="flex h-full flex-col">
                <div class="flex h-full flex-col justify-between gap-5">
                    <div class="flex flex-col gap-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600 dark:bg-primary-500/10 dark:text-primary-400">
                                <x-filament::icon icon="heroicon-o-globe-alt" class="h-6 w-6" />
                            </div>
                            <x-filament::badge color="gray" size="sm">
                                sitemap:generate
                            </x-filament::badge>
                        </div>

                        <div>
                            <h3 class="text-base font-semibold text-gray-950 dark:text-white">
                                {{ __('filament.regenerate_sitemap') }}
                            </h3>
                            <p class="mt-1 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                                {{ __('filament.regenerate_sitemap_desc') }}
                            </p>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                {{ $sitemapLastModified ? __('filament.command_last_updated', ['date' => $sitemapLastModified]) : __('filament.command_not_generated') }}
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-4 dark:border-white/10">
                        {{ $this->regenerateSitemapAction }}
                    </div>
                </div>
            </x-filament::section>

            {{-- Tarjeta: Regenerar llms.txt --}}
            <x-filament::section class="flex h-full flex-col">
                <div class="flex h-full flex-col justify-between gap-5">
                    <div class="flex flex-col gap-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-info-50 text-info-600 dark:bg-info-500/10 dark:text-info-400">
                                <x-filament::icon icon="heroicon-o-document-text" class="h-6 w-6" />
                            </div>
                            <x-filament::badge color="gray" size="sm">
                                llms:generate
                            </x-filament::badge>
                        </div>

                        <div>
                            <h3 class="text-base font-semibold text-gray-950 dark:text-white">
                                {{ __('filament.regenerate_llms_txt') }}
                            </h3>
                            <p class="mt-1 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                                {{ __('filament.regenerate_llms_txt_desc') }}
                            </p>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                {{ $llmsLastModified ? __('filament.command_last_updated', ['date' => $llmsLastModified]) : __('filament.command_not_generated') }}
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-4 dark:border-white/10">
                        {{ $this->regenerateLlmsTxtAction }}
                    </div>
                </div>
            </x-filament::section>
        </div>
    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>
