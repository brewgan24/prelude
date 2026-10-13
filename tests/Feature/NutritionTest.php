<?php

use App\Filament\Resources\MenuItems\Pages\CreateMenuItem;
use App\Filament\Resources\MenuItems\Pages\EditMenuItem;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Support\Js;
use Livewire\Livewire;

function nutritionCategory(): Category
{
    return Category::create(['name' => 'Mains', 'slug' => 'mains', 'type' => 'food', 'is_active' => true]);
}

function chickenBreast(array $nutrition): MenuItem
{
    return MenuItem::create([
        'name' => 'Pan-Seared Chicken Breast',
        'slug' => 'pan-seared-chicken-breast',
        'price' => 85,
        'category_id' => nutritionCategory()->id,
        'type' => 'food',
        'is_active' => true,
        'is_available' => true,
        'nutrition' => $nutrition,
    ]);
}

it('stores only filled nutrients in display order', function () {
    $item = chickenBreast(['sugar' => '2', 'protein' => 15, 'carbs' => null, 'unknown' => 9]);

    expect($item->fresh()->nutrition)->toBe(['protein' => 15, 'sugar' => 2]);
});

it('shows only the ticked nutrient on the customer menu and detail page', function () {
    $item = chickenBreast(['protein' => 15]);

    expect($item->displayNutrients())->toBe([
        ['key' => 'protein', 'label' => 'Protein', 'value' => 15, 'unit' => 'g'],
    ]);

    // Popup data passed to Alpine contains only the ticked nutrient.
    $this->get(route('public.menu.index', ['tab' => 'food', 'page' => 1]))
        ->assertOk()
        ->assertSee(Js::from($item->displayNutrients())->toHtml(), false);

    $this->get(route('public.menu.show', 'pan-seared-chicken-breast'))
        ->assertOk()
        ->assertSeeInOrder(['15', 'g', 'Protein'])
        ->assertDontSee('Calories')
        ->assertDontSee('kcal');
});

it('hides the nutrition block when no nutrient is set', function () {
    chickenBreast([]);

    $this->get(route('public.menu.show', 'pan-seared-chicken-breast'))
        ->assertOk()
        ->assertDontSee('class="prelude-nutrition-grid"', false);
});

describe('admin', function () {
    beforeEach(function () {
        $this->actingAs(User::factory()->admin()->create());
    });

    it('saves only the ticked nutrient', function () {
        $category = nutritionCategory();

        Livewire::test(CreateMenuItem::class)
            ->assertFormFieldHidden('nutrition.protein')
            ->fillForm([
                'name' => 'Pan-Seared Chicken Breast',
                'slug' => 'pan-seared-chicken-breast',
                'prices' => [['label' => null, 'label_id' => null, 'price' => 85]],
                'category_type' => 'food',
                'category_id' => $category->id,
                'is_available' => 1,
                'is_active' => 1,
                'nutrition_enabled.protein' => true,
            ])
            ->assertFormFieldVisible('nutrition.protein')
            ->assertFormFieldHidden('nutrition.calories')
            ->fillForm(['nutrition.protein' => 15])
            ->call('create')
            ->assertHasNoFormErrors();

        expect(MenuItem::first()->nutrition)->toBe(['protein' => 15]);
    });

    it('requires a value for a ticked nutrient', function () {
        $category = nutritionCategory();

        Livewire::test(CreateMenuItem::class)
            ->fillForm([
                'name' => 'Toast',
                'slug' => 'toast',
                'prices' => [['label' => null, 'label_id' => null, 'price' => 20]],
                'category_type' => 'food',
                'category_id' => $category->id,
                'is_available' => 1,
                'is_active' => 1,
                'nutrition_enabled.fat' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['nutrition.fat' => 'required']);
    });

    it('pre-ticks stored nutrients and clears them when unticked', function () {
        $item = chickenBreast(['protein' => 15, 'calories' => 300]);

        Livewire::test(EditMenuItem::class, ['record' => $item->getRouteKey()])
            ->assertSchemaStateSet([
                'nutrition_enabled.protein' => true,
                'nutrition_enabled.calories' => true,
                'nutrition_enabled.carbs' => false,
            ])
            ->fillForm(['nutrition_enabled.calories' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        expect($item->fresh()->nutrition)->toBe(['protein' => 15]);

        Livewire::test(EditMenuItem::class, ['record' => $item->getRouteKey()])
            ->fillForm(['nutrition_enabled.protein' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        expect($item->fresh()->nutrition)->toBeNull();
    });
});
