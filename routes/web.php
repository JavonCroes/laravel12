<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Open\ProjectController as OpenProjectController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});


Route::view('/admin', 'layouts.layoutadmin')->name('admin.home');

// Public pages
Route::view('/', 'layouts.layoutpublic')->name('home');
Route::get('/projects', [OpenProjectController::class, 'index'])->name('open.projects.index');

// Admin
Route::prefix('admin')->group(function () {
    // Projects
    Route::resource('projects', AdminProjectController::class);
    Route::get('projects/{project}/delete', [AdminProjectController::class, 'delete'])->name('projects.delete');

    // Tasks with permission middleware per action
    Route::get('tasks', [App\Http\Controllers\Admin\TaskController::class, 'index'])
        ->name('tasks.index')
        ->middleware(config('opdrachten.tasks_public_index') ? [] : 'permission:index task');
    Route::get('tasks/create', [App\Http\Controllers\Admin\TaskController::class, 'create'])
        ->name('tasks.create')->middleware('permission:create task');
    Route::post('tasks', [App\Http\Controllers\Admin\TaskController::class, 'store'])
        ->name('tasks.store')->middleware('permission:create task');
    Route::get('tasks/{task}', [App\Http\Controllers\Admin\TaskController::class, 'show'])
        ->name('tasks.show')->middleware('permission:show task');
    Route::get('tasks/{task}/edit', [App\Http\Controllers\Admin\TaskController::class, 'edit'])
        ->name('tasks.edit')->middleware('permission:edit task');
    Route::put('tasks/{task}', [App\Http\Controllers\Admin\TaskController::class, 'update'])
        ->name('tasks.update')->middleware('permission:edit task');
    Route::delete('tasks/{task}', [App\Http\Controllers\Admin\TaskController::class, 'destroy'])
        ->name('tasks.destroy')->middleware('permission:delete task');
    Route::get('tasks/{task}/delete', [App\Http\Controllers\Admin\TaskController::class, 'delete'])
        ->name('tasks.delete')->middleware('permission:delete task');
});

require __DIR__.'/auth.php';

