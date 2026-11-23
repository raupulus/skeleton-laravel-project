<?php

declare(strict_types=1);

namespace App\Filament\Components;

use App\Models\Category;
use App\Models\Tag;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

/**
 * Componentes de formulario Filament reutilizables para recursos de contenido y taxonomía.
 */
class ContentFormComponents
{
    /**
     * Crea un editor enriquecido con barra compacta adaptable a pantallas estrechas.
     */
    public static function compactRichEditor(string $name, string $label): Forms\Components\RichEditor
    {
        return Forms\Components\RichEditor::make($name)
            ->label($label)
            ->toolbarButtons([
                ['bold', 'italic', 'underline', 'strike', 'link'],
                ['h2', 'h3', 'blockquote', 'codeBlock'],
                ['bulletList', 'orderedList'],
                ['undo', 'redo'],
            ]);
    }

    /**
     * Crea un editor Markdown nativo con barra compacta adaptable a pantallas estrechas.
     */
    public static function compactMarkdownEditor(string $name, string $label): Forms\Components\MarkdownEditor
    {
        return Forms\Components\MarkdownEditor::make($name)
            ->label($label)
            ->toolbarButtons([
                ['bold', 'italic', 'strike', 'link'],
                ['heading'],
                ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                ['table'],
                ['undo', 'redo'],
            ]);
    }

    /**
     * Crea el campo de texto principal en español que autogenera slug en creación si está vacío.
     */
    public static function primaryTranslatableText(
        string $name,
        string $label,
        bool $required = true,
    ): Forms\Components\TextInput {
        return Forms\Components\TextInput::make($name)
            ->label($label)
            ->required($required)
            ->maxLength(255)
            ->live(onBlur: true)
            ->afterStateUpdated(static function (Set $set, Get $get, ?string $state, ?Model $record): void {
                if ($record === null && blank($get('slug')) && filled($state)) {
                    $set('slug', Str::slug($state));
                }
            });
    }

