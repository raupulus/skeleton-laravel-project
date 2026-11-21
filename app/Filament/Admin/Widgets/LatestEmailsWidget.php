<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Filament\Admin\Resources\SentEmailResource;
use App\Models\SentEmail;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

/**
 * Widget que muestra los últimos 5 emails enviados por la plataforma
 * en el Dashboard Admin. Solo lectura con acceso directo al detalle.
 */
class LatestEmailsWidget extends BaseWidget
{
    /** @var int Orden del widget en el dashboard */
    protected static ?int $sort = 3;

    /** @var int|string|array<string, int|null> Ancho de columna del widget */
    protected int|string|array $columnSpan = 'full';

    /**
     * Solo los administradores activos pueden ver este widget.
     */
    public static function canView(): bool
    {
        return auth()->user()?->isActiveAdmin() ?? false;
    }

    /**
     * Devuelve el heading traducido del widget.
     */
    public function getHeading(): ?string
    {
        return __('filament.latest_emails');
    }

    /**
     * Configura la tabla del widget con los últimos emails.
     */
    public function table(Table $table): Table
    {
        return $table
            ->heading(__('filament.latest_emails'))
            ->query(SentEmail::query()->latest()->limit(5))
            ->columns([
                TextColumn::make('to')
                    ->label(__('filament.to'))
                    ->wrap()
                    ->limit(35)
                    ->tooltip(static fn (?string $state): ?string => is_string($state) && mb_strlen($state) > 35 ? $state : null),
                TextColumn::make('subject')
                    ->label(__('filament.subject'))
                    ->wrap()
                    ->limit(50)
                    ->tooltip(static fn (?string $state): ?string => is_string($state) && mb_strlen($state) > 50 ? $state : null)
                    ->toggleable(),
                TextColumn::make('status')
                    ->label(__('filament.status'))
                    ->badge(),
                TextColumn::make('created_at')
                    ->label(__('filament.created_at'))
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(),
            ])
            ->recordActions([
                Action::make('view')
                    ->label(__('filament.view'))
                    ->icon('heroicon-o-eye')
                    ->url(static fn (SentEmail $record): string => SentEmailResource::getUrl('view', ['record' => $record])),
            ])
            ->paginated(false);
    }
}
