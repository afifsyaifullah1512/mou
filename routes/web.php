<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MouController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('mou.index');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route('mou.index');
    })->name('dashboard');

    // ─── MOU: Lihat & Download — semua user ───────────────────────────────
    Route::get('/mou',                [MouController::class, 'index'])->name('mou.index');
    Route::get('/mou/{mou}/download', [MouController::class, 'download'])->name('mou.download');
    Route::get('/mou/{mou}/view',     [MouController::class, 'viewPdf'])->name('mou.view');

    // ─── MOU: CRUD — admin only ───────────────────────────────────────────
    Route::middleware('admin')->group(function () {
        Route::get('/mou/create',       [MouController::class, 'create'])->name('mou.create');
        Route::post('/mou',             [MouController::class, 'store'])->name('mou.store');
        Route::get('/mou/{mou}/edit',   [MouController::class, 'edit'])->name('mou.edit');
        Route::put('/mou/{mou}',        [MouController::class, 'update'])->name('mou.update');
        Route::delete('/mou/{mou}',     [MouController::class, 'destroy'])->name('mou.destroy');

        // Kategori — admin only
        Route::get('/categories',                      [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories',                     [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}',           [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}',        [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::get('/api/categories',                  [CategoryController::class, 'apiList'])->name('categories.api');

        // Manajemen User — admin only
        Route::get('/users',             [UserController::class, 'index'])->name('users.index');
        Route::post('/users',            [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}',      [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}',   [UserController::class, 'destroy'])->name('users.destroy');
    });

    // ─── Profile — semua user ─────────────────────────────────────────────
    Route::get('/profile',           [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',         [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password',[ProfileController::class, 'updatePassword'])->name('profile.password');
});

require __DIR__.'/auth.php';
