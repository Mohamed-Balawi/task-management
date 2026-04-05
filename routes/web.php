<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::prefix('cms/admin/')->group(
    function () {
        // Route::view('', 'cms.parent')->name('parent');
        Route::view('', 'cms.temp')->name('parent');;
        Route::resource('tasks', TaskController::class);
        Route::post('tasks_update/{id}', [TaskController::class, 'update'])->name('tasks_update');
        Route::get('/cms/admin/tasks/trashed', [TaskController::class, 'trashed'])->name('tasks.trashed');

Route::post('/cms/admin/tasks/{id}/restore', [TaskController::class, 'restore'])->name('tasks.restore');

Route::delete('/cms/admin/tasks/{id}/force-delete', [TaskController::class, 'forceDelete'])->name('tasks.forceDelete');
    }
);
