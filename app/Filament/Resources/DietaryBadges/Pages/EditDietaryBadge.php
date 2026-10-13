<?php

namespace App\Filament\Resources\DietaryBadges\Pages;

use App\Filament\Resources\DietaryBadges\DietaryBadgeResource;
use Filament\Resources\Pages\EditRecord;

class EditDietaryBadge extends EditRecord
{
    protected static string $resource = DietaryBadgeResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
