<?php

use App\Http\Controllers\Api\MenuApiController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [MenuApiController::class, 'register']);
Route::post('/login', [MenuApiController::class, 'login']);

Route::prefix('menus')->group(function () {
    Route::get('/', [MenuApiController::class, 'menusIndex']);
    Route::get('/{menu}', [MenuApiController::class, 'menusShow']);
    Route::post('/', [MenuApiController::class, 'menusStore']);
    Route::put('/{menu}', [MenuApiController::class, 'menusUpdate']);
    Route::patch('/{menu}', [MenuApiController::class, 'menusUpdate']);
    Route::delete('/{menu}', [MenuApiController::class, 'menusDestroy']);
});

Route::prefix('users')->group(function () {
    Route::get('/', [MenuApiController::class, 'usersIndex']);
    Route::get('/{user}', [MenuApiController::class, 'usersShow']);
    Route::post('/', [MenuApiController::class, 'usersStore']);
    Route::put('/{user}', [MenuApiController::class, 'usersUpdate']);
    Route::patch('/{user}', [MenuApiController::class, 'usersUpdate']);
    Route::delete('/{user}', [MenuApiController::class, 'usersDestroy']);
});
