<x-guest-layout :title="__('messages.auth_login_title')" :description="__('messages.auth_login_description')">
    <h1 class="text-xl font-bold text-gray-900 mb-4 text-center">{{ __('Log in') }}</h1>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ submitting: false }" @submit="submitting = true">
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
                autocomplete="current-password"
                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                :aria-describedby="$errors->has('password') ? 'password-error' : null"
            />
            <x-input-error id="password-error" :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center min-h-[44px] cursor-pointer">
                <input id="remember_me" type="checkbox" @checked(old('remember')) class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <x-recaptcha-script action="login" />
        <x-input-error id="recaptcha-error" :messages="$errors->get('g-recaptcha-response')" class="mt-2" />

        <div class="flex flex-wrap items-center justify-between gap-3 mt-4">
            @if (Route::has('password.request'))
                <a class="inline-flex items-center min-h-[44px] underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="min-h-[44px]" x-bind:disabled="submitting">
                <span x-show="!submitting">{{ __('Log in') }}</span>
                <span x-cloak x-show="submitting">{{ __('messages.submitting') }}</span>
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
