<?php

namespace App\Providers;

use App\Models\Task;
use App\Observers\TasksObserver;
use App\Services\Tasks\Interfaces\TasksServiceInterface;
use App\Services\Tasks\TasksService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(TasksServiceInterface::class, TasksService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Task::observe(TasksObserver::class);
    }
}
