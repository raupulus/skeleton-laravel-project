<x-guest-layout :title="__('messages.auth_confirm_title')" :description="__('messages.auth_confirm_description')">
    <h1 class="text-xl font-bold text-gray-900 mb-4 text-center">{{ __('Confirm Password') }}</h1>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                :aria-describedby="$errors->has('password') ? 'password-error' : null"
            />
            <x-input-error id="password-error" :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button class="min-h-[44px]" x-bind:disabled="submitting">
                <span x-show="!submitting">{{ __('Confirm') }}</span>
                <span x-cloak x-show="submitting">{{ __('messages.submitting') }}</span>
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
