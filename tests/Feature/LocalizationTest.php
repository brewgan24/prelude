<?php

use App\Filament\Widgets\DashboardStatsOverview;
use App\Filament\Widgets\MenuAvailabilityWidget;
use App\Filament\Widgets\RecentActivityWidget;
use App\Filament\Widgets\TopViewedWidget;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function makeMenuItem(array $attributes = []): MenuItem
{
    $category = Category::create([
        'name' => 'Coffee',
        'name_id' => 'Kopi',
        'slug' => 'coffee',
        'type' => 'food',
        'is_active' => true,
    ]);

    return MenuItem::create(array_merge([
        'name' => 'Iced Latte',
        'name_id' => 'Es Latte',
        'slug' => 'iced-latte',
        'description' => 'Chilled espresso with milk',
        'description_id' => 'Espresso dingin dengan susu',
        'price' => 45,
        'category_id' => $category->id,
        'type' => 'food',
        'is_active' => true,
        'is_available' => true,
    ], $attributes));
}

it('defaults to english', function () {
    makeMenuItem();

    $this->get(route('public.menu.index'))
        ->assertOk()
        ->assertSee('<html lang="en">', false)
        ->assertSee('Tap to open')
        ->assertSee('Coffee')
        ->assertSee('Iced Latte');
});

it('switches to indonesian and remembers it in session and cookie', function () {
    makeMenuItem();

    $this->from(route('public.menu.index'))
        ->get(route('locale.switch', 'id'))
        ->assertRedirect(route('public.menu.index'))
        ->assertSessionHas('locale', 'id')
        ->assertCookie('locale', 'id');

    $this->get(route('public.menu.index'))
        ->assertOk()
        ->assertSee('<html lang="id">', false)
        ->assertSee('Ketuk untuk membuka')
        ->assertSee('Kopi')
        ->assertSee('Es Latte');
});

it('uses the locale cookie when the session is empty', function () {
    makeMenuItem();

    $this->withCookie('locale', 'id')
        ->get(route('public.menu.show', 'iced-latte'))
        ->assertOk()
        ->assertSee('Detail Menu')
        ->assertSee('Es Latte')
        ->assertSee('Espresso dingin dengan susu');
});

it('rejects unsupported locales', function () {
    $this->get('/locale/fr')->assertNotFound();
});

it('falls back to english content when the indonesian translation is empty', function () {
    $item = makeMenuItem(['name_id' => null, 'description_id' => '']);

    app()->setLocale('id');

    expect($item->localized_name)->toBe('Iced Latte')
        ->and($item->localized_description)->toBe('Chilled espresso with milk');
});

it('renders the admin panel in indonesian', function () {
    makeMenuItem();

    $this->actingAs(User::factory()->admin()->create())
        ->withSession(['locale' => 'id'])
        ->get('/admin/menu-items')
        ->assertOk()
        ->assertSee('Manajemen Menu')
        ->assertSee('Es Latte');
});

it('renders the admin login and dashboard in every locale', function (string $locale) {
    makeMenuItem();

    $this->withSession(['locale' => $locale])
        ->get('/admin/login')
        ->assertOk();

    $this->actingAs(User::factory()->admin()->create())
        ->withSession(['locale' => $locale])
        ->get('/admin')
        ->assertOk()
        ->assertSee(__('filament-panels::pages/dashboard.title', [], $locale));
})->with(['en', 'id']);

it('renders every dashboard widget in indonesian', function (string $widget, string $text) {
    makeMenuItem(['views' => 5]);
    app()->setLocale('id');

    Livewire::test($widget)->assertOk()->assertSee($text);
})->with([
    'stats' => [DashboardStatsOverview::class, 'TOTAL ITEM MENU'],
    'availability' => [MenuAvailabilityWidget::class, 'Ketersediaan Menu'],
    'recent activity' => [RecentActivityWidget::class, 'Aktivitas Terbaru'],
    'top viewed' => [TopViewedWidget::class, 'Es Latte'],
]);

it('renders the translated admin forms', function (string $url) {
    $item = makeMenuItem();

    $this->actingAs(User::factory()->admin()->create())
        ->withSession(['locale' => 'id'])
        ->get(str_replace('{id}', (string) $item->id, $url))
        ->assertOk()
        ->assertSee('Nama (ID)');
})->with([
    'create menu item' => '/admin/menu-items/create',
    'edit menu item' => '/admin/menu-items/{id}/edit',
    'create category' => '/admin/categories/create',
]);
