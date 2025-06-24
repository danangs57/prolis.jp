<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')->as('admin.')->group(function () {
    Route::prefix('auth')->as('auth.')->group(function () {
        Route::get('/login', [App\Http\Controllers\Management\AuthController::class, 'login'])->name('login');
        Route::post('/login-process', [App\Http\Controllers\Management\AuthController::class, 'login_process'])->name('login_process');
        Route::get('/logout', [App\Http\Controllers\Management\AuthController::class, 'logout'])->name('logout');
    });

    Route::resource('building', App\Http\Controllers\Admin\BuildingController::class)->except(['show', 'delete']);
    Route::resource('building_room', App\Http\Controllers\Admin\BuildingRoomController::class)->except(['show', 'delete']);
    Route::resource('owner', App\Http\Controllers\Admin\OwnerController::class)->except(['show', 'delete']);
    Route::prefix('building_room')->as('building_room.')->group(function () {
        Route::post('/import', [App\Http\Controllers\Admin\BuildingRoomImportController::class, 'import'])->name('import');
    });
});
