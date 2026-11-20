<?php

namespace App\Filament\Admin\Resources;

use App\Enums\Role;
use App\Filament\Components\ImageCropField;
use App\Models\User;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms;
use Filament\Resources\Pages\PageRegistration;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rules\Unique;

/**
 * Recurso Filament para gestionar los usuarios en el panel admin.
 */
class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    /**
     * Atributos para la búsqueda global de Filament.
     *
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'email'];
    }

    public static function getModelLabel(): string
    {
        return __('filament.user');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.users');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('filament.nav_system');
    }

    /**
     * Permite filtrar y restaurar usuarios con borrado lógico, limitando al rol Admin a usuarios estándar ([BPANEL-04]).
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);

        if (! auth()->user()?->isSuperAdmin()) {
            $query->where('role', Role::User->value);
        }

        return $query;
    }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            // Avatar con cropper 4:3 — primer campo, ancho completo
            ImageCropField::make4x3('avatar', 'avatars'),
            Forms\Components\TextInput::make('name')
                ->label(__('filament.name'))
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('email')
                ->label(__('filament.email'))
                ->email()
                ->required()
                ->maxLength(255)
                ->mutateStateForValidationUsing(static fn (?string $state): ?string => filled($state) ? mb_strtolower(trim($state)) : null)
                ->dehydrateStateUsing(static fn (string $state): string => mb_strtolower(trim($state)))
                ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule) => $rule->whereNull('deleted_at')),
            Forms\Components\TextInput::make('password')
                ->label(__('filament.password'))
                ->password()
                ->revealable()
                ->required(fn ($record) => ! $record)
                ->maxLength(128)
                ->rule(Password::defaults())
                ->dehydrated(fn ($state) => filled($state)),
            Forms\Components\Select::make('role')
                ->label(__('filament.role'))
                ->options(fn () => collect(Role::cases())
                    ->filter(fn (Role $r) => auth()->user()?->isSuperAdmin() || ! $r->isAdmin())
                    ->mapWithKeys(fn (Role $r) => [$r->value => $r->label()]))
                ->default(Role::User->value)
                ->required(),
            Forms\Components\Toggle::make('is_active')
                ->label(__('filament.is_active'))
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')
                ->label(__('filament.name'))
                ->searchable()
                ->sortable()
                ->wrap()
                ->limit(35)
                ->tooltip(static fn (mixed $state): ?string => is_string($state) && mb_strlen($state) > 35 ? $state : null),
            Tables\Columns\TextColumn::make('email')
                ->label(__('filament.email'))
                ->searchable()
                ->sortable()
                ->wrap()
                ->limit(40)
                ->tooltip(static fn (mixed $state): ?string => is_string($state) && mb_strlen($state) > 40 ? $state : null)
                ->toggleable(),
            Tables\Columns\TextColumn::make('role')
                ->label(__('filament.role'))
                ->badge(),
            Tables\Columns\IconColumn::make('is_active')
                ->label(__('filament.is_active'))
                ->boolean(),
            Tables\Columns\TextColumn::make('created_at')
                ->label(__('filament.created_at'))
                ->dateTime('d/m/Y')
                ->sortable()
                ->toggleable(),
        ])->filters([
            Tables\Filters\SelectFilter::make('role')
                ->label(__('filament.role'))
                ->options(Role::class),
            Tables\Filters\TernaryFilter::make('is_active')
                ->label(__('filament.is_active')),
            Tables\Filters\TrashedFilter::make(),
        ])->actions([
            ActionGroup::make([
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ]),
        ])->bulkActions([
            DeleteBulkAction::make()->authorizeIndividualRecords('delete'),
            RestoreBulkAction::make()->authorizeIndividualRecords('restore'),
            ForceDeleteBulkAction::make()->authorizeIndividualRecords('forceDelete'),
        ])->defaultSort('created_at', 'desc');
    }

    /**
     * @return array<string, PageRegistration>
     */
    public static function getPages(): array
    {
        return [
            'index' => UserResource\Pages\ListUsers::route('/'),
            'create' => UserResource\Pages\CreateUser::route('/create'),
            'edit' => UserResource\Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
