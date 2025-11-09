<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TasksController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function() {
    Route::post('login', [AuthController::class, 'login'])->name('login');
});

Route::middleware('auth:api')->group(function (){
    Route::prefix('auth')
        ->name('auth.')
        ->group(function () {
            Route::post('logout', [AuthController::class, 'logout'])->name('logout');
            Route::post('refresh', [AuthController::class, 'refresh'])->name('refresh');
            Route::post('me', [AuthController::class, 'me'])->name('me');
        });
    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/{task}', [TasksController::class, 'show'])->name('show');
        Route::put('/{task}', [TasksController::class, 'update'])->name('update');
        Route::delete('/{task}', [TasksController::class, 'destroy'])->name('destroy');
    });
    Route::prefix('projects')->name('projects.')->group(function () {
        Route::get('/{project}/tasks', [TasksController::class, 'getProjectTasks'])->name('getProjectTasks');
        Route::post('/{project}/tasks', [TasksController::class, 'createProjectTask'])->name('createProjectTask');
    });
});
