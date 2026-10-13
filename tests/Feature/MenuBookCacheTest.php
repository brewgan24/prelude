<?php

use App\Filament\Resources\MenuItems\Pages\EditMenuItem;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\DietaryBadge;
use App\Models\MenuItem;
use App\Models\User;
use App\Support\MenuBookCache;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

function cachedMenuItem(array $attributes = []): MenuItem
{
    $category = Category::create(['name' => 'Breakfast', 'slug' => 'breakfast', 'type' => 'food', 'is_active' => true]);

    return MenuItem::create(array_merge([
        'name' => 'Toast',
        'slug' => 'toast',
        'price' => 20,
        'category_id' => $category->id,
        'type' => 'food',
        'is_active' => true,
        'is_available' => true,
        'nutrition' => ['protein' => 8],
    ], $attributes));
}

it('caches the menu book and serves it without querying again', function () {
    $item = cachedMenuItem();
    $item->dietaryBadges()->attach(DietaryBadge::create(['name' => 'Vegetarian', 'code' => 'V'])->id);
    MenuBookCache::flush();

    $first = MenuBookCache::categories('food');

    expect(Cache::has(MenuBookCache::key('food')))->toBeTrue();

    DB::enableQueryLog();
    $second = MenuBookCache::categories('food');

    expect(DB::getQueryLog())->toBeEmpty()
        ->and($second)->toHaveCount(1)
        ->and($second->first()->menuItems->first()->name)->toBe('Toast')
        ->and($second->first()->menuItems->first()->nutrition)->toBe(['protein' => 8])
        ->and($second->first()->menuItems->first()->dietaryBadges->pluck('code')->all())->toBe(['V'])
        ->and($first->first()->localized_name)->toBe($second->first()->localized_name);
});

it('flushes the cache when a menu item or category changes', function () {
    $item = cachedMenuItem();
    MenuBookCache::categories('food');

    $item->update(['name' => 'French Toast']);
    expect(Cache::has(MenuBookCache::key('food')))->toBeFalse();

    expect(MenuBookCache::categories('food')->first()->menuItems->first()->name)->toBe('French Toast');

    $item->category->update(['is_active' => false]);
    expect(MenuBookCache::categories('food'))->toBeEmpty();
});

it('flushes the cache when a menu item is deleted', function () {
    $item = cachedMenuItem();
    MenuBookCache::categories('food');

    $item->delete();

    expect(MenuBookCache::categories('food')->first()->menuItems)->toBeEmpty();
});

it('refreshes diet labels after editing a menu item in admin', function () {
    $item = cachedMenuItem();
    $badge = DietaryBadge::create(['name' => 'Vegan', 'code' => 'VG']);
    MenuBookCache::categories('food');

    $this->actingAs(User::factory()->admin()->create());

    Livewire::test(EditMenuItem::class, ['record' => $item->getRouteKey()])
        ->fillForm(['dietaryBadges' => [$badge->id]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(MenuBookCache::categories('food')->first()->menuItems->first()->dietaryBadges->pluck('code')->all())->toBe(['VG']);
});

it('does not log activity or flush the cache when a customer views an item', function () {
    cachedMenuItem();
    MenuBookCache::categories('food');
    $logs = ActivityLog::count();

    $this->get(route('public.menu.show', 'toast'))->assertOk();

    expect(MenuItem::first()->views)->toBe(1)
        ->and(ActivityLog::count())->toBe($logs)
        ->and(Cache::has(MenuBookCache::key('food')))->toBeTrue();
});

it('renders the customer menu from the cache', function () {
    cachedMenuItem();

    $this->get(route('public.menu.index', ['tab' => 'food']))->assertOk()->assertSee('Toast');
    $this->get(route('public.menu.index', ['tab' => 'food']))->assertOk()->assertSee('Toast');
});
