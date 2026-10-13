<?php

use App\Models\Category;
use App\Models\MenuItem;

it('includes the AR not supported alert in the menu book', function (string $locale, string $title, string $button) {
    $category = Category::create(['name' => 'Mains', 'slug' => 'mains', 'type' => 'food', 'is_active' => true]);
    MenuItem::create([
        'name' => 'Burger', 'slug' => 'burger', 'price' => 50, 'category_id' => $category->id,
        'type' => 'food', 'is_active' => true, 'is_available' => true, 'model_glb' => 'menu-models/glb/burger.glb',
    ]);

    $this->withSession(['locale' => $locale])
        ->get(route('public.menu.index'))
        ->assertOk()
        ->assertSee('role="alertdialog"', false)
        ->assertSee('x-on:ar-status="onArStatus($event)"', false)
        ->assertSee($title)
        ->assertSee($button);
})->with([
    'en' => ['en', 'AR Not Supported', 'View 3D in full screen'],
    'id' => ['id', 'AR Tidak Didukung', 'Lihat 3D layar penuh'],
]);

it('redirects the home page to the menu', function () {
    $this->get('/')->assertRedirect('/menu');
});

it('renders the public menu page', function () {
    $this->get(route('public.menu.index'))
        ->assertOk()
        ->assertSee('Prelude');
});

it('renders a single language toggle pointing to the other locale', function () {
    $html = $this->get(route('public.menu.index'))->getContent();

    expect(substr_count($html, 'class="locale-toggle"'))->toBe(1)
        ->and($html)->toContain('href="'.route('locale.switch', 'id').'"')
        ->and($html)->toMatch('/class="locale-toggle"[^>]*>EN<\/a>/');

    $html = $this->withSession(['locale' => 'id'])->get(route('public.menu.index'))->getContent();

    expect($html)->toContain('href="'.route('locale.switch', 'en').'"')
        ->and($html)->toMatch('/class="locale-toggle"[^>]*>ID<\/a>/');
});
