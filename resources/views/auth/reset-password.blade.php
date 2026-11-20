<x-guest-layout :title="__('messages.auth_reset_title')" :description="__('messages.auth_reset_description')">
    <h1 class="text-xl font-bold text-gray-900 mb-4 text-center">{{ __('Reset Password') }}</h1>

    <form method="POST" action="{{ route('password.store') }}" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email', $request->email)"
                required
                autofocus
                autocomplete="username"
                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                :aria-describedby="$errors->has('email') ? 'email-error' : null"
            />
            <x-input-error id="email-error" :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                :aria-describedby="$errors->has('password') ? 'password-error' : null"
            />
            <x-input-error id="password-error" :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                :aria-describedby="$errors->has('password_confirmation') ? 'password-confirmation-error' : null"
            />
            <x-input-error id="password-confirmation-error" :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-recaptcha-script action="reset_password" />
        <x-input-error id="recaptcha-error" :messages="$errors->get('g-recaptcha-response')" class="mt-2" />

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="min-h-[44px]" x-bind:disabled="submitting">
                <span x-show="!submitting">{{ __('Reset Password') }}</span>
                <span x-cloak x-show="submitting">{{ __('messages.submitting') }}</span>
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
