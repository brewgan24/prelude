<x-filament-widgets::widget>
    <x-filament::section>
        <!-- Container Utama -->
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            
            <!-- Judul -->
            <h3 style="font-size: 0.875rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: #9ca3af; margin: 0;">
                {{ __('admin.widgets.availability') }}
            </h3>
            
            <!-- Angka Ketersediaan -->
            <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                <div>
                    <span style="font-size: 2.25rem; font-weight: 700; color: #16a34a; line-height: 1; display: block;">
                        {{ $available ?? 16 }}
                    </span>
                    <span style="font-size: 0.875rem; font-weight: 500; color: #9ca3af; display: block; margin-top: 0.25rem;">
                        {{ __('admin.widgets.available') }}
                    </span>
                </div>
                <div style="text-align: right;">
                    <span style="font-size: 1.5rem; font-weight: 700; color: #dc2626; line-height: 1; display: block;">
                        {{ $soldOut ?? 2 }}
                    </span>
                    <span style="font-size: 0.875rem; font-weight: 500; color: #9ca3af; display: block; margin-top: 0.25rem;">
                        {{ __('admin.widgets.sold_out') }}
                    </span>
                </div>
            </div>

            <!-- Progress Bar Background -->
            <div style="width: 100%; background-color: #374151; border-radius: 9999px; height: 0.75rem; margin-top: 0.25rem; overflow: hidden;">
                <!-- Progress Bar Hijau (Dinamis) -->
                <div style="height: 100%; background-color: #16a34a; border-radius: 9999px; width: {{ $percentage ?? 89 }}%; transition: width 1s ease-out;"></div>
            </div>
            
            <!-- Keterangan Persentase -->
            <p style="font-size: 0.75rem; font-weight: 500; color: #9ca3af; margin: 0;">
                {{ __('admin.widgets.availability_percentage', ['percentage' => $percentage ?? 0]) }}
            </p>

        </div>
    </x-filament::section>
</x-filament-widgets::widget>