@props(['currentTab' => 'food'])

{{-- Toggle Minuman/Makanan, ditempatkan di dalam halaman buku. --}}
<div {{ $attributes->merge(['class' => 'page-toggles']) }} @click.stop>
    <div class="toggle-container">
        <button type="button" @click="$dispatch('menu-tab', 'drink')" :class="{ 'active': activeTab === 'drink', 'is-loading': pendingTab === 'drink' }" class="toggle-btn" aria-label="{{ __('menu.drink') }}" title="{{ __('menu.drink') }}">
            {{-- Cangkir kopi --}}
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8h1a4 4 0 0 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/></svg>
        </button>
        <button type="button" @click="$dispatch('menu-tab', 'food')" :class="{ 'active': activeTab === 'food', 'is-loading': pendingTab === 'food' }" class="toggle-btn" aria-label="{{ __('menu.food') }}" title="{{ __('menu.food') }}">
            {{-- Garpu & pisau --}}
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"/></svg>
        </button>
    </div>
</div>
