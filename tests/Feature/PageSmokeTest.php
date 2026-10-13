<?php

use App\Enums\MyobSubCategory;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\DietaryBadge;
use App\Models\MenuItem;
use App\Models\User;

/**
 * Renders every page with realistic data so strict mode (lazy loading,
 * missing attributes) surfaces problems before production does.
 */
beforeEach(function () {
    $badge = DietaryBadge::create(['name' => 'Vegetarian', 'code' => 'V', 'color' => '#16a34a']);
    $myob = Category::create(['name' => 'MYOB', 'slug' => 'myob', 'type' => 'food', 'is_active' => true, 'sort_order' => 1]);
    $coffee = Category::create(['name' => 'Coffee', 'slug' => 'coffee', 'type' => 'drink', 'is_active' => true]);

    $egg = MenuItem::create([
        'name' => 'Poached Egg', 'slug' => 'poached-egg', 'price' => 12, 'category_id' => $myob->id,
        'sub_category' => MyobSubCategory::Eggs, 'type' => 'food', 'is_active' => true, 'is_available' => true,
        'is_recommended' => 'chef_recommendation', 'nutrition' => ['protein' => 6], 'views' => 3,
    ]);
    $egg->dietaryBadges()->attach($badge->id);

    MenuItem::create([
        'name' => 'Latte', 'slug' => 'latte', 'price' => 40, 'category_id' => $coffee->id,
        'type' => 'drink', 'is_active' => true, 'is_available' => false, 'is_recommended' => 'member_choice',
    ]);

    $this->admin = User::factory()->admin()->create();
    ActivityLog::create(['user_id' => $this->admin->id, 'action' => 'created', 'model_type' => 'MenuItem', 'model_id' => $egg->id, 'details' => 'Poached Egg']);
});

it('renders customer pages', function (string $url) {
    $this->get($url)->assertOk();
})->with([
    'food book' => '/menu?tab=food',
    'drink book' => '/menu?tab=drink',
    'detail' => '/menu/poached-egg',
]);

it('renders admin pages', function (string $url) {
    $url = str_replace(
        ['{item}', '{category}', '{badge}'],
        [MenuItem::first()->id, Category::first()->id, DietaryBadge::first()->id],
        $url,
    );

    $this->actingAs($this->admin)->get($url)->assertOk();
})->with([
    'dashboard' => '/admin',
    'menu items' => '/admin/menu-items',
    'create menu item' => '/admin/menu-items/create',
    'edit menu item' => '/admin/menu-items/{item}/edit',
    'categories' => '/admin/categories',
    'create category' => '/admin/categories/create',
    'edit category' => '/admin/categories/{category}/edit',
    'badges' => '/admin/dietary-badges',
    'create badge' => '/admin/dietary-badges/create',
    'edit badge' => '/admin/dietary-badges/{badge}/edit',
    'activity logs' => '/admin/activity-logs',
]);
