<?php

use App\Http\Controllers\LocaleController;
use App\Livewire\Public\Menu\Index as MenuIndex;
use App\Livewire\Public\Menu\Show as MenuShow;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Route;

// Route Model Binding: resolve by slug
Route::bind('menuItem', function ($value) {
    return MenuItem::where('slug', $value)->firstOrFail();
});

Route::prefix('menu')->name('public.menu.')->group(function () {
    Route::get('/', MenuIndex::class)->name('index');
    Route::get('/{menuItem}', MenuShow::class)->name('show');
});

Route::get('/locale/{locale}', LocaleController::class)->name('locale.switch');

Route::redirect('/', '/menu');
