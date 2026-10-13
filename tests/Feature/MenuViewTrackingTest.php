<?php

use App\Livewire\Public\Menu\Index;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\MenuItem;
use Livewire\Livewire;

beforeEach(function () {
    $this->category = Category::create(['name' => 'Mains', 'slug' => 'mains', 'type' => 'food', 'is_active' => true]);
    $this->item = MenuItem::create([
        'name' => 'Burger', 'slug' => 'burger', 'price' => 50, 'category_id' => $this->category->id,
        'type' => 'food', 'is_active' => true, 'is_available' => true,
    ]);
});

it('counts a view when the item modal is opened', function () {
    $logsBefore = ActivityLog::count();

    Livewire::test(Index::class)->call('recordView', $this->item->id);

    expect($this->item->fresh()->views)->toBe(1)
        ->and(ActivityLog::count())->toBe($logsBefore);
});

it('counts a view only once per session within 30 minutes', function () {
    $component = Livewire::test(Index::class);

    $component->call('recordView', $this->item->id);
    $component->call('recordView', $this->item->id);

    expect($this->item->fresh()->views)->toBe(1);

    $this->travel(31)->minutes();
    $component->call('recordView', $this->item->id);

    expect($this->item->fresh()->views)->toBe(2);
});

it('ignores views for inactive items', function () {
    $this->item->update(['is_active' => false]);

    Livewire::test(Index::class)->call('recordView', $this->item->id);

    expect($this->item->fresh()->views)->toBe(0);
});

it('sends the item id to the modal', function () {
    $this->get(route('public.menu.index'))
        ->assertOk()
        ->assertSee('id: '.$this->item->id.',', false);
});
