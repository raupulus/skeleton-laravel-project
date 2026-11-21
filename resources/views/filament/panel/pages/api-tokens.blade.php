<x-filament-panels::page>
    <div class="flex flex-col gap-6">
        {{-- Texto descriptivo y cuota de tokens --}}
        @php
            $usedTokens = $this->tokens->count();
            $maxTokens = \App\Actions\CreateUserTokenAction::DEFAULT_MAX_TOKENS;
            $quotaPercent = min(100, (int) round(($usedTokens / max(1, $maxTokens)) * 100));
            $quotaBarColor = $usedTokens >= $maxTokens
                ? 'bg-danger-600 dark:bg-danger-500'
                : ($usedTokens >= (int) ($maxTokens * 0.8) ? 'bg-warning-500' : 'bg-primary-600 dark:bg-primary-500');
        @endphp
        <div class="flex flex-col gap-4 rounded-xl border border-blue-200 bg-blue-50 px-5 py-4 text-blue-900 dark:border-blue-500/30 dark:bg-blue-950/40 dark:text-blue-200">
            <div class="flex items-start gap-3.5">
                <x-filament::icon icon="heroicon-o-information-circle" class="mt-0.5 h-5 w-5 shrink-0 text-blue-600 dark:text-blue-400" />
                <p class="m-0 text-sm leading-relaxed">
                    {{ __('messages.api_tokens_description') }}
                </p>
            </div>
            <div class="flex flex-col gap-1.5 border-t border-blue-200/70 pt-3 dark:border-blue-500/20">
                <div class="flex items-center justify-between text-xs font-medium">
                    <span>{{ __('filament.api_tokens_quota_label') }}</span>
                    <span>{{ __('filament.api_tokens_quota_value', ['used' => $usedTokens, 'max' => $maxTokens]) }}</span>
                </div>
                <div class="h-2 w-full overflow-hidden rounded-full bg-blue-200/80 dark:bg-white/10">
                    <div class="h-full rounded-full transition-all {{ $quotaBarColor }}" style="width: {{ $quotaPercent }}%"></div>
                </div>
            </div>
        </div>

        {{-- Ejemplo rápido de uso cURL (plegable) --}}
        <x-filament::section
            icon="heroicon-o-code-bracket"
            :heading="__('filament.api_tokens_quick_example')"
            :description="__('filament.api_tokens_quick_example_desc')"
            collapsible
            collapsed
        >
            <div class="flex flex-col gap-3">
                <pre class="overflow-x-auto rounded-lg bg-gray-900 p-4 font-mono text-xs leading-relaxed text-gray-100"><code>curl -H "Accept: application/json" \
  -H "Authorization: Bearer TU_TOKEN" \
  "{{ url('/api/v1/auth/user') }}"</code></pre>
                <div>
                    <x-filament::button
                        size="sm"
                        color="gray"
                        icon="heroicon-m-arrow-top-right-on-square"
                        tag="a"
                        :href="url('/docs')"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        {{ __('filament.api_docs') }}
                    </x-filament::button>
                </div>
            </div>
        </x-filament::section>

        {{-- Formulario de creación de token --}}
        <x-filament::section>
            <x-slot name="heading">
                {{ __('messages.api_tokens_create_title') }}
            </x-slot>

            <div class="flex flex-col gap-4">
                <div class="flex flex-wrap items-start gap-3">
                    <div class="min-w-0 flex-1 basis-64">
                        <label for="token-name-input" class="sr-only">{{ __('messages.api_tokens_col_name') }}</label>
                        <x-filament::input.wrapper>
                            <x-filament::input
                                id="token-name-input"
                                type="text"
                                wire:model="tokenName"
                                wire:keydown.enter="createToken"
                                placeholder="{{ __('messages.api_tokens_placeholder') }}"
                                maxlength="255"
                            />
                        </x-filament::input.wrapper>
                        @error('tokenName')
                            <p class="mt-1.5 text-xs text-danger-600 dark:text-danger-400" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-filament::button
                        wire:click="createToken"
                        wire:loading.attr="disabled"
                        icon="heroicon-m-plus"
                        class="min-h-[44px]"
                    >
                        <span wire:loading.remove wire:target="createToken">{{ __('messages.create') }}</span>
                        <span wire:loading wire:target="createToken">...</span>
                    </x-filament::button>
                </div>

                {{-- Alcances permitidos --}}
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-400">
                        {{ __('messages.api_tokens_col_abilities') }}
                    </p>
                    <div class="flex flex-wrap gap-4">
                        @foreach($this->availableAbilities as $abilityValue => $abilityLabel)
                            <label class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <input
                                    type="checkbox"
                                    value="{{ $abilityValue }}"
                                    wire:model="selectedAbilities"
                                    class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500 dark:border-white/20 dark:bg-gray-900"
                                >
                                <span>{{ $abilityLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('selectedAbilities')
                        <p class="mt-1 text-xs text-danger-600 dark:text-danger-400" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Token recién generado --}}
            @if($plainTextToken)
                <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 dark:border-emerald-500/30 dark:bg-emerald-950/40">
                    <p class="mb-3 text-xs font-semibold text-emerald-800 dark:text-emerald-300">
                        {{ __('messages.api_tokens_created_msg') }}
                    </p>
                    <div x-data="{ copied: false }" class="flex flex-wrap items-center gap-3">
                        <x-filament::button
                            color="success"
                            size="sm"
                            icon="heroicon-m-clipboard-document"
                            class="min-h-[44px]"
                            x-on:click="navigator.clipboard.writeText(@js($plainTextToken)).then(() => { copied = true; setTimeout(() => copied = false, 2000); })"
                        >
                            <span x-text="copied ? @js(__('messages.api_tokens_copied')) : @js(__('messages.api_tokens_copy'))">{{ __('messages.api_tokens_copy') }}</span>
                        </x-filament::button>
                        <code class="min-w-0 flex-1 basis-56 select-all break-all rounded-lg bg-emerald-100/80 px-3 py-2 font-mono text-xs text-emerald-950 dark:bg-emerald-900/40 dark:text-emerald-200">
                            {{ $plainTextToken }}
                        </code>
                    </div>
                </div>
            @endif
        </x-filament::section>

        {{-- Listado de tokens existentes --}}
        <x-filament::section>
            <x-slot name="heading">
                {{ __('messages.api_tokens_list_title') }}
            </x-slot>

            @if($this->tokens->isEmpty())
                <div class="flex flex-col items-center justify-center px-4 py-12 text-center">
                    <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 dark:bg-white/5">
                        <x-filament::icon icon="heroicon-o-key" class="h-6 w-6 text-gray-400 dark:text-gray-500" />
                    </div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        {{ __('messages.api_tokens_empty') }}
                    </p>
                </div>
            @else
                {{-- Tarjetas en pantallas pequeñas (< 768px) --}}
                <div class="divide-y divide-gray-100 md:hidden dark:divide-white/10">
                    @foreach($this->tokens as $token)
                        <div class="flex items-start justify-between gap-3 py-4 first:pt-0 last:pb-0">
                            <div class="min-w-0 flex-1">
                                <p class="break-all text-sm font-semibold text-gray-950 dark:text-white">{{ $token->name }}</p>
                                <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                                    {{ __('messages.api_tokens_col_created') }}: {{ $token->created_at->translatedFormat('d M Y, H:i') }}
                                </p>
                                <p class="mt-0.5 text-xs text-gray-600 dark:text-gray-400">
                                    {{ __('messages.api_tokens_col_last_used') }}:
                                    {{ $token->last_used_at ? $token->last_used_at->translatedFormat('d M Y, H:i') : __('messages.api_tokens_never') }}
                                </p>
                                @if(!empty($token->abilities))
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        @foreach($token->abilities as $ability)
                                            <x-filament::badge color="gray">{{ $ability }}</x-filament::badge>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <button
                                type="button"
                                wire:click="confirmDeleteToken({{ $token->id }})"
                                wire:loading.attr="disabled"
                                aria-label="{{ __('messages.delete') }} {{ $token->name }}"
                                class="inline-flex min-h-[44px] min-w-[44px] shrink-0 items-center justify-center rounded-lg text-danger-600 hover:bg-danger-50 focus:outline-none focus:ring-2 focus:ring-danger-500 dark:text-danger-400 dark:hover:bg-danger-500/10"
                            >
                                <x-filament::icon icon="heroicon-m-trash" class="h-5 w-5" />
                            </button>
                        </div>
                    @endforeach
                </div>

                {{-- Tabla en escritorio (>= 768px) --}}
                <div class="-mx-6 -my-4 hidden overflow-x-auto md:block">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50 dark:border-white/10 dark:bg-white/5">
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    {{ __('messages.api_tokens_col_name') }}
                                </th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    {{ __('messages.api_tokens_col_abilities') }}
                                </th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    {{ __('messages.api_tokens_col_created') }}
                                </th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    {{ __('messages.api_tokens_col_last_used') }}
                                </th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    {{ __('messages.api_tokens_col_expires') }}
                                </th>
                                <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    {{ __('messages.api_tokens_col_actions') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @foreach($this->tokens as $token)
                                <tr class="transition-colors hover:bg-gray-50 dark:hover:bg-white/5">
                                    <td class="px-5 py-4">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 dark:bg-indigo-500/10">
                                                <x-filament::icon icon="heroicon-m-key" class="h-4 w-4 text-indigo-600 dark:text-indigo-400" />
                                            </div>
                                            <span class="break-all text-sm font-semibold text-gray-950 dark:text-white">{{ $token->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach(($token->abilities ?: ['*']) as $ability)
                                                <x-filament::badge color="gray">{{ $ability }}</x-filament::badge>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-xs text-gray-600 dark:text-gray-400">
                                        {{ $token->created_at->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-xs">
                                        @if($token->last_used_at)
                                            <span class="text-gray-600 dark:text-gray-400">{{ $token->last_used_at->translatedFormat('d M Y, H:i') }}</span>
                                        @else
                                            <span class="italic text-gray-400 dark:text-gray-500">{{ __('messages.api_tokens_never') }}</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-xs">
                                        @if($token->expires_at)
                                            @if($token->expires_at->isPast())
                                                <x-filament::badge color="danger">
                                                    {{ $token->expires_at->translatedFormat('d M Y') }}
                                                </x-filament::badge>
                                            @else
                                                <span class="text-gray-600 dark:text-gray-400">{{ $token->expires_at->translatedFormat('d M Y') }}</span>
                                            @endif
                                        @else
                                            <x-filament::badge color="gray">
                                                {{ __('messages.api_tokens_no_expiry') }}
                                            </x-filament::badge>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <x-filament::icon-button
                                            color="danger"
                                            icon="heroicon-m-trash"
                                            size="sm"
                                            wire:click="confirmDeleteToken({{ $token->id }})"
                                            wire:loading.attr="disabled"
                                            :tooltip="__('messages.delete')"
                                            :label="__('messages.delete')"
                                        />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Contador fuera de overflow-x-auto y correctamente pluralizado --}}
                @php
                    $tokenTotal = $this->tokens->count();
                @endphp
                <div class="mt-4 border-t border-gray-100 pt-3 dark:border-white/5">
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        {{ trans_choice('messages.tokens_count', $tokenTotal, ['count' => $tokenTotal]) }}
                    </p>
                </div>
            @endif
        </x-filament::section>
    </div>

    {{-- Modal Filament de confirmación para eliminar token --}}
    <x-filament::modal id="confirm-delete-token" width="md" :close-by-clicking-away="true">
        <x-slot name="heading">
            {{ __('messages.delete') }}
        </x-slot>

        <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ __('messages.api_tokens_delete_confirm') }}
        </p>

        <x-slot name="footerActions">
            <x-filament::button color="gray" wire:click="cancelDeleteToken">
                {{ __('filament.cancel') }}
            </x-filament::button>
            <x-filament::button color="danger" wire:click="deleteToken" wire:loading.attr="disabled">
                {{ __('filament.delete') }}
            </x-filament::button>
        </x-slot>
    </x-filament::modal>
</x-filament-panels::page>
