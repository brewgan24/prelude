<?php

use App\Filament\Resources\ActivityLogs\ActivityLogResource;
use App\Filament\Resources\ActivityLogs\Pages\ListActivityLogs;
use App\Models\ActivityLog;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create(['name' => 'Ada Admin']);

    $this->created = ActivityLog::create(['user_id' => $this->admin->id, 'action' => 'created', 'model_type' => 'MenuItem', 'model_id' => 1, 'details' => 'Burger']);
    $this->deleted = ActivityLog::create(['user_id' => $this->admin->id, 'action' => 'deleted', 'model_type' => 'Category', 'model_id' => 2, 'details' => 'Desserts']);
});

it('lists activity logs for admins', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListActivityLogs::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$this->created, $this->deleted])
        ->assertSee('Ada Admin');
});

it('filters activity logs by action', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListActivityLogs::class)
        ->filterTable('action', 'deleted')
        ->assertCanSeeTableRecords([$this->deleted])
        ->assertCanNotSeeTableRecords([$this->created]);
});

it('is read only', function () {
    $this->actingAs($this->admin);

    expect(ActivityLogResource::canCreate())->toBeFalse()
        ->and(ActivityLogResource::canEdit($this->created))->toBeFalse()
        ->and(ActivityLogResource::canDelete($this->created))->toBeFalse()
        ->and(ActivityLogResource::hasPage('create'))->toBeFalse();
});

it('forbids non-admins from the activity log', function () {
    $this->actingAs(User::factory()->create())
        ->get('/admin/activity-logs')
        ->assertForbidden();
});

it('links the dashboard widget to the activity log', function () {
    $this->actingAs($this->admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee(ActivityLogResource::getUrl(), false)
        ->assertDontSee('href="#"', false);
});
