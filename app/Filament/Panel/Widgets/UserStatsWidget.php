<?php

declare(strict_types=1);

namespace App\Filament\Panel\Widgets;

use App\Actions\CreateUserTokenAction;
use App\Filament\Panel\Pages\ApiTokens;
use App\Filament\Panel\Pages\EditProfile;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Tarjetas KPI de resumen del usuario autenticado en /panel.
 */
class UserStatsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected ?string $pollingInterval = null;

    /**
     * Construye las métricas personales del usuario autenticado.
     *
     * @return array<int, Stat>
     */
    protected function getStats(): array
    {
        /** @var User $user */
        $user = auth()->user();

        $maxTokens = CreateUserTokenAction::DEFAULT_MAX_TOKENS;
        $activeTokens = $user->tokens()->count();
        $availableTokens = max(0, $maxTokens - $activeTokens);

        $lastUsedToken = $user->tokens()
            ->whereNotNull('last_used_at')
            ->orderByDesc('last_used_at')
            ->first();

        $isVerified = $user->hasVerifiedEmail();
        $tokenColor = $activeTokens >= $maxTokens ? 'danger' : ($activeTokens >= (int) ($maxTokens * 0.8) ? 'warning' : 'primary');

        return [
            Stat::make(
                __('filament.user_stat_account_status'),
                $isVerified ? __('filament.user_stat_account_verified') : __('filament.user_stat_account_pending')
            )
                ->description(__('filament.member_since', ['date' => format_date($user->created_at, 'd/m/Y')]))
                ->descriptionIcon($isVerified ? 'heroicon-m-check-badge' : 'heroicon-m-exclamation-triangle')
                ->color($isVerified ? 'success' : 'warning')
                ->url(EditProfile::getUrl()),

            Stat::make(
                __('filament.user_stat_api_tokens'),
                "{$activeTokens} / {$maxTokens}"
            )
                ->description(__('filament.user_stat_tokens_available', ['count' => $availableTokens, 'max' => $maxTokens]))
                ->descriptionIcon('heroicon-m-key')
                ->color($tokenColor)
                ->url(ApiTokens::getUrl()),

            Stat::make(
                __('filament.user_stat_last_api_activity'),
                $lastUsedToken?->last_used_at
                    ? format_date($lastUsedToken->last_used_at, 'd/m/Y H:i')
                    : __('filament.user_stat_no_api_activity')
            )
                ->description(
                    $lastUsedToken
                        ? __('filament.user_stat_last_token_used', ['name' => $lastUsedToken->name])
                        : __('filament.user_stat_no_api_activity_desc')
                )
                ->descriptionIcon('heroicon-m-clock')
                ->color($lastUsedToken ? 'info' : 'gray')
                ->url(ApiTokens::getUrl()),
        ];
    }
}
