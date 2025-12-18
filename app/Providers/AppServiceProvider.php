<?php

namespace App\Providers;

use App\Models\TaskDependency;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            TaskDependency::ensureStorage();
        } catch (\Throwable $e) {
            // During installation the database might not be ready yet.
        }
    }
}
