<?php

namespace App\Providers;

use App\Models\Daftar;
use App\Models\Negara;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('kelola-daftar', function (User $user, Daftar $daftar) {
            return $user->isAdmin() || $user->id === $daftar->user_id;
        });

        Gate::define('kelola-negara', function (User $user, Negara $negara) {
            return $user->isAdmin() || $user->id === $negara->daftar->user_id;
        });
    }
}
