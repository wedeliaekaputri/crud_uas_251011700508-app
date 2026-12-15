<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Tanpa Login)
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/menu', [PublicController::class, 'menu'])->name('menu');
Route::get('/menu/{menu}', [PublicController::class, 'menuDetail'])->name('menu.detail');
Route::get('/career', [CareerController::class, 'publicIndex'])->name('career');

// Login & Logout Manual
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin (Wajib Login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [MenuController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [MenuController::class, 'dashboard']);

    // Manajemen Data Menu
    Route::get('/menus/export-pdf', [MenuController::class, 'exportPdf'])->name('menus.pdf');
    Route::resource('menus', MenuController::class);

    // Manajemen Data Users
    Route::get('/users/export-pdf', [MenuController::class, 'exportUsersPdf'])->name('users.pdf');
    Route::get('/users', [MenuController::class, 'users'])->name('users.index');
    Route::get('/users/create', [MenuController::class, 'createUser'])->name('users.create');
    Route::post('/users', [MenuController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [MenuController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [MenuController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [MenuController::class, 'destroyUser'])->name('users.destroy');

    // Manajemen Data Career (CRUD)
    Route::resource('careers', CareerController::class)->except(['show']);
});
