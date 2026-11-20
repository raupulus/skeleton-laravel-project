@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <x-breadcrumbs :items="$seo->getBreadcrumbs()" />

    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-8">{{ __('messages.contact') }}</h1>

    <form action="{{ route('contact.send') }}" method="POST" class="space-y-6" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf
        <div>
            <x-input-label for="name" :value="__('messages.contact_name')" />
            <x-text-input id="name" name="name" type="text" :value="old('name')" required maxlength="255" autocomplete="name" class="mt-1 block w-full" aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" :aria-describedby="$errors->has('name') ? 'name-error' : null" />
            <x-input-error id="name-error" :messages="$errors->get('name')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="email" :value="__('messages.contact_email')" />
            <x-text-input id="email" name="email" type="email" :value="old('email')" required maxlength="255" autocomplete="email" class="mt-1 block w-full" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" :aria-describedby="$errors->has('email') ? 'email-error' : null" />
            <x-input-error id="email-error" :messages="$errors->get('email')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="subject" :value="__('messages.contact_subject')" />
            <x-text-input id="subject" name="subject" type="text" :value="old('subject')" required maxlength="255" class="mt-1 block w-full" aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}" :aria-describedby="$errors->has('subject') ? 'subject-error' : null" />
            <x-input-error id="subject-error" :messages="$errors->get('subject')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="message" :value="__('messages.contact_message')" />
            <textarea name="message" id="message" rows="5" required maxlength="5000" aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}" @if($errors->has('message')) aria-describedby="message-error" @endif class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('message') }}</textarea>
            <x-input-error id="message-error" :messages="$errors->get('message')" class="mt-1" />
        </div>
        <div class="rounded-lg bg-gray-50 border border-gray-200 p-4 space-y-3">
            <p class="text-xs text-gray-600 leading-relaxed">
                {{ __('messages.gdpr_contact_notice', ['site' => setting('site_title', config('app.name')), 'email' => setting('contact_email', config('mail.from.address'))]) }}
            </p>
            <div class="flex items-start gap-2">
                <input type="checkbox" name="privacy" id="privacy" value="1" @checked(old('privacy')) required aria-invalid="{{ $errors->has('privacy') ? 'true' : 'false' }}" @if($errors->has('privacy')) aria-describedby="privacy-error" @endif class="mt-1 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <label for="privacy" class="text-sm text-gray-700">{{ __('messages.contact_privacy_accept') }} <a href="{{ route('privacy') }}" class="text-indigo-600 underline">{{ __('messages.contact_privacy_link') }}</a></label>
            </div>
            <x-input-error id="privacy-error" :messages="$errors->get('privacy')" class="mt-1" />
        </div>
        <x-recaptcha-script action="contact" />
        <x-input-error id="recaptcha-error" :messages="$errors->get('g-recaptcha-response')" class="mt-1" />
        <x-primary-button variant="indigo" class="w-full py-3 min-h-[44px] text-sm" x-bind:disabled="submitting">
            <span x-show="!submitting">{{ __('messages.contact_send') }}</span>
            <span x-cloak x-show="submitting">{{ __('messages.submitting') }}</span>
        </x-primary-button>
    </form>
</div>
@endsection
