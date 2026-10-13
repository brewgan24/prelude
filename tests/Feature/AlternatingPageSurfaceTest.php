<?php

use App\Livewire\Public\Menu\Index;
use App\Models\Category;
use App\Models\MenuItem;

function surfaceCategory(string $name, int $order): Category
{
    $category = Category::create([
        'name' => $name,
        'slug' => str($name)->slug(),
        'type' => 'food',
        'is_active' => true,
        'sort_order' => $order,
    ]);

    MenuItem::create([
        'name' => "{$name} Dish",
        'slug' => str("{$name} dish")->slug(),
        'price' => 20,
        'category_id' => $category->id,
        'type' => 'food',
        'is_active' => true,
        'is_available' => true,
    ]);

    return $category;
}

it('alternates gold and dark pages starting with gold after the dark cover', function () {
    expect(Index::surfaceForPage(1))->toBe('gold')
        ->and(Index::surfaceForPage(2))->toBe('dark')
        ->and(Index::surfaceForPage(3))->toBe('gold')
        ->and(Index::surfaceForPage(4))->toBe('dark');
});

it('renders the cover dark and alternates the page colours', function () {
    surfaceCategory('Breakfast', 1);
    surfaceCategory('Lunch', 2);

    $first = $this->get(route('public.menu.index', ['tab' => 'food', 'page' => 1]))->assertOk()->getContent();

    expect($first)->toContain('binder-page surface-dark flex') // cover
        ->toContain('book-left surface-dark')
        ->toContain('binder-page surface-gold');

    $second = $this->get(route('public.menu.index', ['tab' => 'food', 'page' => 2]))->assertOk()->getContent();

    expect($second)->toContain('book-left surface-gold')
        ->toContain('binder-page surface-dark pt-5');
});

it('renders every category page at once so page turns need no server request', function () {
    surfaceCategory('Breakfast', 1);
    surfaceCategory('Lunch', 2);
    surfaceCategory('Dinner', 3);

    $html = $this->get(route('public.menu.index', ['tab' => 'food', 'page' => 2]))->assertOk()->getContent();

    expect($html)->toContain('Breakfast Dish')
        ->toContain('Lunch Dish')
        ->toContain('Dinner Dish')
        ->toContain('data-page="3"')
        ->toContain('data-left="3"')
        ->toContain('menuBook(')
        ->toContain('\\u0022page\\u0022:2');

    expect(substr_count($html, 'data-menu-tab="food"'))->toBe(1)
        ->and(substr_count($html, 'data-menu-tab="drink"'))->toBe(1)
        ->and(substr_count($html, 'data-page="'))->toBe(4);
});

it('renders both menu types for instant client-side type switching', function () {
    surfaceCategory('Breakfast', 1);
    Category::create([
        'name' => 'Coffee',
        'slug' => 'coffee',
        'type' => 'drink',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    $html = $this->get(route('public.menu.index'))->assertOk()->getContent();

    expect($html)->toContain('data-menu-tab="food"')
        ->toContain('data-menu-tab="drink"')
        ->toContain('Coffee')
        ->toContain('activeTab')
        ->not->toContain('$wire.setTab');
});

it('no longer renders the light/dark theme toggle', function () {
    surfaceCategory('Breakfast', 1);

    $html = $this->get(route('public.menu.index', ['tab' => 'food', 'page' => 1]))->assertOk()->getContent();

    expect($html)->not->toContain('theme-toggle')
        ->not->toContain('theme-light')
        ->not->toContain("localStorage.getItem('theme')");
});

it('gives the detail page the colour of its category page', function () {
    surfaceCategory('Breakfast', 1);
    surfaceCategory('Lunch', 2);

    $this->get(route('public.menu.show', 'breakfast-dish'))
        ->assertOk()
        ->assertSee('is-detail surface-gold', false);

    $this->get(route('public.menu.show', 'lunch-dish'))
        ->assertOk()
        ->assertSee('is-detail surface-dark', false);
});
