<x-filament-widgets::widget>
    <x-filament::section>
        
        <!-- Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="font-size: 1rem; font-weight: 700; color: #e5e7eb;">
                {{ __('admin.widgets.recent_activity') }}
            </h3>
            <a href="{{ \App\Filament\Resources\ActivityLogs\ActivityLogResource::getUrl() }}" wire:navigate style="font-size: 0.875rem; color: var(--primary-500); text-decoration: none; font-weight: 500;">
                {{ __('admin.widgets.view_all') }} &rarr;
            </a>
        </div>

        <!-- List Data -->
        <div style="display: flex; flex-direction: column; gap: 1.25rem;">
            @forelse($activities as $activity)
                @php
                    // Membaca dari kolom 'action' buatan kita
                    $dotColor = match($activity->action) {
                        'created' => '#22c55e', // Hijau
                        'updated' => '#eab308', // Kuning
                        'deleted' => '#ef4444', // Merah
                        default => '#a855f7',   // Ungu
                    };

                    // Mengambil nama dari tabel users
                    $causer = $activity->user ? $activity->user->name : __('admin.widgets.system');
                    
                    // Menampilkan nama menu dari kolom details jika ada
                    $details = $activity->details ? "- " . $activity->details : '';
                @endphp

                <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #374151; padding-bottom: 1.25rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 8px; height: 8px; border-radius: 50%; background-color: {{ $dotColor }}; margin-top: 5px;"></div>
                        <p style="margin: 0; font-size: 0.875rem; color: #d1d5db;">
                            <span style="font-weight: 700; color: #f3f4f6;">{{ $causer }}</span> 
                            {{ __('admin.widgets.activity_line', ['action' => $activity->action]) }} 
                            <span style="font-weight: 700; color: #f3f4f6;">{{ \App\Models\ActivityLog::modelLabel($activity->model_type) }}</span>
                            <em style="color: #9ca3af; font-size: 0.8rem; margin-left: 4px;">{{ $details }}</em>
                        </p>
                    </div>
                    <span style="font-size: 0.75rem; color: #9ca3af; white-space: nowrap; margin-left: 1rem;">
                        {{ $activity->created_at->diffForHumans() }}
                    </span>
                </div>
            @empty
                <div style="text-align: center; color: #9ca3af; font-size: 0.875rem; padding: 1rem 0;">
                    {{ __('admin.widgets.no_activity') }}
                </div>
            @endforelse
        </div>

    </x-filament::section>
</x-filament-widgets::widget>