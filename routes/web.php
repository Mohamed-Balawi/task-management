<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::prefix('cms/admin')->middleware(['auth', 'active'])->group(function () {

    Route::get('', [DashboardController::class, 'index'])->name('parent');

    Route::resource('tasks', TaskController::class);

    Route::resource('users', UserController::class);

    Route::post('tasks_update/{id}', [TaskController::class, 'update'])
        ->name('tasks_update');

    Route::get('tasks/trashed', [TaskController::class, 'trashed'])
        ->name('tasks.trashed');

    Route::post('tasks/{id}/restore', [TaskController::class, 'restore'])
        ->name('tasks.restore');

    Route::delete('tasks/{id}/force-delete', [TaskController::class, 'forceDelete'])
        ->name('tasks.forceDelete');

});
