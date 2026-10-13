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
        $counts = MenuItem::query()
            ->toBase()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN type = 'food' THEN 1 ELSE 0 END) as food")
            ->selectRaw("SUM(CASE WHEN type = 'drink' THEN 1 ELSE 0 END) as drink")
            ->first();

        $mostViewedItem = MenuItem::query()
            ->select(['id', 'name', 'name_id', 'views'])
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
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3, 7, 10, 15, 22]),
        ];
    }
}
