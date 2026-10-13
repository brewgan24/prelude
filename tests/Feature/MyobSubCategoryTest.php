<?php

use App\Enums\MyobSubCategory;
use App\Filament\Resources\MenuItems\Pages\CreateMenuItem;
use App\Filament\Resources\MenuItems\Pages\EditMenuItem;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Livewire\Livewire;

function makeMyobCategory(): Category
{
    return Category::create([
        'name' => 'MYOB',
        'slug' => 'myob',
        'type' => 'food',
        'is_active' => true,
        'sort_order' => 1,
    ]);
}

function makeMyobItem(Category $category, string $name, ?MyobSubCategory $sub): MenuItem
{
    return MenuItem::create([
        'name' => $name,
        'slug' => str($name)->slug(),
        'price' => 10,
        'category_id' => $category->id,
        'sub_category' => $sub,
        'type' => 'food',
        'is_active' => true,
        'is_available' => true,
    ]);
}

it('groups myob items by sub category in enum order with the full name', function () {
    $myob = makeMyobCategory();
    makeMyobItem($myob, 'Spinach', MyobSubCategory::Greens);
    makeMyobItem($myob, 'Sourdough', MyobSubCategory::Carbs);
    makeMyobItem($myob, 'Poached Egg', MyobSubCategory::Eggs);
    makeMyobItem($myob, 'Bacon', MyobSubCategory::Proteins);
    makeMyobItem($myob, 'Hollandaise', MyobSubCategory::AddOns);

    $this->get(route('public.menu.index', ['tab' => 'food', 'page' => 1]))
        ->assertOk()
        ->assertSee('Make Your Own Breakfast')
        ->assertSeeInOrder([
            'Carbs', 'Sourdough',
            'Eggs', 'Poached Egg',
            'Proteins', 'Bacon',
            'Greens', 'Spinach',
            'Add-ons', 'Hollandaise',
        ]);
});

it('translates myob sub category headings to indonesian', function () {
    $myob = makeMyobCategory();
    makeMyobItem($myob, 'Sourdough', MyobSubCategory::Carbs);
    makeMyobItem($myob, 'Spinach', MyobSubCategory::Greens);

    $this->withSession(['locale' => 'id'])
        ->get(route('public.menu.index', ['tab' => 'food', 'page' => 1]))
        ->assertOk()
        ->assertSee('Make Your Own Breakfast')
        ->assertSeeInOrder(['Karbohidrat', 'Sourdough', 'Sayuran', 'Spinach'])
        ->assertDontSee('Telur');
});

it('does not show sub category headings for other categories', function () {
    $category = Category::create(['name' => 'Coffee', 'slug' => 'coffee', 'type' => 'food', 'is_active' => true]);
    makeMyobItem($category, 'Latte', null);

    $this->get(route('public.menu.index', ['tab' => 'food', 'page' => 1]))
        ->assertOk()
        ->assertSee('Latte')
        ->assertDontSee('Make Your Own Breakfast')
        ->assertDontSee('Proteins');
});

describe('admin', function () {
    beforeEach(function () {
        $this->actingAs(User::factory()->admin()->create());
    });

    function menuFormData(Category $category, array $overrides = []): array
    {
        return array_merge([
            'name' => 'Sourdough',
            'slug' => 'sourdough',
            'prices' => [['label' => null, 'label_id' => null, 'price' => 15]],
            'category_type' => 'food',
            'category_id' => $category->id,
            'is_available' => 1,
            'is_active' => 1,
        ], $overrides);
    }

    it('requires a sub category for myob items', function () {
        $myob = makeMyobCategory();

        Livewire::test(CreateMenuItem::class)
            ->fillForm(menuFormData($myob))
            ->call('create')
            ->assertHasFormErrors(['sub_category' => 'required']);

        expect(MenuItem::count())->toBe(0);
    });

    it('saves the sub category for myob items', function () {
        $myob = makeMyobCategory();

        Livewire::test(CreateMenuItem::class)
            ->fillForm(menuFormData($myob, ['sub_category' => 'carbs']))
            ->call('create')
            ->assertHasNoFormErrors();

        expect(MenuItem::first()->sub_category)->toBe(MyobSubCategory::Carbs);
    });

    it('hides the sub category field and stores null for other categories', function () {
        makeMyobCategory();
        $coffee = Category::create(['name' => 'Coffee', 'slug' => 'coffee', 'type' => 'food', 'is_active' => true]);

        Livewire::test(CreateMenuItem::class)
            ->fillForm(menuFormData($coffee))
            ->assertFormFieldHidden('sub_category')
            ->call('create')
            ->assertHasNoFormErrors();

        expect(MenuItem::first()->sub_category)->toBeNull();
    });

    it('clears the sub category when switching away from myob', function () {
        $myob = makeMyobCategory();
        $coffee = Category::create(['name' => 'Coffee', 'slug' => 'coffee', 'type' => 'food', 'is_active' => true]);
        $item = makeMyobItem($myob, 'Sourdough', MyobSubCategory::Carbs);

        Livewire::test(EditMenuItem::class, ['record' => $item->getRouteKey()])
            ->assertFormFieldVisible('sub_category')
            ->fillForm(['category_id' => $coffee->id])
            ->call('save')
            ->assertHasNoFormErrors();

        expect($item->fresh()->sub_category)->toBeNull();
    });
});
