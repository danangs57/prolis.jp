<?php

use Illuminate\Support\Facades\Route;

Route::prefix('auth')->as('auth.')->group(function () {
    Route::get('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');
    Route::post('/login-process', [App\Http\Controllers\AuthController::class, 'login_process'])->name('login_process');
    Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
});
Route::prefix('admin')->as('admin.')->group(function () {
    Route::group(['middleware' => "admin_auth"], function () {
        Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('building', App\Http\Controllers\Admin\BuildingController::class)->except(['show', 'delete']);
        Route::resource('building_room', App\Http\Controllers\Admin\BuildingRoomController::class)->except(['show', 'delete']);
        Route::resource('owner', App\Http\Controllers\Admin\OwnerController::class)->except(['show', 'delete']);
        Route::prefix('building_room')->as('building_room.')->group(function () {
            Route::post('/{building_room_encrypt_id}/status_change', [App\Http\Controllers\Admin\BuildingRoomController::class, 'status_change'])->name('status_change');
            Route::post('/memo/{building_room_encrypt_id}/create', [App\Http\Controllers\Admin\BuildingRoomController::class, 'memo_create'])->name('memo.create');
            Route::post('/memo/{building_room_memo_encrypt_id}/save', [App\Http\Controllers\Admin\BuildingRoomController::class, 'memo_save'])->name('memo.save');
            Route::post('/memo/{building_room_memo_encrypt_id}/delete', [App\Http\Controllers\Admin\BuildingRoomController::class, 'memo_delete'])->name('memo.delete');

            Route::post('/{building_room_encrypt_id}/reminder_toggle', [App\Http\Controllers\Admin\BuildingRoomController::class, 'reminder_toggle'])->name('reminder_toggle');
            Route::post('/{building_room_encrypt_id}/list_memo_create', [App\Http\Controllers\Admin\BuildingRoomController::class, 'list_memo_create'])->name('list_memo_create');
        });

        Route::prefix('building_import')->as('building_import.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\BuildingImportController::class, 'index'])->name('index');
            Route::post('/import', [App\Http\Controllers\Admin\BuildingImportController::class, 'import'])->name('import');
            Route::post('/store', [App\Http\Controllers\Admin\BuildingImportController::class, 'store'])->name('store');
        });

        Route::get('/loan_system', [App\Http\Controllers\Admin\LoanSystemController::class, 'index'])->name('loan_system');
    });
});
