<x-filament-widgets::widget>
    <x-filament::section>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <h3 style="font-size: 0.875rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: #9ca3af; margin: 0;">
                {{ __('admin.widgets.top_viewed') }}
            </h3>

            @if($topItems->isNotEmpty())
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    @foreach($topItems as $i => $item)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <span style="display: flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; font-size: 0.75rem; font-weight: 700; color: #fff; background-color: {{ match($i) { 0 => '#f59e0b', 1 => '#9ca3af', 2 => '#92400e', default => '#374151' } }};">
                                    {{ $i + 1 }}
                                </span>
                                <div>
                                    <p style="margin: 0; font-size: 0.875rem; font-weight: 600; color: #f3f4f6;">
                                        {{ $item->localized_name }}
                                    </p>
                                    <p style="margin: 0; font-size: 0.75rem; color: #9ca3af;">
                                        {{ $item->category?->localized_name ?? __('admin.widgets.uncategorized') }}
                                    </p>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <span style="font-size: 1.125rem; font-weight: 700; color: #f59e0b;">
                                    {{ number_format($item->views) }}
                                </span>
                                <span style="font-size: 0.75rem; color: #9ca3af; display: block;">
                                    {{ __('admin.widgets.views') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; color: #9ca3af; font-size: 0.875rem; padding: 1rem 0;">
                    {{ __('admin.widgets.no_views') }}
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
