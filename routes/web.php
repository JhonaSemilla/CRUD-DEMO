<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;

// Redirect home to products page
Route::get('/', function () {
    return redirect('/products');
});

// -------------------------------------------------------------------------
// ADMIN ROUTES (only admin users can access)
// -------------------------------------------------------------------------
Route::middleware(['auth', 'verified', 'is_admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');
});

// -------------------------------------------------------------------------
// USER ROUTES (any authenticated & verified user)
// -------------------------------------------------------------------------
Route::middleware(['auth', 'verified'])->group(function () {

    // Products CRUD
    Route::resource('products', ProductController::class);

    // Dashboard (normal users)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

});

// Authentication / Email verification routes from Breeze
require __DIR__.'/auth.php';
