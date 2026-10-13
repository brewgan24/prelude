<?php

namespace App\Filament\Resources\DietaryBadges;

use App\Filament\Resources\DietaryBadges\Pages\CreateDietaryBadge;
use App\Filament\Resources\DietaryBadges\Pages\EditDietaryBadge;
use App\Filament\Resources\DietaryBadges\Pages\ListDietaryBadges;
use App\Filament\Resources\DietaryBadges\Schemas\DietaryBadgeForm;
use App\Filament\Resources\DietaryBadges\Tables\DietaryBadgesTable;
use App\Models\DietaryBadge;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DietaryBadgeResource extends Resource
{
    protected static ?string $model = DietaryBadge::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.group_menu');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.nav.dietary_badges');
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.dietary_badge');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.dietary_badges');
    }

    public static function form(Schema $schema): Schema
    {
        return DietaryBadgeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DietaryBadgesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDietaryBadges::route('/'),
            'create' => CreateDietaryBadge::route('/create'),
            'edit' => EditDietaryBadge::route('/{record}/edit'),
        ];
    }
}
