<?php

use App\Models\User;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

it('lets admins into the panel', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get('/admin')
        ->assertOk();
});

it('serves admin fonts and avatars locally instead of from external hosts', function () {
    $response = $this->actingAs(User::factory()->admin()->create(['name' => 'Ada Lovelace']))
        ->get('/admin')
        ->assertOk()
        ->assertSee(asset('fonts/poppins/index.css'), false)
        ->assertDontSee('fonts.bunny.net', false)
        ->assertDontSee('ui-avatars.com', false);

    preg_match('/data:image\/svg\+xml;base64,([A-Za-z0-9+\/=]+)/', $response->getContent(), $matches);

    expect($matches)->not->toBeEmpty()
        ->and(base64_decode($matches[1]))->toContain('>AL</text>');
});

it('forbids non-admin users from the panel', function () {
    $this->actingAs(User::factory()->create())
        ->get('/admin')
        ->assertForbidden();
});

it('forbids non-admins even in production', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->actingAs(User::factory()->create())
        ->get('/admin/menu-items')
        ->assertForbidden();
});

it('redirects guests to the login page', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

it('does not allow is_admin to be mass assigned', function () {
    expect((new User)->isFillable('is_admin'))->toBeFalse();

    // Development: strict mode reports the attempt loudly.
    expect(fn () => User::create([
        'name' => 'Guest',
        'email' => 'guest@example.com',
        'password' => 'secret-password',
        'is_admin' => true,
    ]))->toThrow(MassAssignmentException::class);

    // Production: the attribute is silently discarded.
    Model::preventSilentlyDiscardingAttributes(false);

    $user = User::create([
        'name' => 'Guest',
        'email' => 'guest@example.com',
        'password' => 'secret-password',
        'is_admin' => true,
    ]);

    expect($user->fresh()->is_admin)->toBeFalse();
});

it('promotes an existing user with the make-admin command', function () {
    $user = User::factory()->create(['email' => 'staff@example.com']);

    $this->artisan('app:make-admin', ['email' => 'STAFF@example.com'])
        ->assertSuccessful();

    expect($user->fresh()->is_admin)->toBeTrue();
});

it('creates a new admin with the make-admin command', function () {
    $this->artisan('app:make-admin', [
        'email' => 'owner@example.com',
        '--name' => 'Owner',
        '--password' => 'super-secret',
    ])->assertSuccessful();

    $user = User::where('email', 'owner@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->is_admin)->toBeTrue()
        ->and(Hash::check('super-secret', $user->password))->toBeTrue();
});

it('rejects a short password for a new admin', function () {
    $this->artisan('app:make-admin', [
        'email' => 'owner@example.com',
        '--name' => 'Owner',
        '--password' => 'short',
    ])->assertFailed();

    expect(User::count())->toBe(0);
});
