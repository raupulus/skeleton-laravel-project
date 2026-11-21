<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex min-w-0 items-center gap-4">
                @if($avatarUrl)
                    <img
                        src="{{ $avatarUrl }}"
                        alt="{{ $userName }}"
                        class="h-14 w-14 shrink-0 rounded-2xl object-cover ring-2 ring-primary-500/20"
                    >
                @else
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-primary-50 text-lg font-bold text-primary-600 ring-1 ring-primary-500/20 dark:bg-primary-500/10 dark:text-primary-400">
                        {{ $initials }}
                    </div>
                @endif

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="fi-account-widget-heading text-base font-bold leading-6 text-gray-950 dark:text-white">
                            {{ __('messages.welcome_greeting', ['name' => $userName]) }}
                        </h2>
                        <x-filament::badge color="primary" size="sm">
                            {{ $roleLabel }}
                        </x-filament::badge>
                        <x-filament::badge :color="$isVerified ? 'success' : 'warning'" size="sm">
                            {{ $isVerified ? __('filament.email_verified') : __('filament.email_unverified') }}
                        </x-filament::badge>
                    </div>
                    <p class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">
                        {{ $userEmail }} · {{ __('filament.member_since', ['date' => $memberSince]) }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-filament::button
                    size="sm"
                    color="gray"
                    icon="heroicon-m-user"
                    tag="a"
                    :href="\App\Filament\Panel\Pages\EditProfile::getUrl()"
                >
                    {{ __('filament.my_profile') }}
                </x-filament::button>
                <x-filament::button
                    size="sm"
                    color="primary"
                    icon="heroicon-m-key"
                    tag="a"
                    :href="\App\Filament\Panel\Pages\ApiTokens::getUrl()"
                >
                    {{ __('filament.api_tokens_nav') }}
                </x-filament::button>
                <x-filament::button
                    size="sm"
                    color="gray"
                    icon="heroicon-m-code-bracket"
                    tag="a"
                    :href="url('/docs')"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    {{ __('filament.api_docs') }}
                </x-filament::button>
                <x-filament::button
                    size="sm"
                    color="gray"
                    icon="heroicon-m-globe-alt"
                    tag="a"
                    :href="route('home')"
                >
                    {{ __('filament.go_to_website') }}
                </x-filament::button>
                <form method="POST" action="{{ route('filament.panel.auth.logout') }}" class="inline-flex">
                    @csrf
                    <x-filament::button
                        type="submit"
                        size="sm"
                        color="gray"
                        icon="heroicon-m-arrow-left-on-rectangle"
                    >
                        {{ __('filament.logout') }}
                    </x-filament::button>
                </form>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
