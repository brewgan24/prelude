<?php

namespace App\Filament\Widgets;

use App\Models\MenuItem;
use Filament\Widgets\Widget;

class MenuAvailabilityWidget extends Widget
{
    protected static ?int $sort = 2;

    /**
     * Render together with the page instead of an extra lazy-load request.
     */
    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.menu-availability-widget';

    protected function getViewData(): array
    {
        // One aggregate query instead of two separate COUNT queries.
        $counts = MenuItem::query()
            ->toBase()
            ->selectRaw('SUM(CASE WHEN is_available = 1 THEN 1 ELSE 0 END) as available')
            ->selectRaw('SUM(CASE WHEN is_available = 0 THEN 1 ELSE 0 END) as sold_out')
            ->first();

        $available = (int) $counts->available;
        $soldOut = (int) $counts->sold_out;

        $total = $available + $soldOut;
        $percentage = $total > 0 ? round(($available / $total) * 100) : 0;

        return [
            'available' => $available,
            'soldOut' => $soldOut,
            'percentage' => $percentage,
        ];
    }
}
