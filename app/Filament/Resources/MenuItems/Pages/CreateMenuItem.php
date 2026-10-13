<?php

namespace App\Filament\Resources\MenuItems\Pages;

use App\Filament\Resources\MenuItems\MenuItemResource;
use App\Models\MenuItem;
use App\Support\MenuBookCache;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateMenuItem extends CreateRecord
{
    protected static string $resource = MenuItemResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['nutrition'] = MenuItem::normalizeNutrition($data['nutrition'] ?? null);
        unset($data['nutrition_enabled']); // UI-only checkbox state

        return $data;
    }

    protected function afterCreate(): void
    {
        MenuBookCache::flush();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Menu item created')
            ->body('Menu item berhasil dibuat dan tersimpan.');
    }
}
