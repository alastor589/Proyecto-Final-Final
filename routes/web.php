<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::post('/pedidos', [StoreController::class, 'storeOrder'])->name('orders.store');
    Route::match(['get', 'post'], '/pedidos/{order}/sync-tryton', [StoreController::class, 'syncOrderFromTryton'])->name('orders.sync.tryton');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/servicios', [AdminController::class, 'storeService'])->name('services.store');
    Route::put('/servicios/{service}', [AdminController::class, 'updateService'])->name('services.update');
    Route::delete('/servicios/{service}', [AdminController::class, 'destroyService'])->name('services.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home');
})->name('dashboard');