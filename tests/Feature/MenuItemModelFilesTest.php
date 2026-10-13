<?php

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

function modelFile(string $path): string
{
    Storage::disk('public')->put($path, 'glTF');

    return $path;
}

function itemWithModels(array $attributes = []): MenuItem
{
    $category = Category::firstOrCreate(
        ['slug' => 'mains'],
        ['name' => 'Mains', 'type' => 'food', 'is_active' => true],
    );

    return MenuItem::create([
        'name' => 'Pan-Seared Chicken Breast',
        'slug' => 'chicken-'.uniqid(),
        'price' => 85,
        'category_id' => $category->id,
        'type' => 'food',
        'is_active' => true,
        'is_available' => true,
        ...$attributes,
    ]);
}

it('deletes the old model file when it is replaced or cleared', function () {
    $item = itemWithModels([
        'model_glb' => modelFile('menu-models/glb/old.glb'),
        'model_usdz' => modelFile('menu-models/usdz/old.usdz'),
    ]);

    $item->update(['model_glb' => modelFile('menu-models/glb/new.glb'), 'model_usdz' => null]);

    Storage::disk('public')->assertMissing('menu-models/glb/old.glb');
    Storage::disk('public')->assertMissing('menu-models/usdz/old.usdz');
    Storage::disk('public')->assertExists('menu-models/glb/new.glb');
});

it('keeps a replaced file that a duplicated item still uses', function () {
    $original = itemWithModels(['model_glb' => modelFile('menu-models/glb/shared.glb')]);
    $copy = $original->replicate();
    $copy->slug = 'chicken-copy';
    $copy->save();

    $original->update(['model_glb' => modelFile('menu-models/glb/new.glb')]);

    Storage::disk('public')->assertExists('menu-models/glb/shared.glb');
});

it('keeps files on soft delete and removes them on force delete', function () {
    $item = itemWithModels(['model_glb' => modelFile('menu-models/glb/item.glb')]);

    $item->delete();
    Storage::disk('public')->assertExists('menu-models/glb/item.glb');

    $item->forceDelete();
    Storage::disk('public')->assertMissing('menu-models/glb/item.glb');
});

it('prunes only unreferenced model files', function () {
    itemWithModels(['model_glb' => modelFile('menu-models/glb/used.glb')]);
    itemWithModels(['model_usdz' => modelFile('menu-models/usdz/trashed.usdz')])->delete();
    modelFile('menu-models/glb/orphan.glb');
    Storage::disk('public')->put('categories/icons/icon.png', 'png');

    $this->artisan('app:prune-menu-models', ['--min-age' => 0])->assertSuccessful();

    Storage::disk('public')->assertMissing('menu-models/glb/orphan.glb');
    Storage::disk('public')->assertExists('menu-models/glb/used.glb');
    Storage::disk('public')->assertExists('menu-models/usdz/trashed.usdz');
    Storage::disk('public')->assertExists('categories/icons/icon.png');
});

it('does not delete anything on a dry run', function () {
    modelFile('menu-models/glb/orphan.glb');

    $this->artisan('app:prune-menu-models', ['--dry-run' => true, '--min-age' => 0])->assertSuccessful();

    Storage::disk('public')->assertExists('menu-models/glb/orphan.glb');
});

it('skips recently uploaded files', function () {
    UploadedFile::fake()->create('fresh.glb', 1)->storeAs('menu-models/glb', 'fresh.glb', 'public');

    $this->artisan('app:prune-menu-models')->assertSuccessful();

    Storage::disk('public')->assertExists('menu-models/glb/fresh.glb');
});

it('configures the self-hosted meshopt decoder for model-viewer', function () {
    expect(public_path('vendor/meshopt/meshopt_decoder.js'))->toBeFile();

    $layout = file_get_contents(resource_path('views/layouts/public.blade.php'));
    $loader = file_get_contents(resource_path('js/model-viewer.js'));

    expect($layout)->toContain("asset('vendor/meshopt/meshopt_decoder.js')")
        ->not->toContain('model-viewer.min.js');
    expect(strpos($loader, 'meshoptDecoderLocation'))
        ->toBeLessThan(strpos($loader, 'model-viewer.min.js'));
});
