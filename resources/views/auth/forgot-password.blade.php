<x-guest-layout :title="__('messages.auth_forgot_title')" :description="__('messages.auth_forgot_description')">
    <h1 class="text-xl font-bold text-gray-900 mb-4 text-center">{{ __('Forgot your password?') }}</h1>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="email"
                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                :aria-describedby="$errors->has('email') ? 'email-error' : null"
            />
            <x-input-error id="email-error" :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-recaptcha-script action="forgot_password" />
        <x-input-error id="recaptcha-error" :messages="$errors->get('g-recaptcha-response')" class="mt-2" />

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="min-h-[44px]" x-bind:disabled="submitting">
                <span x-show="!submitting">{{ __('Email Password Reset Link') }}</span>
                <span x-cloak x-show="submitting">{{ __('messages.submitting') }}</span>
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
