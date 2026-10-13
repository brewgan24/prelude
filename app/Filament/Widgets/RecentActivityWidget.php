<?php

namespace App\Filament\Widgets;

use App\Models\ActivityLog;
use Filament\Widgets\Widget;

class RecentActivityWidget extends Widget
{
    protected static ?int $sort = 3;

    /**
     * Render together with the page instead of an extra lazy-load request.
     */
    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.recent-activity-widget';

    protected function getViewData(): array
    {
        return [
            // Ambil data terbaru dari tabel activity_logs kita, sertakan relasi user
            'activities' => ActivityLog::with('user')->latest()->take(5)->get(),
        ];
    }
}
