<?php

namespace App\Filament\Resources\MenuItems\Pages;

use App\Filament\Resources\MenuItems\MenuItemResource;
use App\Models\MenuItem;
use App\Support\MenuBookCache;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditMenuItem extends EditRecord
{
    protected static string $resource = MenuItemResource::class;

    /**
     * Unticked nutrients are hidden and therefore not dehydrated; make sure
     * unticking every nutrient still clears the stored values.
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['nutrition'] = MenuItem::normalizeNutrition($data['nutrition'] ?? null);
        unset($data['nutrition_enabled']); // UI-only checkbox state

        return $data;
    }

    /**
     * Diet labels are synced after the record is saved; flush again so the
     * cached menu book never keeps the old labels.
     */
    protected function afterSave(): void
    {
        MenuBookCache::flush();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Menu item updated')
            ->body('Perubahan berhasil disimpan.');
    }
}
