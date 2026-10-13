<?php

namespace App\Filament\Resources\DietaryBadges\Pages;

use App\Filament\Resources\DietaryBadges\DietaryBadgeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDietaryBadge extends CreateRecord
{
    protected static string $resource = DietaryBadgeResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
