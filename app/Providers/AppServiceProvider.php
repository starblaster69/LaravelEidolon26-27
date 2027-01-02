<?php

namespace App\Providers;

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
        Gate::define('admin', function (User $user) {
//            return true;
            return $user->id === 3; //if the logged in user's id === what is there then they are an admin
            //return $user->role === 'admin'; //same as above but add a role field to users table to track it
        });

        Gate::define('view-content', function (User $user, int $id, string $availability) {
            if($user->id === $id) {
                return true;
            } elseif ($availability === "public") {
                return true;
            }
            return false;
        });
    }
}
