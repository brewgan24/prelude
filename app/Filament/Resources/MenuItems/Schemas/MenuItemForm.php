<?php

namespace App\Filament\Resources\MenuItems\Schemas;

use App\Enums\MyobSubCategory;
use App\Enums\Nutrient;
use App\Models\Category;
use App\Models\MenuItem;
use Filament\Forms;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class MenuItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(['default' => 1, 'lg' => 3])
                ->columnSpanFull()
                ->schema([
                    // Main column
                    Group::make([
                        self::basicInfoSection(),
                        self::categorySection(),
                        self::nutritionSection(),
                        self::modelsSection(),
                    ])->columnSpan(['lg' => 2]),

                    // Sidebar column
                    Group::make([
                        self::statusSection(),
                        self::labelsSection(),
                    ])->columnSpan(['lg' => 1]),
                ]),
        ]);
    }

    // ═══════════════════════════════════════════
    // BASIC INFO: name, description, slug, prices
    // ═══════════════════════════════════════════
    protected static function basicInfoSection(): Section
    {
        return Section::make(__('admin.menu_item.section_basic'))
            ->icon('heroicon-o-document-text')
            ->schema([
                Tabs::make('translations')
                    ->tabs([
                        Tab::make(__('admin.translations.tab_en'))
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label(__('admin.common.name_en'))
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder(__('admin.menu_item.name_placeholder'))
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $set, string $operation) {
                                        if ($operation === 'create') {
                                            $set('slug', Str::slug($state));
                                        }
                                    }),

                                Forms\Components\Textarea::make('description')
                                    ->label(__('admin.common.description_en'))
                                    ->rows(3)
                                    ->autosize()
                                    ->placeholder(__('admin.menu_item.description_placeholder')),
                            ]),

                        Tab::make(__('admin.translations.tab_id'))
                            ->schema([
                                Forms\Components\TextInput::make('name_id')
                                    ->label(__('admin.common.name_id'))
                                    ->maxLength(255)
                                    ->helperText(__('admin.translations.id_helper')),

                                Forms\Components\Textarea::make('description_id')
                                    ->label(__('admin.common.description_id'))
                                    ->rows(3)
                                    ->autosize(),
                            ]),
                    ])
                    ->contained(false),

                Forms\Components\TextInput::make('slug')
                    ->label(__('admin.common.slug'))
                    ->required()
                    ->unique('menu_items', 'slug', ignoreRecord: true)
                    ->maxLength(255)
                    ->helperText(__('admin.menu_item.slug_helper')),

                self::pricesRepeater(),
            ]);
    }

    // ═══════════════════════════════════════════
    // PRICES: one row by default, add more for sizes/portions
    // (e.g. Regular / Large, Single / Triple)
    // ═══════════════════════════════════════════
    protected static function pricesRepeater(): Forms\Components\Repeater
    {
        $hasVariants = fn (callable $get): bool => count($get('../../prices') ?? []) > 1;

        return Forms\Components\Repeater::make('prices')
            ->label(__('admin.menu_item.prices'))
            ->helperText(__('admin.menu_item.prices_helper'))
            ->table([
                Forms\Components\Repeater\TableColumn::make(__('admin.menu_item.price_label')),
                Forms\Components\Repeater\TableColumn::make(__('admin.menu_item.price_label_id')),
                Forms\Components\Repeater\TableColumn::make(__('admin.menu_item.price'))
                    ->markAsRequired(),
            ])
            ->schema([
                Forms\Components\TextInput::make('label')
                    ->label(__('admin.menu_item.price_label'))
                    ->maxLength(50)
                    ->placeholder(__('admin.menu_item.price_label_placeholder'))
                    ->required($hasVariants),

                Forms\Components\TextInput::make('label_id')
                    ->label(__('admin.menu_item.price_label_id'))
                    ->maxLength(50)
                    ->placeholder(__('admin.menu_item.price_label_id_placeholder')),

                Forms\Components\TextInput::make('price')
                    ->label(__('admin.menu_item.price'))
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->prefix('Rp')
                    ->suffix('k')
                    ->placeholder('75'),
            ])
            ->defaultItems(1)
            ->minItems(1)
            ->required()
            ->live()
            ->reorderable()
            ->addActionLabel(__('admin.menu_item.add_price'))
            ->columnSpanFull();
    }

    // ═══════════════════════════════════════════
    // CATEGORY: type, category, MYOB sub category
    // ═══════════════════════════════════════════
    protected static function categorySection(): Section
    {
        return Section::make(__('admin.menu_item.section_category'))
            ->icon('heroicon-o-tag')
            ->columns(['default' => 1, 'sm' => 2])
            ->schema([
                Forms\Components\Select::make('category_type')
                    ->label(__('admin.common.type'))
                    ->options([
                        'food' => __('admin.types.food'),
                        'drink' => __('admin.types.drink'),
                    ])
                    ->required()
                    ->live()
                    ->dehydrated(false)
                    ->afterStateHydrated(function ($component, $state, $record) {
                        if ($record && $record->category) {
                            $component->state($record->category->type);
                        }
                    })
                    ->placeholder(__('admin.menu_item.select_type')),

                Forms\Components\Select::make('category_id')
                    ->label(__('admin.menu_item.category'))
                    ->options(function (callable $get) {
                        return Category::query()
                            ->where('is_active', true)
                            ->when($get('category_type'), fn ($query, $type) => $query->where('type', $type))
                            ->orderBy('sort_order')
                            ->orderBy('name')
                            ->get()
                            ->mapWithKeys(fn (Category $category) => [$category->id => $category->localized_name]);
                    })
                    ->required()
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if (! self::isMyobCategory($state)) {
                            $set('sub_category', null);
                        }
                    })
                    ->placeholder(__('admin.menu_item.select_category')),

                Forms\Components\Select::make('sub_category')
                    ->label(__('admin.menu_item.sub_category'))
                    ->options(fn () => MyobSubCategory::options())
                    ->visible(fn (callable $get) => self::isMyobCategory($get('category_id')))
                    ->required(fn (callable $get) => self::isMyobCategory($get('category_id')))
                    ->placeholder(__('admin.menu_item.select_sub_category'))
                    ->helperText(__('admin.menu_item.sub_category_helper'))
                    ->columnSpanFull(),
            ]);
    }

    // ═══════════════════════════════════════════
    // NUTRITION: tick a nutrient, then fill its value
    // ═══════════════════════════════════════════
    protected static function nutritionSection(): Section
    {
        $rows = collect(Nutrient::cases())->map(fn (Nutrient $nutrient) => self::nutrientRow($nutrient))->all();

        return Section::make(__('admin.menu_item.nutrition'))
            ->description(__('admin.menu_item.nutrition_desc'))
            ->icon('heroicon-o-heart')
            ->columns(['default' => 1, 'md' => 2])
            ->schema($rows)
            ->collapsible()
            ->collapsed(fn (?MenuItem $record) => empty(MenuItem::normalizeNutrition($record?->nutrition)));
    }

    protected static function nutrientRow(Nutrient $nutrient): Flex
    {
        $key = $nutrient->value;

        return Flex::make([
            Forms\Components\Checkbox::make("nutrition_enabled.{$key}")
                ->label($nutrient->label())
                ->live()
                ->dehydrated(false)
                ->grow(false)
                ->extraFieldWrapperAttributes(['style' => 'min-width: 9rem'])
                ->afterStateHydrated(function ($component, ?MenuItem $record) use ($key) {
                    $values = MenuItem::normalizeNutrition($record?->nutrition) ?? [];
                    $component->state(array_key_exists($key, $values));
                })
                ->afterStateUpdated(function ($state, callable $set) use ($key) {
                    if (! $state) {
                        $set("nutrition.{$key}", null);
                    }
                }),

            Forms\Components\TextInput::make("nutrition.{$key}")
                ->hiddenLabel()
                ->validationAttribute($nutrient->label())
                ->visible(fn (callable $get) => (bool) $get("nutrition_enabled.{$key}"))
                ->required(fn (callable $get) => (bool) $get("nutrition_enabled.{$key}"))
                ->numeric()
                ->minValue(0)
                ->suffix($nutrient->unit())
                ->placeholder('0'),
        ])->verticallyAlignCenter();
    }

    // ═══════════════════════════════════════════
    // 3D / AR MODEL FILES
    // ═══════════════════════════════════════════
    protected static function modelsSection(): Section
    {
        return Section::make(__('admin.menu_item.models'))
            ->description(__('admin.menu_item.models_desc'))
            ->icon('heroicon-o-cube')
            ->columns(['default' => 1, 'md' => 2])
            ->schema([
                Forms\Components\FileUpload::make('model_glb')
                    ->label(__('admin.menu_item.glb'))
                    ->helperText(__('admin.menu_item.glb_helper'))
                    ->disk('public')
                    ->directory('menu-models/glb')
                    ->visibility('public')
                    ->maxSize(51200) // 50MB
                    ->downloadable()
                    ->openable()
                    ->placeholder(__('admin.menu_item.file_placeholder')),

                Forms\Components\FileUpload::make('model_usdz')
                    ->label(__('admin.menu_item.usdz'))
                    ->helperText(__('admin.menu_item.usdz_helper'))
                    ->disk('public')
                    ->directory('menu-models/usdz')
                    ->visibility('public')
                    ->acceptedFileTypes([
                        'model/vnd.usdz+zip',
                        'application/octet-stream',
                        'application/zip',
                    ])
                    ->maxSize(51200) // 50MB
                    ->downloadable()
                    ->openable()
                    ->placeholder(__('admin.menu_item.file_placeholder')),
            ])
            ->collapsible()
            ->collapsed(fn ($record) => empty($record?->model_glb) && empty($record?->model_usdz));
    }

    // ═══════════════════════════════════════════
    // SIDEBAR: availability + active status
    // ═══════════════════════════════════════════
    protected static function statusSection(): Section
    {
        return Section::make(__('admin.menu_item.section_status'))
            ->icon('heroicon-o-eye')
            ->schema([
                Forms\Components\Select::make('is_available')
                    ->label(__('admin.menu_item.availability'))
                    ->options([
                        1 => __('admin.menu_item.available_option'),
                        0 => __('admin.menu_item.sold_out_option'),
                    ])
                    ->required()
                    ->default(1),

                Forms\Components\Select::make('is_active')
                    ->label(__('admin.common.active_status'))
                    ->options([
                        1 => __('admin.menu_item.active_option'),
                        0 => __('admin.menu_item.hidden_option'),
                    ])
                    ->required()
                    ->default(1),
            ]);
    }

    // ═══════════════════════════════════════════
    // SIDEBAR: recommendation + diet labels
    // ═══════════════════════════════════════════
    protected static function labelsSection(): Section
    {
        return Section::make(__('admin.menu_item.section_labels'))
            ->icon('heroicon-o-sparkles')
            ->schema([
                Forms\Components\Select::make('is_recommended')
                    ->label(__('admin.menu_item.recommended'))
                    ->options([
                        'member_choice' => __('admin.menu_item.member_choice'),
                        'chef_recommendation' => __('admin.menu_item.chef_recommendation'),
                    ])
                    ->placeholder(__('admin.menu_item.not_recommended'))
                    ->helperText(__('admin.menu_item.recommended_helper')),

                Forms\Components\Select::make('dietaryBadges')
                    ->label(__('admin.menu_item.diet_labels'))
                    ->relationship('dietaryBadges', 'name')
                    ->multiple()
                    ->preload()
                    ->native(false)
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->code} – {$record->name}")
                    ->placeholder(__('admin.menu_item.select_diet_labels'))
                    ->helperText(__('admin.menu_item.diet_labels_helper')),
            ]);
    }

    /**
     * Whether the given category id belongs to the MYOB category.
     */
    public static function isMyobCategory(mixed $categoryId): bool
    {
        if (blank($categoryId)) {
            return false;
        }

        return once(fn () => Category::query()->where('slug', MyobSubCategory::CATEGORY_SLUG)->value('id')) == $categoryId;
    }
}
