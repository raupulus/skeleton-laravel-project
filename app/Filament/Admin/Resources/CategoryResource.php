<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources;

use App\Filament\Components\ContentFormComponents;
use App\Filament\Components\ImageCropField;
use App\Models\Category;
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
 * Recurso Filament para gestionar las categorías en el panel admin.
 */
class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'slug';

    /**
     * Atributos para la búsqueda global de Filament.
     *
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['slug', 'name'];
    }

    /**
     * Devuelve el título traducido del resultado en la búsqueda global.
     */
    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        /** @var Category $record */
        return $record->getTranslation('name', app()->getLocale()) ?: $record->slug;
    }

    /**
     * Devuelve el label del modelo traducido.
     */
    public static function getModelLabel(): string
    {
        return __('filament.category');
    }

    /**
     * Devuelve el label plural del modelo traducido.
     */
    public static function getPluralModelLabel(): string
    {
        return __('filament.categories');
    }

    /**
     * Devuelve el grupo de navegación traducido.
     */
    public static function getNavigationGroup(): ?string
    {
        return __('filament.nav_content');
    }

    /**
     * Permite acceder y restaurar registros con borrado lógico.
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('parent')
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            ImageCropField::make16x9('image', 'categories'),

            Tabs::make(__('filament.translations'))->tabs([
                Tab::make(__('filament.tab_spanish'))->schema([
                    ContentFormComponents::primaryTranslatableText('name.es', __('filament.name').' (ES)'),
                    Forms\Components\Textarea::make('description.es')->label(__('filament.description').' (ES)')->maxLength(1000),
                ]),
                Tab::make(__('filament.tab_english'))->schema([
                    Forms\Components\TextInput::make('name.en')->label(__('filament.name').' (EN)')->maxLength(255),
                    Forms\Components\Textarea::make('description.en')->label(__('filament.description').' (EN)')->maxLength(1000),
                ]),
            ])->columnSpanFull(),

            ContentFormComponents::slugField(columnSpanFull: false),

            Forms\Components\Select::make('parent_id')
                ->label(__('filament.parent_category'))
                ->relationship(
                    name: 'parent',
                    titleAttribute: 'name',
                    modifyQueryUsing: fn (Builder $query, ?Category $record): Builder => $query
                        ->reorder()
                        ->when($record !== null, static fn (Builder $q): Builder => $q->whereKeyNot($record->getKey()))
                )
                ->getOptionLabelFromRecordUsing(static fn (Category $record): string => $record->getTranslation('name', app()->getLocale()))
                ->searchable()
                ->preload()
                ->nullable(),

            Forms\Components\TextInput::make('order')
                ->label(__('filament.order'))
                ->integer()
                ->minValue(0)
                ->maxValue(2147483647)
                ->required()
                ->default(0),

            Forms\Components\Toggle::make('is_active')
                ->label(__('filament.is_active'))
                ->default(true)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('slug')
                ->label(__('filament.slug'))
                ->searchable()
                ->sortable()
                ->limit(35)
                ->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\TextColumn::make('name')
                ->label(__('filament.name'))
                ->searchable()
                ->wrap()
                ->limit(45)
                ->tooltip(static fn (mixed $state): ?string => is_string($state) && mb_strlen($state) > 45 ? $state : null),
            Tables\Columns\TextColumn::make('parent.name')
                ->label(__('filament.parent_category'))
                ->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\TextColumn::make('posts_count')
                ->counts('posts')
                ->label(__('filament.posts'))
                ->sortable(),
            Tables\Columns\IconColumn::make('is_active')
                ->label(__('filament.is_active'))
                ->boolean(),
            Tables\Columns\TextColumn::make('order')
                ->label(__('filament.order'))
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label(__('filament.is_active')),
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
            ->defaultSort('order', 'asc');
    }

    /** @return array<string, PageRegistration> */
    public static function getPages(): array
    {
        return [
            'index' => CategoryResource\Pages\ListCategories::route('/'),
            'create' => CategoryResource\Pages\CreateCategory::route('/create'),
            'edit' => CategoryResource\Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
