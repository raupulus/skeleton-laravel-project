<?php

namespace App\Filament\Admin\Resources;

use App\Enums\SettingType;
use App\Filament\Components\ImageCropField;
use App\Models\Setting;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Pages\PageRegistration;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Recurso Filament para gestionar las configuraciones del sistema.
 */
class SettingResource extends Resource
{
    /** @var list<string> */
    public const PROTECTED_KEYS = ['site_title', 'site_description', 'contact_email'];

    protected static ?string $model = Setting::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'display_name';

    /**
     * Devuelve el label del modelo traducido.
     */
    public static function getModelLabel(): string
    {
        return __('filament.setting');
    }

    /**
     * Devuelve el label plural del modelo traducido.
     */
    public static function getPluralModelLabel(): string
    {
        return __('filament.settings');
    }

    /**
     * Devuelve el grupo de navegación traducido.
     */
    public static function getNavigationGroup(): ?string
    {
        return __('filament.nav_system');
    }

    /**
     * Define el formulario del recurso Configuración con campo de valor dinámico según type ([BPANEL-03]).
     */
    public static function form(Schema $form): Schema
    {
        return $form->schema([
            // 1. Display name — primer campo, ancho completo
            Forms\Components\TextInput::make('display_name')
                ->label(__('filament.display_name'))
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            // 2. Key y Type juntos (50%-50%)
            Forms\Components\TextInput::make('key')
                ->label(__('filament.key'))
                ->required()
                ->maxLength(255)
                ->regex('/^[a-z][a-z0-9_]*$/')
                ->unique(ignoreRecord: true)
                ->disabled(static fn (?Setting $record): bool => $record !== null && in_array($record->key, self::PROTECTED_KEYS, true))
                ->dehydrated(static fn (?Setting $record): bool => $record === null || ! in_array($record->key, self::PROTECTED_KEYS, true))
                ->helperText(static fn (?Setting $record): ?string => $record !== null && in_array($record->key, self::PROTECTED_KEYS, true) ? __('filament.setting_delete_protected') : null),
            Forms\Components\Select::make('type')
                ->label(__('filament.type'))
                ->options(SettingType::class)
                ->required()
                ->default(SettingType::Text->value)
                ->live(),

            // 3. Value dinámico según el tipo seleccionado
            Forms\Components\TextInput::make('value')
                ->label(__('filament.value'))
                ->maxLength(65535)
                ->visible(fn (Get $get): bool => self::resolveType($get) === SettingType::Text->value)
                ->dehydrated(fn (Get $get): bool => self::resolveType($get) === SettingType::Text->value)
                ->columnSpanFull(),
            Forms\Components\Textarea::make('value')
                ->label(__('filament.value'))
                ->rows(4)
                ->maxLength(65535)
                ->visible(fn (Get $get): bool => self::resolveType($get) === SettingType::Textarea->value)
                ->dehydrated(fn (Get $get): bool => self::resolveType($get) === SettingType::Textarea->value)
                ->columnSpanFull(),
            Forms\Components\TextInput::make('value')
                ->label(__('filament.value'))
                ->numeric()
                ->visible(fn (Get $get): bool => self::resolveType($get) === SettingType::Number->value)
                ->dehydrated(fn (Get $get): bool => self::resolveType($get) === SettingType::Number->value)
                ->columnSpanFull(),
            Forms\Components\Toggle::make('value')
                ->label(__('filament.value'))
                ->afterStateHydrated(function (Forms\Components\Toggle $component, mixed $state): void {
                    $component->state(filter_var($state, FILTER_VALIDATE_BOOL));
                })
                ->dehydrateStateUsing(static fn (bool $state): string => $state ? '1' : '0')
                ->visible(fn (Get $get): bool => self::resolveType($get) === SettingType::Boolean->value)
                ->dehydrated(fn (Get $get): bool => self::resolveType($get) === SettingType::Boolean->value)
                ->columnSpanFull(),
            Forms\Components\Textarea::make('value')
                ->label(__('filament.value'))
                ->rows(5)
                ->maxLength(65535)
                ->json()
                ->visible(fn (Get $get): bool => self::resolveType($get) === SettingType::Json->value)
                ->dehydrated(fn (Get $get): bool => self::resolveType($get) === SettingType::Json->value)
                ->columnSpanFull(),
            ImageCropField::make16x9('value', 'settings', label: __('filament.value'))
                ->visible(fn (Get $get): bool => self::resolveType($get) === SettingType::Image->value)
                ->dehydrated(fn (Get $get): bool => self::resolveType($get) === SettingType::Image->value),

            // 4. Group y Order juntos (50%-50%)
            Forms\Components\TextInput::make('group')
                ->label(__('filament.group'))
                ->required()
                ->maxLength(100)
                ->datalist(fn () => Setting::query()
                    ->select('group')
                    ->distinct()
                    ->whereNotNull('group')
                    ->pluck('group')
                    ->toArray()
                )
                ->default('general'),
            Forms\Components\TextInput::make('order')
                ->label(__('filament.order'))
                ->integer()
                ->minValue(0)
                ->maxValue(2147483647)
                ->required()
                ->default(0),

            // 5. Details
            Forms\Components\Textarea::make('details')
                ->label(__('filament.details'))
                ->maxLength(65535)
                ->columnSpanFull(),
        ]);
    }

    /**
     * Resuelve el tipo de configuración en formato string desde el estado reactivo del formulario.
     */
    private static function resolveType(Get $get): string
    {
        $type = $get('type');

        if ($type instanceof SettingType) {
            return $type->value;
        }

        return is_string($type) && $type !== '' ? $type : SettingType::Text->value;
    }

    /**
     * Define la tabla del recurso Configuración.
     */
    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('key')
                ->label(__('filament.key'))
                ->searchable()
                ->sortable()
                ->limit(35),
            Tables\Columns\TextColumn::make('display_name')
                ->label(__('filament.display_name'))
                ->searchable()
                ->wrap()
                ->limit(40)
                ->tooltip(static fn (mixed $state): ?string => is_string($state) && mb_strlen($state) > 40 ? $state : null),
            Tables\Columns\TextColumn::make('value')
                ->label(__('filament.value'))
                ->wrap()
                ->limit(50)
                ->tooltip(static fn (mixed $state): ?string => is_string($state) && mb_strlen($state) > 50 ? $state : null)
                ->toggleable(),
            Tables\Columns\TextColumn::make('group')
                ->label(__('filament.group'))
                ->sortable()
                ->toggleable(),
        ])
            ->filters([
                Tables\Filters\SelectFilter::make('group')
                    ->label(__('filament.group'))
                    ->options(fn () => Setting::query()->select('group')->distinct()->whereNotNull('group')->pluck('group', 'group')->toArray()),
            ])
            ->actions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make()
                        ->hidden(static fn (Setting $record): bool => in_array($record->key, self::PROTECTED_KEYS, true)),
                ]),
            ])
            ->defaultSort('order', 'asc');
    }

    /**
     * @return array<string, PageRegistration>
     */
    public static function getPages(): array
    {
        return [
            'index' => SettingResource\Pages\ListSettings::route('/'),
            'create' => SettingResource\Pages\CreateSetting::route('/create'),
            'edit' => SettingResource\Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
