<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Game;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Optional: binding untuk game bisa pakai ID atau code
        \Illuminate\Support\Facades\Route::bind('game', function ($value) {
            if (is_numeric($value)) {
                return Game::findOrFail($value);
            }
            return Game::where('code', $value)->firstOrFail();
        });
    }
}
