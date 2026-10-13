<?php

namespace App\Filament\Resources\DietaryBadges\Schemas;

use Filament\Forms;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class DietaryBadgeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                Forms\Components\TextInput::make('name')
                    ->label(__('admin.badge.name'))
                    ->placeholder(__('admin.badge.name_placeholder'))
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('code')
                    ->label(__('admin.badge.code'))
                    ->placeholder(__('admin.badge.code_placeholder'))
                    ->required()
                    ->maxLength(10),
            ]),

            Forms\Components\ColorPicker::make('color')
                ->label(__('admin.badge.color'))
                ->required()
                ->default('#10b981'),
        ]);
    }
}
