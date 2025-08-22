<?php

use Illuminate\Support\Facades\Route;

use Inertia\Inertia;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuItemController;
use App\Models\MenuType;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('menumanager', function () {
    return Inertia::render('MenuManager', [
        'sidebarMenu' => MenuType::where('slug', 'sidebar-menu')
            ->with(['menuItems' => fn ($query) => $query->orderBy('order')])
            ->first(),
    ]);
})->middleware(['auth', 'verified'])->name('menumanager');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('menu-items', [MenuItemController::class, 'store'])->name('menu-items.store');
    Route::put('menu-items/{menuItem}', [MenuItemController::class, 'update'])->name('menu-items.update');
    Route::delete('menu-items/{menuItem}', [MenuItemController::class, 'destroy'])->name('menu-items.destroy');
    Route::post('menu-items/reorder', [MenuItemController::class, 'reorder'])->name('menu-items.reorder');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
