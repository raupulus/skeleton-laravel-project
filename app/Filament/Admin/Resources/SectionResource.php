<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Components\ContentFormComponents;
use App\Filament\Components\ImageCropField;
use App\Models\Section;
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
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/**
 * Recurso Filament para gestionar las secciones dinámicas del frontend.
 */
class SectionResource extends Resource
{
    protected static ?string $model = Section::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'title';

    /**
     * Devuelve el título traducido del resultado en la búsqueda global.
     */
    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        /** @var Section $record */
        return $record->getTranslation('title', app()->getLocale()) ?: ($record->slug ?? $record->zone);
    }

    /**
     * Devuelve el label del modelo traducido.
     */
    public static function getModelLabel(): string
    {
        return __('filament.section');
    }

    /**
     * Devuelve el label plural del modelo traducido.
     */
    public static function getPluralModelLabel(): string
    {
        return __('filament.sections');
    }

    /**
     * Devuelve el grupo de navegación traducido.
     */
    public static function getNavigationGroup(): ?string
    {
        return __('filament.nav_frontend');
    }

    /**
     * Permite acceder y restaurar registros con borrado lógico.
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            // Imagen con cropper 16:9 — primer campo, ancho completo
            ImageCropField::make16x9('image', 'sections'),

            // Traducciones con labels correctos y editor compacto móvil
            Tabs::make(__('filament.translations'))->tabs([
                Tab::make(__('filament.tab_spanish'))->schema([
                    ContentFormComponents::primaryTranslatableText('title.es', __('filament.title').' (ES)'),
                    Forms\Components\Textarea::make('description.es')->label(__('filament.description').' (ES)')->maxLength(1000),
                    ContentFormComponents::compactMarkdownEditor('content.es', __('filament.content').' (ES)'),
                ]),
                Tab::make(__('filament.tab_english'))->schema([
                    Forms\Components\TextInput::make('title.en')->label(__('filament.title').' (EN)')->maxLength(255),
                    Forms\Components\Textarea::make('description.en')->label(__('filament.description').' (EN)')->maxLength(1000),
                    ContentFormComponents::compactMarkdownEditor('content.en', __('filament.content').' (EN)'),
                ]),
            ])->columnSpanFull(),

            // Slug debajo del título, ancho completo
            ContentFormComponents::slugField(),

            // Zone y Order con labels traducidos
            Forms\Components\TextInput::make('zone')
                ->label(__('filament.zone'))
                ->required()
                ->maxLength(100)
                ->datalist(fn () => Section::query()
                    ->select('zone')
                    ->distinct()
                    ->whereNotNull('zone')
                    ->pluck('zone')
                    ->toArray()
                ),
            Forms\Components\TextInput::make('order')
                ->label(__('filament.order'))
                ->integer()
                ->minValue(0)
                ->maxValue(2147483647)
                ->required()
                ->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('zone')
                ->label(__('filament.zone'))
                ->badge()
                ->color('primary')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('title')
                ->label(__('filament.title'))
                ->searchable()
                ->wrap()
                ->limit(45)
                ->tooltip(static fn (mixed $state): ?string => is_string($state) && mb_strlen($state) > 45 ? $state : null),
            Tables\Columns\TextColumn::make('slug')
                ->label(__('filament.slug'))
                ->searchable()
                ->sortable()
                ->color('gray')
                ->limit(35)
                ->toggleable(),
            Tables\Columns\TextColumn::make('order')
                ->label(__('filament.order'))
                ->numeric()
                ->sortable()
                ->toggleable(),
            Tables\Columns\TextColumn::make('updated_at')
                ->label(__('filament.updated_at'))
                ->dateTime('d/m/Y H:i')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ])
            ->filters([
                Tables\Filters\SelectFilter::make('zone')
                    ->label(__('filament.zone'))
                    ->options(fn () => Section::query()->select('zone')->distinct()->pluck('zone', 'zone')->toArray()),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                    RestoreAction::make(),
                    ForceDeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                DeleteBulkAction::make()->authorizeIndividualRecords('delete'),
                RestoreBulkAction::make()->authorizeIndividualRecords('restore'),
                ForceDeleteBulkAction::make()->authorizeIndividualRecords('forceDelete'),
            ])
            ->defaultSort('zone', 'asc')
            ->defaultPaginationPageOption(25);
    }

    /** @return array<string, PageRegistration> */
    public static function getPages(): array
    {
        return [
            'index' => SectionResource\Pages\ListSections::route('/'),
            'create' => SectionResource\Pages\CreateSection::route('/create'),
            'edit' => SectionResource\Pages\EditSection::route('/{record}/edit'),
        ];
    }
}
