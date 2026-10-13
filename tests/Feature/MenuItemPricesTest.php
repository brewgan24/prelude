<?php

use App\Enums\MyobSubCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\MenuItems\Pages\CreateMenuItem;
use App\Filament\Resources\MenuItems\Pages\EditMenuItem;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Filament\Forms\Components\Repeater;
use Livewire\Livewire;

function pricesCategory(string $slug = 'coffee', string $type = 'drink'): Category
{
    return Category::create([
        'name' => ucfirst($slug),
        'slug' => $slug,
        'type' => $type,
        'is_active' => true,
        'sort_order' => 1,
    ]);
}

function pricedItem(Category $category, string $name, array $attributes = []): MenuItem
{
    return MenuItem::create(array_merge([
        'name' => $name,
        'slug' => str($name)->slug(),
        'category_id' => $category->id,
        'type' => $category->type,
        'is_active' => true,
        'is_available' => true,
    ], $attributes));
}

it('builds a single price row from the legacy price column', function () {
    $item = pricedItem(pricesCategory(), 'Latte', ['price' => 40]);

    expect($item->fresh()->prices)->toBe([['label' => null, 'label_id' => null, 'price' => 40]])
        ->and($item->formatted_price)->toBe('40K');
});

it('syncs the main price with the first variant and formats all prices', function () {
    $item = pricedItem(pricesCategory(), 'Latte', ['prices' => [
        ['label' => 'Regular', 'label_id' => 'Reguler', 'price' => '40'],
        ['label' => 'Large', 'label_id' => '', 'price' => 45],
        ['label' => 'Broken', 'price' => ''],
    ]]);

    $item->refresh();

    expect($item->price)->toBe(40)
        ->and($item->prices)->toHaveCount(2)
        ->and($item->formatted_price)->toBe('40K / 45K')
        ->and(array_column($item->displayPrices('en'), 'label'))->toBe(['Regular', 'Large'])
        ->and(array_column($item->displayPrices('id'), 'label'))->toBe(['Reguler', 'Large']);
});

it('updates the main variant when only the legacy price changes', function () {
    $item = pricedItem(pricesCategory(), 'Latte', ['prices' => [
        ['label' => 'Regular', 'price' => 40],
        ['label' => 'Large', 'price' => 45],
    ]]);

    $item->update(['price' => 42]);

    expect($item->fresh()->formatted_price)->toBe('42K / 45K');
});

it('detects price labels shared by a group of items', function () {
    $myob = pricesCategory('myob', 'food');
    $a = pricedItem($myob, 'Poached', ['prices' => [['label' => 'Single', 'price' => 12], ['label' => 'Triple', 'price' => 30]]]);
    $b = pricedItem($myob, 'Scrambled', ['prices' => [['label' => 'Single', 'price' => 12], ['label' => 'Triple', 'price' => 30]]]);
    $c = pricedItem($myob, 'Bacon', ['price' => 20]);
    $d = pricedItem($myob, 'Odd', ['prices' => [['label' => 'Half', 'price' => 5], ['label' => 'Full', 'price' => 9]]]);

    expect(MenuItem::sharedPriceLabels([$a, $b]))->toBe(['Single', 'Triple'])
        ->and(MenuItem::sharedPriceLabels([$a, $b, $c]))->toBeNull()
        ->and(MenuItem::sharedPriceLabels([$a, $d]))->toBeNull()
        ->and(MenuItem::sharedPriceLabels([$c]))->toBeNull();
});

it('shows variant labels on the item only when the rest of the group has a single price', function () {
    $coffee = pricesCategory('coffee', 'drink');
    pricedItem($coffee, 'Americano', ['price' => 30]);
    pricedItem($coffee, 'Long Black', ['prices' => [
        ['label' => 'Hot', 'label_id' => 'Panas', 'price' => 35],
        ['label' => 'Ice', 'label_id' => 'Dingin', 'price' => 40],
    ]]);

    $html = $this->get(route('public.menu.index', ['tab' => 'drink', 'page' => 1]))
        ->assertOk()
        ->assertSeeInOrder(['Americano', '30K', 'Long Black', 'Hot', '35K', 'Ice', '40K'])
        ->getContent();

    expect($html)->not->toContain('class="price-cols price-labels')
        ->and($html)->toContain('class="price-stack-label"');
});

it('stores and normalizes category price add-ons', function () {
    $coffee = pricesCategory();
    $coffee->update(['price_addons' => [
        ['label' => 'Large', 'label_id' => 'Besar', 'price' => '5'],
        ['label' => '', 'price' => 3],
        ['label' => 'Broken', 'price' => ''],
    ]]);

    expect($coffee->fresh()->price_addons)->toBe([['label' => 'Large', 'label_id' => 'Besar', 'price' => 5]])
        ->and($coffee->fresh()->displayAddons('en'))->toBe([['label' => 'Large', 'price' => 5, 'formatted' => '+5K']])
        ->and($coffee->fresh()->displayAddons('id')[0]['label'])->toBe('Besar');

    $coffee->update(['price_addons' => []]);

    expect($coffee->fresh()->price_addons)->toBeNull();
});

