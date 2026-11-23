<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\FileResource\Pages;
use App\Models\File;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Pages\PageRegistration;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Biblioteca administrativa de archivos gestionados (`files`) en Filament `/admin`.
 * Permite auditar, editar `alt`/`title` y eliminar archivos respetando `FilePolicy`.
 */
class FileResource extends Resource
{
    protected static ?string $model = File::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-folder-open';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'original_name';

    /**
     * Atributos para la búsqueda global de Filament.
     *
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['original_name', 'name', 'alt', 'title'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        /** @var File $record */
        return $record->original_name ?: $record->name;
    }

    public static function getModelLabel(): string
    {
        return __('filament.file');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament.files');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('filament.nav_media');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['user:id,name,role', 'thumbnails']);
    }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Forms\Components\TextInput::make('original_name')
                ->label(__('filament.original_name'))
                ->disabled()
                ->dehydrated(false),
            Forms\Components\TextInput::make('module')
                ->label(__('filament.module'))
                ->disabled()
                ->dehydrated(false),
            Forms\Components\TextInput::make('mime_type')
                ->label(__('filament.mime_type'))
                ->disabled()
                ->dehydrated(false),
            Forms\Components\Toggle::make('is_private')
                ->label(__('filament.is_private'))
                ->disabled()
                ->dehydrated(false),
            Forms\Components\TextInput::make('alt')
                ->label(__('filament.alt'))
                ->maxLength(255)
                ->nullable(),
            Forms\Components\TextInput::make('title')
                ->label(__('filament.title'))
                ->maxLength(255)
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('preview')
                ->label(__('filament.file_preview'))
                ->state(static fn (File $record): ?string => $record->isImage() ? $record->thumbnailUrl('micro') : null)
                ->square(),
            Tables\Columns\TextColumn::make('original_name')
                ->label(__('filament.original_name'))
                ->state(static fn (File $record): string => $record->original_name ?: $record->name)
                ->searchable(['original_name', 'name'])
                ->limit(35)
                ->sortable(),
            Tables\Columns\TextColumn::make('module')
                ->label(__('filament.module'))
                ->badge()
                ->sortable(),
            Tables\Columns\TextColumn::make('mime_type')
                ->label(__('filament.mime_type'))
                ->sortable()
                ->toggleable(),
            Tables\Columns\TextColumn::make('size')
                ->label(__('filament.file_size'))
                ->state(static fn (File $record): string => number_format(max(1, (int) round($record->size / 1024))).' KB')
                ->sortable(),
            Tables\Columns\IconColumn::make('is_private')
                ->label(__('filament.is_private'))
                ->boolean(),
            Tables\Columns\TextColumn::make('user.name')
                ->label(__('filament.author'))
                ->placeholder('—')
                ->toggleable(),
            Tables\Columns\TextColumn::make('created_at')
                ->label(__('filament.created_at'))
                ->dateTime('d/m/Y H:i')
                ->sortable(),
        ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_private')
                    ->label(__('filament.is_private')),
                Tables\Filters\SelectFilter::make('module')
                    ->label(__('filament.module'))
                    ->options(static fn (): array => File::query()
                        ->select('module')
                        ->distinct()
                        ->pluck('module', 'module')
                        ->all()),
            ])
            ->actions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                DeleteBulkAction::make()->authorizeIndividualRecords('delete'),
            ])
            ->defaultSort('id', 'desc');
    }

    /** @return array<string, PageRegistration> */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFiles::route('/'),
            'edit' => Pages\EditFile::route('/{record}/edit'),
        ];
    }
}
