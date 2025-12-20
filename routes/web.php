<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('landing');
});

Route::get('/dashboard', [ItemController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// User harus login untuk akses CRUD
Route::middleware(['auth'])->group(function () {

    Route::resource('items', ItemController::class);

    Route::get('/profile', [ProfileController::class,'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class,'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class,'destroy'])->name('profile.destroy');

    Route::get('/items-pdf', [ItemController::class, 'pdf'])
    ->name('items.pdf');

});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', AdminUserController::class);
});

require __DIR__.'/auth.php';
