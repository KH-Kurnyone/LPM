<?php

namespace App\Providers;

use app\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Gate::define('administrator', function(User $user) {
            return $user->role === 'administrator';
        });

        Gate::define('petugas', function(User $user) {
            return $user->role === 'petugas';
        });
    }
}
