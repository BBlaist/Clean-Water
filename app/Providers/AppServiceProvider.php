<?php

namespace App\Providers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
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
        Gate::define('access-customer-support', static fn (User $user): bool => $user->role === 'support');
        Gate::define('access-admin', static fn (User $user): bool => $user->role === 'admin');

        View::composer('components.donation-popup', function ($view): void {
            $view->with(
                'projects',
                Project::orderBy('created_at')->get()
            );
        });
    }
}
