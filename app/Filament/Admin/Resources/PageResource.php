<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources;

use App\Enums\ContentStatus;
use App\Filament\Components\ContentFormComponents;
use App\Filament\Components\ImageCropField;
use App\Models\Category;
use App\Models\Page;
use App\Support\YouTubeUrl;
use Filament\Actions\Action;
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
use Filament\Schemas\Components\Section;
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
 * Recurso Filament para gestionar las páginas de contenido en el panel admin.
 */
class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'slug';

    /**
     * Atributos para la búsqueda global de Filament.
     *
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['slug', 'title'];
    }

    /**
     * Devuelve el título traducido del resultado en la búsqueda global.
     */
    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        /** @var Page $record */
        return $record->getTranslation('title', app()->getLocale()) ?: $record->slug;
    }

    /**
     * Devuelve el label del modelo traducido.
     */
    public static function getModelLabel(): string
    {
        return __('filament.page');
    }

    /**
     * Devuelve el label plural del modelo traducido.
     */
    public static function getPluralModelLabel(): string
    {
        return __('filament.pages');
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
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    /**
     * Define el formulario del recurso Página agrupado por secciones.
     */
    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Section::make(__('filament.section_content'))
                ->schema([
                    ImageCropField::makeFileRecord16x9('cover_file_id', __('filament.image')),

                    Tabs::make(__('filament.translations'))->tabs([
                        Tab::make(__('filament.tab_spanish'))->schema([
                            ContentFormComponents::primaryTranslatableText('title.es', __('filament.title').' (ES)'),
                            ContentFormComponents::compactMarkdownEditor('content.es', __('filament.content').' (ES)'),
                            Forms\Components\Textarea::make('excerpt.es')->label(__('filament.excerpt').' (ES)')->maxLength(1000),
                        ]),
                        Tab::make(__('filament.tab_english'))->schema([
                            Forms\Components\TextInput::make('title.en')->label(__('filament.title').' (EN)')->maxLength(255),
                            ContentFormComponents::compactMarkdownEditor('content.en', __('filament.content').' (EN)'),
                            Forms\Components\Textarea::make('excerpt.en')->label(__('filament.excerpt').' (EN)')->maxLength(1000),
                        ]),
                    ])->columnSpanFull(),

                    ContentFormComponents::slugField(),

                    Forms\Components\TextInput::make('youtube_url')
                        ->label(__('filament.youtube_url'))
                        ->placeholder('https://www.youtube.com/watch?v=...')
                        ->url()
                        ->maxLength(255)
                        ->nullable()
                        ->regex(YouTubeUrl::VALIDATION_REGEX)
                        ->columnSpanFull(),
                ])
                ->columnSpanFull(),

            Section::make(__('filament.section_publishing'))
                ->columns(['default' => 1, 'lg' => 2])
                ->schema([
                    Forms\Components\Select::make('status')
                        ->label(__('filament.status'))
                        ->options(ContentStatus::class)
                        ->required()
                        ->default(ContentStatus::Draft->value),
                    Forms\Components\TextInput::make('type')
                        ->label(__('filament.content_type'))
                        ->placeholder(__('filament.content_type_placeholder'))
                        ->maxLength(64)
                        ->nullable(),
                    ContentFormComponents::categoriesSelect(),
                    ContentFormComponents::tagsSelect(),
                    Forms\Components\Toggle::make('is_active')
                        ->label(__('filament.is_active'))
                        ->default(true),
                    Forms\Components\Toggle::make('featured')
                        ->label(__('filament.featured')),
                    Forms\Components\DateTimePicker::make('published_at')
                        ->label(__('filament.published_at'))
                        ->columnSpanFull(),
                ])
                ->columnSpanFull(),

            ContentFormComponents::seoSection(),
        ]);
    }

    /**
     * Define la tabla del recurso Página.
     */
    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('slug')
                ->label(__('filament.slug'))
                ->searchable()
                ->sortable()
                ->limit(35)
                ->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\TextColumn::make('title')
                ->label(__('filament.title'))
                ->searchable()
                ->wrap()
                ->limit(45)
                ->tooltip(static fn (mixed $state): ?string => is_string($state) && mb_strlen($state) > 45 ? $state : null),
            Tables\Columns\TextColumn::make('user.name')
                ->label(__('filament.author'))
                ->sortable()
                ->toggleable(),
            Tables\Columns\TextColumn::make('categories.name')
                ->label(__('filament.categories'))
                ->badge()
                ->toggleable(),
            Tables\Columns\TextColumn::make('status')
                ->label(__('filament.status'))
                ->badge(),
            Tables\Columns\TextColumn::make('type')
                ->label(__('filament.content_type'))
                ->badge()
                ->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\IconColumn::make('featured')
                ->label(__('filament.featured'))
                ->boolean()
                ->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\TextColumn::make('published_at')
                ->label(__('filament.published_at'))
                ->dateTime('d/m/Y')
                ->sortable()
                ->toggleable(),
        ])->filters([
            Tables\Filters\SelectFilter::make('status')
                ->label(__('filament.status'))
                ->options(ContentStatus::class),
            Tables\Filters\TernaryFilter::make('is_active')
                ->label(__('filament.is_active')),
            Tables\Filters\SelectFilter::make('user_id')
                ->label(__('filament.author'))
                ->relationship('user', 'name')
                ->searchable()
                ->preload(),
            Tables\Filters\SelectFilter::make('categories')
                ->label(__('filament.categories'))
                ->relationship('categories', 'name')
                ->getOptionLabelFromRecordUsing(static fn (Category $record): string => $record->getTranslation('name', app()->getLocale()))
                ->multiple()
                ->preload(),
            Tables\Filters\TrashedFilter::make(),
        ])->actions([
            ActionGroup::make([
                Action::make('view_web')
                    ->label(__('filament.view_on_web'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(static fn (Page $record): string => route('pages.show', $record->slug), shouldOpenInNewTab: true)
                    ->visible(static fn (Page $record): bool => $record->isPublished() && $record->is_active && ! $record->trashed()),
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
     * Define las páginas del recurso Página.
     *
     * @return array<string, PageRegistration>
     */
    public static function getPages(): array
    {
        return [
            'index' => PageResource\Pages\ListPages::route('/'),
            'create' => PageResource\Pages\CreatePage::route('/create'),
            'edit' => PageResource\Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
