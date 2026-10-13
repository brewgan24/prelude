<?php

namespace App\Filament\Widgets;

use App\Models\MenuItem;
use Filament\Widgets\Widget;

class TopViewedWidget extends Widget
{
    protected static ?int $sort = 4;

    /**
     * Render together with the page instead of an extra lazy-load request.
     */
    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.top-viewed-widget';

    protected function getViewData(): array
    {
        return [
            'topItems' => MenuItem::with('category')
                ->where('views', '>', 0)
                ->orderBy('views', 'desc')
                ->take(5)
                ->get(),
        ];
    }
}
