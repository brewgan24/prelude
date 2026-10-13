<?php

namespace App\Filament\Widgets;

use App\Models\MenuItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    /**
     * Stats only change when an admin edits the menu, so the default
     * 5-second polling just hammered the database while the dashboard was open.
     */
    protected ?string $pollingInterval = null;

    /**
     * Render together with the page instead of an extra lazy-load request.
     */
    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        // One aggregate query instead of three separate COUNT queries.
        // Food/drink follow the category type, exactly like the public menu book.
        $counts = MenuItem::query()
            ->toBase()
            ->leftJoin('categories', 'categories.id', '=', 'menu_items.category_id')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN categories.type = 'food' THEN 1 ELSE 0 END) as food")
            ->selectRaw("SUM(CASE WHEN categories.type = 'drink' THEN 1 ELSE 0 END) as drink")
            ->first();

        $mostViewedItem = MenuItem::query()
            ->select(['id', 'name', 'name_id', 'views'])
            ->where('views', '>', 0)
            ->orderByDesc('views')
            ->first();

        return [
            Stat::make(mb_strtoupper(__('admin.widgets.total_items')), (int) $counts->total)
                ->description(__('admin.widgets.total_items_desc'))
                ->color('primary'),

            Stat::make(mb_strtoupper(__('admin.widgets.food_items')), (int) $counts->food)
                ->description(__('admin.widgets.food_items_desc'))
                ->color('gray'),

            Stat::make(mb_strtoupper(__('admin.widgets.drink_items')), (int) $counts->drink)
                ->description(__('admin.widgets.drink_items_desc'))
                ->color('gray'),

            Stat::make(mb_strtoupper(__('admin.widgets.most_views')), $mostViewedItem ? number_format($mostViewedItem->views) : '0')
                ->description($mostViewedItem ? $mostViewedItem->localized_name : __('admin.widgets.no_data'))
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
        ];
    }
}
