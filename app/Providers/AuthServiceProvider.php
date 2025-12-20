<?php

namespace App\Providers;

use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use App\Policies\UserPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\AdminPolicy;
use App\Policies\TaskPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     */
    protected $policies = [
        Task::class => TaskPolicy::class,
        User::class=>UserPolicy::class,
        Project::class=>ProjectPolicy::class,
        Admin::class=>AdminPolicy::class
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
        Gate::define('admin-access', function (User $user) {
            return $user->isAdmin();
        });
    }
}
