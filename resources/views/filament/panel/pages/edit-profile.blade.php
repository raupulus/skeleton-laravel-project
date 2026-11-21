<x-filament-panels::page>
    <div class="flex flex-col gap-6">
        <form wire:submit="save" class="flex flex-col gap-6">
            {{ $this->form }}

            <div class="flex justify-end">
                <x-filament::button type="submit" size="lg" icon="heroicon-m-check">
                    {{ __('messages.save') }}
                </x-filament::button>
            </div>
        </form>

        {{-- Zona de peligro: desactivación y borrado lógico de la propia cuenta --}}
        <x-filament::section
            icon="heroicon-o-exclamation-triangle"
            icon-color="danger"
            :heading="__('filament.profile_section_danger')"
            :description="__('filament.profile_section_danger_desc')"
            collapsible
            collapsed
        >
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ __('filament.profile_delete_account_confirm_desc') }}
                </p>
                <x-filament::button
                    type="button"
                    color="danger"
                    icon="heroicon-m-trash"
                    wire:click="openDeleteAccountModal"
                    class="shrink-0"
                >
                    {{ __('filament.profile_delete_account') }}
                </x-filament::button>
            </div>
        </x-filament::section>
    </div>

    {{-- Modal de confirmación para eliminar la propia cuenta --}}
    <x-filament::modal id="confirm-delete-account" width="md" :close-by-clicking-away="true">
        <x-slot name="heading">
            {{ __('filament.profile_delete_account_confirm_title') }}
        </x-slot>

        <div class="flex flex-col gap-4">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ __('filament.profile_delete_account_confirm_desc') }}
            </p>

            <div>
                <label for="delete-account-password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('filament.current_password') }}
                </label>
                <x-filament::input.wrapper>
                    <x-filament::input
                        id="delete-account-password"
                        type="password"
                        wire:model="deletePassword"
                        wire:keydown.enter="deleteAccount"
                        autocomplete="current-password"
                    />
                </x-filament::input.wrapper>
                @error('deletePassword')
                    <p class="mt-1.5 text-xs text-danger-600 dark:text-danger-400" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <x-slot name="footerActions">
            <x-filament::button color="gray" wire:click="cancelDeleteAccount">
                {{ __('filament.cancel') }}
            </x-filament::button>
            <x-filament::button color="danger" wire:click="deleteAccount" wire:loading.attr="disabled">
                {{ __('filament.profile_delete_account') }}
            </x-filament::button>
        </x-slot>
    </x-filament::modal>
</x-filament-panels::page>
