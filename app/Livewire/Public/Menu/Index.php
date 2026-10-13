<?php

namespace App\Livewire\Public\Menu;

use App\Models\MenuItem;
use App\Support\MenuBookCache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Buku menu publik. Semua kategori pada tab aktif dirender sekaligus;
 * perpindahan halaman diatur sepenuhnya di browser (Alpine) tanpa request ke server,
 * sehingga animasi membalik halaman tidak pernah menunggu jaringan.
 */
class Index extends Component
{
    #[Url(as: 'tab')]
    public string $currentTab = 'food';

    /** Halaman awal saat render; selanjutnya disinkronkan dari browser ke URL. */
    #[Url(as: 'page')]
    public int $page = 1;

    public function setTab(string $tab): void
    {
        if (! in_array($tab, MenuBookCache::TABS, true)) {
            return;
        }

        $this->currentTab = $tab;
        $this->page = 1; // Kembali ke halaman 1 setiap ganti tipe
    }

    /**
     * Called from the item modal; renderless so the book is never re-rendered.
     */
    #[Renderless]
    public function recordView(int $itemId): void
    {
        MenuItem::query()->where('is_active', true)->find($itemId)?->recordView();
    }

    #[Computed]
    public function categories()
    {
        // Semua kategori aktif berdasarkan tipenya (urutan linear), di-cache
        // dan otomatis di-flush saat menu/kategori/label diubah di admin.
        $tab = in_array($this->currentTab, MenuBookCache::TABS, true) ? $this->currentTab : 'food';

        return MenuBookCache::categories($tab);
    }

    #[Computed]
    public function totalPages()
    {
        return $this->categories->count();
    }

    /**
     * Warna halaman selang-seling. Sampul (gelap) dihitung halaman pertama,
     * jadi kategori ganjil = emas, kategori genap = gelap.
     */
    public static function surfaceForPage(int $page): string
    {
        return $page % 2 === 1 ? 'gold' : 'dark';
    }

    /**
     * Halaman kiri (desktop) selalu kebalikan halaman kanan.
     */
    public static function leftSurfaceForPage(int $page): string
    {
        return self::surfaceForPage($page) === 'gold' ? 'dark' : 'gold';
    }

    public function render()
    {
        if (! in_array($this->currentTab, MenuBookCache::TABS, true)) {
            $this->currentTab = 'food';
        }

        // Jaga-jaga kalau ?page= di URL di luar batas
        if ($this->page < 1 || $this->page > max($this->totalPages, 1)) {
            $this->page = 1;
        }

        $menuCategories = collect(MenuBookCache::TABS)
            ->mapWithKeys(fn (string $tab) => [$tab => MenuBookCache::categories($tab)]);

        return view('livewire.public.menu.index', [
            'menuDisplayTitle' => __('menu.display_title'),
            'menuCategories' => $menuCategories,
        ])->layout('layouts.public');
    }
}