it('shows category add-ons once on the menu page', function () {
    $coffee = pricesCategory('coffee', 'drink');
    $coffee->update(['price_addons' => [['label' => 'Large', 'label_id' => 'Besar', 'price' => 5]]]);
    pricedItem($coffee, 'Americano', ['price' => 30]);
    pricedItem($coffee, 'Latte', ['price' => 40]);

    $html = $this->get(route('public.menu.index', ['tab' => 'drink', 'page' => 1]))
        ->assertOk()
        ->assertSeeInOrder(['+ Large', '5K', 'Americano', 'Latte'])
        ->getContent();

    expect(substr_count($html, 'class="addon-line'))->toBe(1);

    $this->withSession(['locale' => 'id'])
        ->get(route('public.menu.index', ['tab' => 'drink', 'page' => 1]))
        ->assertSee('+ Besar');
});

it('shows variant labels next to the sub category heading', function () {
    $myob = pricesCategory('myob', 'food');
    pricedItem($myob, 'Poached Egg', [
        'sub_category' => MyobSubCategory::Eggs,
        'prices' => [['label' => 'Single', 'label_id' => 'Satu', 'price' => 12], ['label' => 'Triple', 'label_id' => 'Tiga', 'price' => 30]],
    ]);

    $this->get(route('public.menu.index', ['tab' => 'food', 'page' => 1]))
        ->assertOk()
        ->assertSeeInOrder(['Eggs', 'Single', 'Triple', 'Poached Egg', '12K', '30K']);

    $this->withSession(['locale' => 'id'])
        ->get(route('public.menu.index', ['tab' => 'food', 'page' => 1]))
        ->assertOk()
        ->assertSeeInOrder(['Telur', 'Satu', 'Tiga', 'Poached Egg']);
});

it('shows variant labels above the items of a regular category', function () {
    $coffee = pricesCategory('coffee', 'drink');
    pricedItem($coffee, 'Latte', ['prices' => [['label' => 'Regular', 'price' => 40], ['label' => 'Large', 'price' => 45]]]);

    $this->get(route('public.menu.index', ['tab' => 'drink', 'page' => 1]))
        ->assertOk()
        ->assertSeeInOrder(['Regular', 'Large', 'Latte', '40K', '45K']);
});

describe('admin form', function () {
    beforeEach(function () {
        $this->actingAs(User::factory()->admin()->create());
        Repeater::fake();
    });

    function priceFormData(Category $category, array $prices): array
    {
        return [
            'name' => 'Latte',
            'slug' => 'latte',
            'prices' => $prices,
            'category_type' => $category->type,
            'category_id' => $category->id,
            'is_available' => 1,
            'is_active' => 1,
        ];
    }

    it('starts with one price row', function () {
        Livewire::test(CreateMenuItem::class)
            ->assertFormSet(fn (array $state) => expect($state['prices'])->toHaveCount(1));
    });

    it('creates an item with multiple prices', function () {
        $coffee = pricesCategory();

        Livewire::test(CreateMenuItem::class)
            ->fillForm(priceFormData($coffee, [
                ['label' => 'Regular', 'label_id' => 'Reguler', 'price' => 40],
                ['label' => 'Large', 'label_id' => 'Besar', 'price' => 45],
            ]))
            ->call('create')
            ->assertHasNoFormErrors();

        $item = MenuItem::first();

        expect($item->price)->toBe(40)
            ->and($item->prices)->toBe([
                ['label' => 'Regular', 'label_id' => 'Reguler', 'price' => 40],
                ['label' => 'Large', 'label_id' => 'Besar', 'price' => 45],
            ]);
    });

    it('allows a single price without a label', function () {
        $coffee = pricesCategory();

        Livewire::test(CreateMenuItem::class)
            ->fillForm(priceFormData($coffee, [['label' => null, 'label_id' => null, 'price' => 40]]))
            ->call('create')
            ->assertHasNoFormErrors();

        expect(MenuItem::first()->formatted_price)->toBe('40K');
    });

    it('requires labels when there is more than one price', function () {
        $coffee = pricesCategory();

        Livewire::test(CreateMenuItem::class)
            ->fillForm(priceFormData($coffee, [
                ['label' => null, 'label_id' => null, 'price' => 40],
                ['label' => 'Large', 'label_id' => null, 'price' => 45],
            ]))
            ->call('create')
            ->assertHasFormErrors(['prices.0.label' => 'required']);

        expect(MenuItem::count())->toBe(0);
    });

    it('saves price add-ons from the category form', function () {
        $coffee = pricesCategory();

        Livewire::test(EditCategory::class, ['record' => $coffee->getRouteKey()])
            ->fillForm(['price_addons' => [['label' => 'Large', 'label_id' => 'Besar', 'price' => 5]]])
            ->call('save')
            ->assertHasNoFormErrors();

        expect($coffee->fresh()->price_addons)->toBe([['label' => 'Large', 'label_id' => 'Besar', 'price' => 5]]);
    });

    it('requires a label for category add-ons', function () {
        $coffee = pricesCategory();

        Livewire::test(EditCategory::class, ['record' => $coffee->getRouteKey()])
            ->fillForm(['price_addons' => [['label' => null, 'label_id' => null, 'price' => 5]]])
            ->call('save')
            ->assertHasFormErrors(['price_addons.0.label' => 'required']);
    });

    it('loads existing prices on edit', function () {
        $item = pricedItem(pricesCategory(), 'Latte', ['prices' => [
            ['label' => 'Regular', 'price' => 40],
            ['label' => 'Large', 'price' => 45],
        ]]);

        Livewire::test(EditMenuItem::class, ['record' => $item->getRouteKey()])
            ->assertFormSet(['prices' => [
                ['label' => 'Regular', 'label_id' => null, 'price' => 40],
                ['label' => 'Large', 'label_id' => null, 'price' => 45],
            ]]);
    });
});
