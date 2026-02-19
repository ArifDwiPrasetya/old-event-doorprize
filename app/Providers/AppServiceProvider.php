<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Biarkan kosong jika tidak mendaftarkan apa pun ke Container
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Hapus $this->register(); karena Laravel memanggilnya otomatis sebelumnya

        Gate::define('superadmin-only', function (User $user) {
            return $user->role === 'superadmin';
        });
    }
}
