<x-guest-layout :title="__('messages.auth_register_title')" :description="__('messages.auth_register_description')">
    <h1 class="text-xl font-bold text-gray-900 mb-4 text-center">{{ __('Register') }}</h1>

    <form method="POST" action="{{ route('register') }}" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                :aria-describedby="$errors->has('name') ? 'name-error' : null"
            />
            <x-input-error id="name-error" :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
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

        <div class="mt-4 rounded-lg bg-gray-50 border border-gray-200 p-3 space-y-2">
            <p class="text-xs text-gray-600 leading-relaxed">
                {{ __('messages.gdpr_register_notice', ['site' => setting('site_title', config('app.name')), 'email' => setting('contact_email', config('mail.from.address'))]) }}
            </p>
            <div class="flex items-start gap-2">
                <input
                    id="privacy"
                    type="checkbox"
                    name="privacy"
                    value="1"
                    @checked(old('privacy'))
                    required
                    aria-invalid="{{ $errors->has('privacy') ? 'true' : 'false' }}"
                    @if($errors->has('privacy')) aria-describedby="privacy-error" @endif
                    class="mt-1 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                >
                <label for="privacy" class="text-sm text-gray-700">
                    {{ __('messages.contact_privacy_accept') }}
                    <a href="{{ route('privacy') }}" class="text-indigo-600 underline hover:text-indigo-700">{{ __('messages.contact_privacy_link') }}</a>
                </label>
            </div>
            <x-input-error id="privacy-error" :messages="$errors->get('privacy')" class="mt-1" />
        </div>

        <x-recaptcha-script action="register" />
        <x-input-error id="recaptcha-error" :messages="$errors->get('g-recaptcha-response')" class="mt-2" />

        <div class="flex flex-wrap items-center justify-between gap-3 mt-4">
            <a class="inline-flex items-center min-h-[44px] underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="min-h-[44px]" x-bind:disabled="submitting">
                <span x-show="!submitting">{{ __('Register') }}</span>
                <span x-cloak x-show="submitting">{{ __('messages.submitting') }}</span>
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
