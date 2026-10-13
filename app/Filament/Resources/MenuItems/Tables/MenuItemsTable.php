<?php

namespace App\Filament\Resources\MenuItems\Tables;

use App\Enums\MyobSubCategory;
use App\Models\MenuItem;
use App\Support\MenuBookCache;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class MenuItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->formatStateUsing(fn (MenuItem $record): ?string => $record->localized_name)
                    ->label(__('admin.models.menu_item'))
                    ->searchable(['name', 'name_id'])
                    ->sortable()
                    ->description(fn (MenuItem $record): ?string => $record->localized_description ? \Str::limit(strip_tags($record->localized_description), 50) : null
                    )
                    ->icon(fn (MenuItem $record) => match ($record->is_recommended) {
                        'member_choice' => 'heroicon-s-star',
                        'chef_recommendation' => 'heroicon-s-sparkles',
                        default => null,
                    })
                    ->iconColor(fn (MenuItem $record) => match ($record->is_recommended) {
                        'member_choice' => 'warning',
                        'chef_recommendation' => 'info',
                        default => null,
                    }),

                TextColumn::make('category.name')
                    ->label(__('admin.menu_item.type_category'))
                    ->badge()
                    ->color(fn ($record) => $record->category?->type === 'food' ? 'danger' : 'info')
                    ->formatStateUsing(fn ($state, $record) => mb_strtoupper($record->category ? __("admin.types.{$record->category->type}") : '')
                    )
                    ->description(fn ($record) => $record->category?->localized_name),

                TextColumn::make('sub_category')
                    ->label(__('admin.menu_item.sub_category'))
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (?MyobSubCategory $state) => $state?->label())
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('price')
                    ->label(__('admin.menu_item.price_column'))
                    ->formatStateUsing(fn ($state, MenuItem $record) => collect($record->displayPrices())
                        ->map(fn (array $row) => self::formatPrice($row['price']).($row['label'] ? " ({$row['label']})" : ''))
                        ->implode(' / '))
                    ->sortable()
                    ->color('warning')
                    ->weight('bold'),

                TextColumn::make('dietaryBadges.code')
                    ->label(__('admin.menu_item.diet_labels'))
                    ->badge()
                    ->color('success')
                    ->placeholder('—')
                    ->separator(','),

                ToggleColumn::make('is_available')
                    ->label(__('admin.menu_item.available'))
                    ->onColor('success')
                    ->offColor('danger'),

                TextColumn::make('asset_status')
                    ->label(__('admin.menu_item.asset_3d'))
                    ->badge()
                    ->state(function (MenuItem $record): string {
                        $hasGlb = ! empty($record->model_glb);
                        $hasUsdz = ! empty($record->model_usdz);

                        if ($hasGlb && $hasUsdz) {
                            return __('admin.menu_item.asset_complete');
                        }
                        if ($hasGlb) {
                            return '.glb';
                        }
                        if ($hasUsdz) {
                            return '.usdz';
                        }

                        return __('admin.menu_item.asset_none');
                    })
                    ->color(function (MenuItem $record): string {
                        $hasGlb = ! empty($record->model_glb);
                        $hasUsdz = ! empty($record->model_usdz);

                        if ($hasGlb && $hasUsdz) {
                            return 'success';
                        }
                        if ($hasGlb || $hasUsdz) {
                            return 'info';
                        }

                        return 'secondary';
                    }),

                IconColumn::make('is_active')
                    ->label(__('admin.common.active'))
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label(__('admin.menu_item.category'))
                    ->relationship('category', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->localized_name)
                    ->searchable()
                    ->preload(),

                SelectFilter::make('sub_category')
                    ->label(__('admin.menu_item.sub_category'))
                    ->options(fn () => MyobSubCategory::options()),

                TernaryFilter::make('is_available')
                    ->label(__('admin.menu_item.availability'))
                    ->placeholder(__('admin.common.all'))
                    ->trueLabel(__('admin.menu_item.available_only'))
                    ->falseLabel(__('admin.menu_item.sold_out_only')),

                SelectFilter::make('is_recommended')
                    ->label(__('admin.menu_item.recommended'))
                    ->options([
                        'member_choice' => __('admin.menu_item.member_choice'),
                        'chef_recommendation' => __('admin.menu_item.chef_recommendation'),
                    ]),

                TernaryFilter::make('is_active')
                    ->label(__('admin.common.active_status')),
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('duplicate')
                    ->label(__('admin.menu_item.duplicate'))
                    ->icon('heroicon-o-document-duplicate')
                    ->color('info')
                    ->requiresConfirmation()
                    ->action(function (MenuItem $record) {
                        $new = $record->replicate();
                        $new->slug = $record->slug.'-copy-'.now()->timestamp;
                        $new->name = $record->name.' '.__('admin.menu_item.copy_suffix', [], 'en');
                        $new->name_id = $record->name_id ? $record->name_id.' '.__('admin.menu_item.copy_suffix', [], 'id') : null;
                        $new->save();

                        $new->dietaryBadges()->sync($record->dietaryBadges->pluck('id'));
                        MenuBookCache::flush();
                    }),

                DeleteBulkAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('setAvailable')
                        ->label(__('admin.menu_item.set_available'))
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['is_available' => true])),

                    BulkAction::make('setUnavailable')
                        ->label(__('admin.menu_item.set_sold_out'))
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['is_available' => false])),

                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function formatPrice(int $price): string
    {
        if ($price >= 1000) {
            return number_format($price / 1000, ($price % 1000 === 0) ? 0 : 1).'k';
        }

        return (string) $price;
    }
}
