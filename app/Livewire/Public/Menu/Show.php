<?php

namespace App\Livewire\Public\Menu;

use App\Models\MenuItem;
use App\Support\MenuBookCache;
use Livewire\Component;

class Show extends Component
{
    public MenuItem $menuItem;

    public function mount(MenuItem $menuItem): void
    {
        // Pastikan menu aktif
        if (! $menuItem->is_active) {
            abort(404);
        }

        $this->menuItem = $menuItem->load(['category', 'dietaryBadges']);

        $this->trackView();
    }

    /**
     * Increment views counter with anti-spam (30min session).
     */
    protected function trackView(): void
    {
        $sessionKey = 'menu_item_viewed_'.$this->menuItem->id;
        $lastViewed = session($sessionKey);

        if (! $lastViewed || now()->diffInMinutes($lastViewed) >= 30) {
            // Quiet: a customer view is not an admin "update" (no activity log, no cache flush).
            $this->menuItem->incrementQuietly('views');
            session()->put($sessionKey, now()->toIso8601String());
        }
    }

    /**
     * Same alternating colour as the item's category page in the menu book.
     */
    public function surface(): string
    {
        $category = $this->menuItem->category;

        if (! $category) {
            return 'dark';
        }

        $position = MenuBookCache::categories($category->type)
            ->search(fn ($c) => $c->id === $category->id);

        return Index::surfaceForPage($position === false ? 1 : $position + 1);
    }

    public function render()
    {
        return view('livewire.public.menu.show', [
            'menuItem' => $this->menuItem,
            'surface' => $this->surface(),
        ])->layout('layouts.public');
    }
}
