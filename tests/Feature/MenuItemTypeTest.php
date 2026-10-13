<?php

use App\Filament\Widgets\DashboardStatsOverview;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function () {
    $this->food = Category::create(['name' => 'Mains', 'slug' => 'mains', 'type' => 'food', 'is_active' => true]);
    $this->drink = Category::create(['name' => 'Coffee', 'slug' => 'coffee', 'type' => 'drink', 'is_active' => true]);
});

function makeItem(Category $category, string $name, array $attributes = []): MenuItem
{
    return MenuItem::create([
        'name' => $name, 'slug' => str($name)->slug(), 'price' => 30,
        'category_id' => $category->id, 'is_active' => true, 'is_available' => true,
        ...$attributes,
    ]);
}

it('takes the item type from its category', function () {
    $item = makeItem($this->drink, 'Longblack');

    expect($item->fresh()->type)->toBe('drink');
});

it('ignores a type that contradicts the category', function () {
    $item = makeItem($this->drink, 'Longblack', ['type' => 'food']);

    expect($item->fresh()->type)->toBe('drink');
});

it('updates the item type when the item moves to another category', function () {
    $item = makeItem($this->food, 'Burger');

    $item->update(['category_id' => $this->drink->id]);

    expect($item->fresh()->type)->toBe('drink');
});

it('updates item types when the category type changes', function () {
    $item = makeItem($this->food, 'Burger');

    $this->food->update(['type' => 'drink']);

    expect($item->fresh()->type)->toBe('drink');
});

it('repairs item types that were saved with the wrong default', function () {
    $item = makeItem($this->drink, 'Longblack');
    DB::table('menu_items')->where('id', $item->id)->update(['type' => 'food']);

    $migration = require database_path('migrations/2026_10_14_000001_sync_menu_item_type_with_category.php');
    $migration->up();

    expect($item->fresh()->type)->toBe('drink');
});

it('counts food and drink items by category on the dashboard', function () {
    makeItem($this->food, 'Burger');
    $longblack = makeItem($this->drink, 'Longblack');
    makeItem($this->drink, 'Latte');
    DB::table('menu_items')->where('id', $longblack->id)->update(['type' => 'food']);

    $this->actingAs(User::factory()->admin()->create());

    $widget = Livewire::test(DashboardStatsOverview::class)->instance();
    $stats = collect((fn () => $this->getStats())->call($widget))
        ->mapWithKeys(fn ($stat) => [$stat->getLabel() => $stat->getValue()]);

    expect($stats[mb_strtoupper(__('admin.widgets.total_items'))])->toBe(3)
        ->and($stats[mb_strtoupper(__('admin.widgets.food_items'))])->toBe(1)
        ->and($stats[mb_strtoupper(__('admin.widgets.drink_items'))])->toBe(2);
});

it('shows no data on the most views card when nothing has been viewed', function () {
    makeItem($this->food, 'Burger');

    $this->actingAs(User::factory()->admin()->create());

    Livewire::test(DashboardStatsOverview::class)
        ->assertSee(__('admin.widgets.no_data'))
        ->assertDontSee('Burger');
});
