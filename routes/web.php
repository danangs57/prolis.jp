<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\Hp\TopController::class, 'index'])->name('index');
Route::resource('agent', App\Http\Controllers\Admin\AgentController::class)->except(['show', 'delete']);
