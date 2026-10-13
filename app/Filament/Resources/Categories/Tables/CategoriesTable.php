<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('admin.common.name'))
                    ->formatStateUsing(fn (Category $record): ?string => $record->localized_name)
                    ->description(fn (Category $record): ?string => app()->getLocale() === 'en' ? $record->name_id : $record->name)
                    ->sortable()
                    ->searchable(['name', 'name_id']),

                ImageColumn::make('icon')
                    ->label(__('admin.category.icon'))
                    ->disk('public')
                    ->circular()
                    ->size(28),

                TextColumn::make('type')
                    ->label(__('admin.common.type'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => __("admin.types.{$state}"))
                    ->colors([
                        'primary' => 'food',
                        'success' => 'drink',
                    ]),

                IconColumn::make('is_active')
                    ->label(__('admin.common.active'))
                    ->boolean(),

                TextColumn::make('menu_items_count')
                    ->label(__('admin.category.menu_count'))
                    ->counts('menuItems')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('admin.common.created_at'))
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label(__('admin.common.type'))
                    ->options([
                        'food' => __('admin.types.food'),
                        'drink' => __('admin.types.drink'),
                    ]),

                TernaryFilter::make('is_active')
                    ->label(__('admin.common.active_status')),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
