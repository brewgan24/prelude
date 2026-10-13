<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('translations')
                ->tabs([
                    Tab::make(__('admin.translations.tab_en'))
                        ->schema([
                            TextInput::make('name')
                                ->label(__('admin.common.name_en'))
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state))),

                            Textarea::make('description')
                                ->label(__('admin.common.description_en'))
                                ->rows(3),
                        ]),

                    Tab::make(__('admin.translations.tab_id'))
                        ->schema([
                            TextInput::make('name_id')
                                ->label(__('admin.common.name_id'))
                                ->maxLength(255)
                                ->helperText(__('admin.translations.id_helper')),

                            Textarea::make('description_id')
                                ->label(__('admin.common.description_id'))
                                ->rows(3),
                        ]),
                ])
                ->columnSpanFull(),

            TextInput::make('slug')
                ->label(__('admin.common.slug'))
                ->required()
                ->unique(ignoreRecord: true),

            Select::make('type')
                ->label(__('admin.common.type'))
                ->options([
                    'food' => __('admin.types.food'),
                    'drink' => __('admin.types.drink'),
                ])
                ->required(),

            FileUpload::make('icon')
                ->label(__('admin.category.icon'))
                ->image()
                ->disk('public')
                ->directory('categories/icons')
                ->visibility('public')
                ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'])
                ->maxSize(2048)
                ->helperText(__('admin.category.icon_helper')),

            TextInput::make('sort_order')
                ->label(__('admin.category.sort_order'))
                ->numeric()
                ->default(0)
                ->helperText(__('admin.category.sort_order_helper')),

            Toggle::make('is_active')
                ->label(__('admin.common.active'))
                ->default(true),

            Repeater::make('price_addons')
                ->label(__('admin.category.price_addons'))
                ->helperText(__('admin.category.price_addons_helper'))
                ->table([
                    TableColumn::make(__('admin.category.addon_label'))->markAsRequired(),
                    TableColumn::make(__('admin.category.addon_label_id')),
                    TableColumn::make(__('admin.category.addon_price'))->markAsRequired(),
                ])
                ->schema([
                    TextInput::make('label')
                        ->label(__('admin.category.addon_label'))
                        ->required()
                        ->maxLength(50)
                        ->placeholder(__('admin.category.addon_label_placeholder')),

                    TextInput::make('label_id')
                        ->label(__('admin.category.addon_label_id'))
                        ->maxLength(50)
                        ->placeholder(__('admin.category.addon_label_id_placeholder')),

                    TextInput::make('price')
                        ->label(__('admin.category.addon_price'))
                        ->required()
                        ->numeric()
                        ->integer()
                        ->minValue(0)
                        ->prefix('+Rp')
                        ->suffix('k')
                        ->placeholder('5'),
                ])
                ->defaultItems(0)
                ->reorderable()
                ->addActionLabel(__('admin.category.add_addon'))
                ->columnSpanFull(),
        ]);
    }
}
