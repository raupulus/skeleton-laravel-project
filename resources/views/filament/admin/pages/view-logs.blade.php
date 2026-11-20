<x-filament-panels::page>
    <div class="flex flex-col gap-6">
        {{-- Descripción --}}
        <x-filament::section>
            <x-slot name="heading">
                {{ __('filament.view_logs') }}
            </x-slot>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ __('filament.view_logs_desc') }}
            </p>
        </x-filament::section>

        {{-- Listado de logs responsive --}}
        <x-filament::section>
            @if($this->logFiles->isEmpty())
                <p class="py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                    {{ __('filament.view_logs_empty') }}
                </p>
            @else
                {{-- Tarjetas en móvil / tablet (< 768px) --}}
                <div class="divide-y divide-gray-100 md:hidden dark:divide-white/10">
                    @foreach($this->logFiles as $log)
                        <div class="flex flex-col gap-3 py-4 first:pt-0 last:pb-0">
                            <div class="min-w-0">
                                <p class="break-all font-mono text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $log['name'] }}
                                </p>
                                <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                                    {{ $log['size'] }} · {{ $log['modified'] }}
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <x-filament::button
                                    size="sm"
                                    color="gray"
                                    icon="heroicon-m-eye"
                                    class="min-h-[44px] flex-1"
                                    wire:click="viewLog({{ \Illuminate\Support\Js::from($log['name']) }})"
                                >
                                    {{ __('filament.view_logs_view') }}
                                </x-filament::button>
                                <x-filament::button
                                    size="sm"
                                    color="primary"
                                    icon="heroicon-m-arrow-down-tray"
                                    class="min-h-[44px] flex-1"
                                    wire:click="downloadLog({{ \Illuminate\Support\Js::from($log['name']) }})"
                                >
                                    {{ __('filament.view_logs_download') }}
                                </x-filament::button>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Tabla en escritorio (>= 768px) --}}
                <div class="-mx-6 -my-4 hidden overflow-x-auto md:block">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-white/10">
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    {{ __('filament.view_logs_col_file') }}
                                </th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    {{ __('filament.view_logs_col_size') }}
                                </th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    {{ __('filament.view_logs_col_modified') }}
                                </th>
                                <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    {{ __('filament.view_logs_col_actions') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @foreach($this->logFiles as $log)
                                <tr class="transition-colors hover:bg-gray-50 dark:hover:bg-white/5">
                                    <td class="px-5 py-4">
                                        <span class="break-all font-mono text-sm font-medium text-gray-900 dark:text-white">{{ $log['name'] }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-400">
                                        {{ $log['size'] }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600 dark:text-gray-400">
                                        {{ $log['modified'] }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                            <x-filament::button size="sm" color="gray" icon="heroicon-m-eye" wire:click="viewLog({{ \Illuminate\Support\Js::from($log['name']) }})">
                                                {{ __('filament.view_logs_view') }}
                                            </x-filament::button>
                                            <x-filament::button size="sm" color="primary" icon="heroicon-m-arrow-down-tray" wire:click="downloadLog({{ \Illuminate\Support\Js::from($log['name']) }})">
                                                {{ __('filament.view_logs_download') }}
                                            </x-filament::button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-filament::section>
    </div>

    {{-- Modal nativo Filament para visualizar el contenido del log --}}
    <x-filament::modal
        id="view-log-modal"
        width="5xl"
        :close-by-clicking-away="true"
        x-on:close-modal.window="if ($event.detail.id === 'view-log-modal') { $wire.set('selectedLog', null); $wire.set('logContent', null); }"
    >
        <x-slot name="heading">
            <span class="break-all font-mono text-base font-semibold">
                {{ $selectedLog }}
            </span>
        </x-slot>

        @if($logTruncated)
            <div class="mb-3 rounded-lg border border-amber-200 bg-amber-50 px-4 py-2 text-xs text-amber-800 dark:border-amber-800/40 dark:bg-amber-950/40 dark:text-amber-200">
                {{ __('filament.view_logs_truncated_notice') }}
            </div>
        @endif

        <div class="max-h-[65vh] overflow-auto rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-gray-950/50">
            <pre class="whitespace-pre-wrap break-words font-mono text-xs text-gray-800 dark:text-gray-200">{{ $logContent }}</pre>
        </div>

        <x-slot name="footerActions">
            @if($selectedLog)
                <x-filament::button
                    color="primary"
                    icon="heroicon-m-arrow-down-tray"
                    wire:click="downloadLog({{ \Illuminate\Support\Js::from($selectedLog) }})"
                >
                    {{ __('filament.view_logs_download') }}
                </x-filament::button>
            @endif
            <x-filament::button color="gray" wire:click="closeLogModal">
                {{ __('filament.close') }}
            </x-filament::button>
        </x-slot>
    </x-filament::modal>
</x-filament-panels::page>
