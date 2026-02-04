<?php

use Illuminate\Support\Facades\Route;

Route::prefix('auth')->as('auth.')->group(function () {
    Route::get('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');
    Route::post('/login-process', [App\Http\Controllers\AuthController::class, 'login_process'])->name('login_process');
    Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
});
Route::prefix('admin')->as('admin.')->group(function () {
    Route::group(['middleware' => ['admin_auth', 'refresh_admin_activity']], function () {
        Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::post('/heartbeat', App\Http\Controllers\Admin\HeartbeatController::class)->name('heartbeat');
            Route::get('/building/{building_encrypt_id}/download', [App\Http\Controllers\Admin\BuildingController::class, 'download'])->name('building.download');
            Route::get('/building/{building_encrypt_id}/import-files/{file_encrypt_id}', [App\Http\Controllers\Admin\BuildingController::class, 'downloadImportFile'])->name('building.import_files.download');
            Route::resource('building', App\Http\Controllers\Admin\BuildingController::class)->except(['show', 'delete']);
        Route::resource('building_room', App\Http\Controllers\Admin\BuildingRoomController::class)->except(['show', 'delete']);
        Route::get('/owner/export', [App\Http\Controllers\Admin\OwnerController::class, 'export'])->name('owner.export');
        Route::resource('owner', App\Http\Controllers\Admin\OwnerController::class)->except(['show', 'delete']);

        Route::prefix('building_room')->as('building_room.')->group(function () {
            Route::post('/{building_room_encrypt_id}/status_change', [App\Http\Controllers\Admin\BuildingRoomController::class, 'status_change'])->name('status_change');
            Route::get('/{building_room_encrypt_id}/{owner_encrypt_id}/owner_change', [App\Http\Controllers\Admin\BuildingRoomController::class, 'owner_change'])->name('owner_change');
            Route::post('/memo/{building_room_encrypt_id}/create', [App\Http\Controllers\Admin\BuildingRoomController::class, 'memo_create'])->name('memo.create');
            Route::post('/memo/{building_room_memo_encrypt_id}/save', [App\Http\Controllers\Admin\BuildingRoomController::class, 'memo_save'])->name('memo.save');
            Route::post('/memo/{building_room_memo_encrypt_id}/delete', [App\Http\Controllers\Admin\BuildingRoomController::class, 'memo_delete'])->name('memo.delete');
            Route::post('/memo/{building_room_memo_encrypt_id}/pin-toggle', [App\Http\Controllers\Admin\BuildingRoomController::class, 'memo_pin_toggle'])->name('memo.pin_toggle');
            Route::post('/memo/latest-list', [App\Http\Controllers\Admin\BuildingRoomController::class, 'memo_latest_list'])->name('memo.latest_list');

            Route::post('/{building_room_encrypt_id}/reminder_toggle', [App\Http\Controllers\Admin\BuildingRoomController::class, 'reminder_toggle'])->name('reminder_toggle');
            Route::get('/memo/{building_room_encrypt_id}/list_memo_create', [App\Http\Controllers\Admin\BuildingRoomController::class, 'list_memo_create'])->name('list_memo_create');

            Route::prefix('reminder')->as('reminder.')->group(function () {
                Route::post('/{building_room_encrypt_id}/show', [App\Http\Controllers\Admin\BuildingRoomReminderController::class, 'show'])->name('show');
                Route::post('/{building_room_encrypt_id}/create', [App\Http\Controllers\Admin\BuildingRoomReminderController::class, 'create'])->name('create');

                Route::post('/{reminder_encrypt_id}/complete', [App\Http\Controllers\Admin\BuildingRoomReminderController::class, 'complete'])->name('complete');

                Route::post('/{reminder_encrypt_id}/delete', [App\Http\Controllers\Admin\BuildingRoomReminderController::class, 'delete'])->name('delete');

                Route::post('/footer_list', [App\Http\Controllers\Admin\BuildingRoomReminderController::class, 'footer_list'])->name('footer_list');
            });
        });

        Route::get('/loan_system', [App\Http\Controllers\Admin\LoanSystemController::class, 'index'])->name('loan_system');

        Route::post('/admin-monthly-sales', [App\Http\Controllers\Admin\AdminController::class, 'updateMonthlySales'])->name('monthly_sales.update');
        Route::post('/admin-monthly-contracts', [App\Http\Controllers\Admin\AdminController::class, 'updateMonthlyContracts'])->name('monthly_contracts.update');
        Route::post('/admin-monthly-contracts/hide-before', [App\Http\Controllers\Admin\AdminController::class, 'hideContractsBefore'])->name('monthly_contracts.hide_before');
        Route::post('/admin-monthly-contracts/reset-hidden', [App\Http\Controllers\Admin\AdminController::class, 'resetContractsHidden'])->name('monthly_contracts.reset_hidden');
        Route::post('/contract-display-settings', [App\Http\Controllers\Admin\AdminController::class, 'updateContractDisplaySetting'])->name('contract_display_settings.update');
        Route::post('/admin/{admin_encrypt_id}/toggle-hidden', [App\Http\Controllers\Admin\AdminController::class, 'toggleHidden'])->name('admin.toggle_hidden');
        Route::prefix('building_import')->as('building_import.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\BuildingImportController::class, 'index'])->name('index');
            Route::post('/import', [App\Http\Controllers\Admin\BuildingImportController::class, 'import'])->name('import');
            Route::post('/store', [App\Http\Controllers\Admin\BuildingImportController::class, 'store'])->name('store');
            Route::post('/preview-download', [App\Http\Controllers\Admin\BuildingImportController::class, 'previewDownload'])->name('preview_download');

            Route::get('/pdf_get', [App\Http\Controllers\Admin\BuildingImportController::class, 'pdf_get'])->name('pdf_get');
        });

        Route::resource('admin', App\Http\Controllers\Admin\AdminController::class)->except(['show', 'delete']);
    });
});
Route::get('/phpinfo', function () {
    phpinfo();
});
