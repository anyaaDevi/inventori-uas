<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| LANDING
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (!auth()->check()) {
        return view('landing');
    }

    return auth()->user()->is_admin
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.dashboard');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER (ADMIN + USER)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |---------------------------
    | USER DASHBOARD
    |---------------------------
    */
    Route::get('/home', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    /*
    |---------------------------
    | ITEM (USER: VIEW ONLY)
    |---------------------------
    */
    Route::resource('items', ItemController::class)
        ->only(['index', 'show']);

    /*
    |---------------------------
    | USER PROFILE
    |---------------------------
    */
    Route::get('/profile', [ProfileController::class,'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class,'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class,'destroy'])
        ->name('profile.destroy');

    /*
    |---------------------------
    | TRANSAKSI BARANG KELUAR
    |---------------------------
    */
    Route::post('/stock/out', [StockTransactionController::class, 'storeOut'])
        ->name('stock.out');
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','admin'])->prefix('admin')->group(function () {

    /*
    |---------------------------
    | ADMIN DASHBOARD
    |---------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    /*
    |---------------------------
    | ITEM MANAGEMENT
    |---------------------------
    */
    Route::resource('items', ItemController::class)
        ->except(['index','show']);

    Route::get('/items-pdf', [ItemController::class, 'pdf'])
        ->name('items.pdf');

    /*
    |---------------------------
    | USER MANAGEMENT
    |---------------------------
    */
    Route::resource('users', AdminUserController::class)
        ->names('admin.users');

    /*
    |---------------------------
    | ACTIVITY LOG
    |---------------------------
    */
    Route::get('/activity-logs', [ActivityLogController::class,'index'])
        ->name('activity.logs');

    /*
    |---------------------------
    | REPORT
    |---------------------------
    */
    Route::get('/reports', [ReportController::class,'index'])
        ->name('reports.index');

    Route::get('/reports/pdf', [ReportController::class,'pdf'])
        ->name('reports.pdf');
});

require __DIR__.'/auth.php';
