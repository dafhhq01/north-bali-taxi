<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Tambahkan baris ini untuk memberi tahu path public baru di Hostinger
        // $this->app->usePublicPath(base_path('../public_html'));
        
        // JIKA domain kamu mengarah ke folder default domain temporer Hostinger, gunakan baris ini:
        // $this->app->usePublicPath(base_path('../'));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}