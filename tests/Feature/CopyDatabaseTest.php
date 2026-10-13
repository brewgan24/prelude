<?php

use App\Enums\MyobSubCategory;
use App\Models\Category;
use App\Models\DietaryBadge;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

/**
 * Builds a migrated SQLite file with sample data to act as the copy source.
 */
function makeSourceDatabase(): string
{
    $path = storage_path('framework/testing/copy-source-'.uniqid().'.sqlite');
    @mkdir(dirname($path), 0777, true);
    touch($path);

    config(['database.connections.source_fixture' => [
        'driver' => 'sqlite', 'database' => $path, 'prefix' => '', 'foreign_key_constraints' => true,
    ]]);

    Artisan::call('migrate', ['--database' => 'source_fixture', '--force' => true]);

    $default = config('database.default');
    config(['database.default' => 'source_fixture']);

    $admin = User::factory()->admin()->create(['email' => 'admin@example.com']);
    $category = Category::create(['name' => 'MYOB', 'slug' => 'myob', 'type' => 'food', 'is_active' => true]);
    $badge = DietaryBadge::create(['name' => 'Vegan', 'code' => 'VG', 'color' => '#16a34a']);
    $item = MenuItem::create([
        'name' => 'Sourdough', 'slug' => 'sourdough', 'price' => 15, 'category_id' => $category->id,
        'sub_category' => MyobSubCategory::Carbs, 'type' => 'food', 'is_active' => true, 'is_available' => true,
        'nutrition' => ['protein' => 6, 'carbs' => 30],
    ]);
    $item->dietaryBadges()->attach($badge->id);

    // Gap in ids must survive the copy.
    Category::create(['name' => 'Gone', 'slug' => 'gone', 'type' => 'drink'])->delete();
    Category::create(['name' => 'Coffee', 'slug' => 'coffee', 'type' => 'drink', 'is_active' => true]);

    config(['database.default' => $default]);
    DB::purge('source_fixture');

    return $path;
}

afterEach(function () {
    foreach (glob(storage_path('framework/testing/copy-source-*.sqlite')) as $file) {
        @unlink($file);
    }
});

it('copies all application data with the same ids', function () {
    $path = makeSourceDatabase();

    // Existing target rows are replaced.
    Category::create(['name' => 'Old', 'slug' => 'old', 'type' => 'food']);

    $this->artisan('app:copy-database', ['--from' => $path, '--force' => true])
        ->assertSuccessful();

    expect(User::count())->toBe(1)
        ->and(User::first()->is_admin)->toBeTrue()
        ->and(Category::orderBy('id')->pluck('slug', 'id')->all())->toBe([1 => 'myob', 3 => 'coffee'])
        ->and(MenuItem::first()->nutrition)->toBe(['protein' => 6, 'carbs' => 30])
        ->and(MenuItem::first()->sub_category)->toBe(MyobSubCategory::Carbs)
        ->and(MenuItem::first()->dietaryBadges->pluck('code')->all())->toBe(['VG'])
        ->and(Category::where('slug', 'old')->exists())->toBeFalse();

    // New rows continue after the copied ids.
    expect(Category::create(['name' => 'New', 'slug' => 'new', 'type' => 'food'])->id)->toBeGreaterThan(3);
});

it('fails when the source file does not exist', function () {
    $this->artisan('app:copy-database', ['--from' => 'missing.sqlite', '--force' => true])
        ->assertFailed();
});

it('asks for confirmation before replacing data', function () {
    $path = makeSourceDatabase();
    Category::create(['name' => 'Keep', 'slug' => 'keep', 'type' => 'food']);

    $this->artisan('app:copy-database', ['--from' => $path])
        ->expectsConfirmation('All existing rows in the target tables will be replaced. Continue?', 'no')
        ->assertFailed();

    expect(Category::pluck('slug')->all())->toBe(['keep']);
});