    /**
     * Campo slug normalizado, validado con regex estricta y texto de ayuda.
     */
    public static function slugField(bool $columnSpanFull = true): Forms\Components\TextInput
    {
        $field = Forms\Components\TextInput::make('slug')
            ->label(__('filament.slug'))
            ->helperText(__('filament.slug_helper'))
            ->maxLength(255)
            ->nullable()
            ->mutateStateForValidationUsing(static fn (?string $state): ?string => filled($state) ? Str::slug($state) : null)
            ->dehydrateStateUsing(static fn (?string $state): ?string => filled($state) ? Str::slug($state) : null)
            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
            ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule) => $rule->whereNull('deleted_at'));

        if ($columnSpanFull) {
            $field->columnSpanFull();
        }

        return $field;
    }

    /**
     * Selector múltiple de categorías con búsqueda y creación rápida protegida frente a duplicados.
     */
    public static function categoriesSelect(): Forms\Components\Select
    {
        return Forms\Components\Select::make('categories')
            ->label(__('filament.categories'))
            ->relationship(
                name: 'categories',
                titleAttribute: 'name',
                modifyQueryUsing: fn ($query) => $query->reorder()
            )
            ->getOptionLabelFromRecordUsing(fn (Category $record): string => $record->getTranslation('name', app()->getLocale()))
            ->multiple()
            ->searchable()
            ->preload()
            ->createOptionForm([
                Tabs::make(__('filament.translations'))->tabs([
                    Tab::make(__('filament.tab_spanish'))->schema([
                        Forms\Components\TextInput::make('name.es')
                            ->label(__('filament.name').' (ES)')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description.es')
                            ->label(__('filament.description').' (ES)')
                            ->maxLength(1000),
                    ]),
                    Tab::make(__('filament.tab_english'))->schema([
                        Forms\Components\TextInput::make('name.en')
                            ->label(__('filament.name').' (EN)')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description.en')
                            ->label(__('filament.description').' (EN)')
                            ->maxLength(1000),
                    ]),
                ])->columnSpanFull(),
                Forms\Components\TextInput::make('slug')
                    ->label(__('filament.slug'))
                    ->helperText(__('filament.slug_helper'))
                    ->maxLength(255)
                    ->nullable()
                    ->mutateStateForValidationUsing(static fn (?string $state): ?string => filled($state) ? Str::slug($state) : null)
                    ->dehydrateStateUsing(static fn (?string $state): ?string => filled($state) ? Str::slug($state) : null)
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                    ->unique('categories', 'slug', modifyRuleUsing: fn (Unique $rule) => $rule->whereNull('deleted_at')),
                Forms\Components\Toggle::make('is_active')
                    ->label(__('filament.is_active'))
                    ->default(true),
            ])
            ->createOptionUsing(static function (array $data): int {
                $category = Category::create([
                    'name' => array_filter([
                        'es' => $data['name']['es'] ?? null,
                        'en' => $data['name']['en'] ?? null,
                    ]),
                    'description' => array_filter([
                        'es' => $data['description']['es'] ?? null,
                        'en' => $data['description']['en'] ?? null,
                    ]),
                    'slug' => filled($data['slug'] ?? null) ? Str::slug((string) $data['slug']) : null,
                    'is_active' => $data['is_active'] ?? true,
                ]);

                return $category->id;
            });
    }

    /**
     * Selector múltiple de etiquetas con búsqueda y creación rápida protegida frente a duplicados.
     */
    public static function tagsSelect(): Forms\Components\Select
    {
        return Forms\Components\Select::make('tags')
            ->label(__('filament.tags'))
            ->relationship(
                name: 'tags',
                titleAttribute: 'name',
                modifyQueryUsing: fn ($query) => $query->reorder()
            )
            ->getOptionLabelFromRecordUsing(fn (Tag $record): string => $record->getTranslation('name', app()->getLocale()))
            ->multiple()
            ->searchable()
            ->preload()
            ->createOptionForm([
                Tabs::make(__('filament.translations'))->tabs([
                    Tab::make(__('filament.tab_spanish'))->schema([
                        Forms\Components\TextInput::make('name.es')
                            ->label(__('filament.name').' (ES)')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description.es')
                            ->label(__('filament.description').' (ES)')
                            ->maxLength(1000),
                    ]),
                    Tab::make(__('filament.tab_english'))->schema([
                        Forms\Components\TextInput::make('name.en')
                            ->label(__('filament.name').' (EN)')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description.en')
                            ->label(__('filament.description').' (EN)')
                            ->maxLength(1000),
                    ]),
                ])->columnSpanFull(),
                Forms\Components\TextInput::make('slug')
                    ->label(__('filament.slug'))
                    ->helperText(__('filament.slug_helper'))
                    ->maxLength(255)
                    ->nullable()
                    ->mutateStateForValidationUsing(static fn (?string $state): ?string => filled($state) ? Str::slug($state) : null)
                    ->dehydrateStateUsing(static fn (?string $state): ?string => filled($state) ? Str::slug($state) : null)
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                    ->unique('tags', 'slug', modifyRuleUsing: fn (Unique $rule) => $rule->whereNull('deleted_at')),
                Forms\Components\Toggle::make('is_active')
                    ->label(__('filament.is_active'))
                    ->default(true),
            ])
            ->createOptionUsing(static function (array $data): int {
                $tag = Tag::create([
                    'name' => array_filter([
                        'es' => $data['name']['es'] ?? null,
                        'en' => $data['name']['en'] ?? null,
                    ]),
                    'description' => array_filter([
                        'es' => $data['description']['es'] ?? null,
                        'en' => $data['description']['en'] ?? null,
                    ]),
                    'slug' => filled($data['slug'] ?? null) ? Str::slug((string) $data['slug']) : null,
                    'is_active' => $data['is_active'] ?? true,
                ]);

                return $tag->id;
            });
    }

    /**
     * Sección colapsable compartida con los campos SEO bilingües.
     */
    public static function seoSection(): Section
    {
        return Section::make(__('filament.section_seo'))
            ->collapsible()
            ->collapsed()
            ->schema([
                Tabs::make(__('filament.section_seo'))->tabs([
                    Tab::make(__('filament.tab_spanish'))->schema([
                        Forms\Components\TextInput::make('seo_title.es')->label(__('filament.seo_title').' (ES)')->maxLength(160),
                        Forms\Components\Textarea::make('seo_description.es')->label(__('filament.seo_description').' (ES)')->maxLength(320),
                        Forms\Components\TextInput::make('seo_keywords.es')->label(__('filament.seo_keywords').' (ES)')->maxLength(255),
                    ]),
                    Tab::make(__('filament.tab_english'))->schema([
                        Forms\Components\TextInput::make('seo_title.en')->label(__('filament.seo_title').' (EN)')->maxLength(160),
                        Forms\Components\Textarea::make('seo_description.en')->label(__('filament.seo_description').' (EN)')->maxLength(320),
                        Forms\Components\TextInput::make('seo_keywords.en')->label(__('filament.seo_keywords').' (EN)')->maxLength(255),
                    ]),
                ]),
            ])
            ->columnSpanFull();
    }
}
