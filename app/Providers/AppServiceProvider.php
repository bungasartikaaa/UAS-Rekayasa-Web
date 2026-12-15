<?php

namespace App\Providers;

use App\Models\Campaign;
use App\Models\User;
use Database\Seeders\CampaignSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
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
        if (! $this->app->environment('production')) {
            return;
        }

        if (! env('DB_HOST') || ! env('DB_NAME')) {
            return;
        }

        try {
            Artisan::call('migrate', ['--force' => true]);

            if (! User::query()->where('username', 'admin')->exists()) {
                User::updateOrCreate(
                    ['username' => 'admin'],
                    [
                        'name' => 'Administrator',
                        'email' => 'admin@nuveagency.com',
                        'password' => Hash::make('admin123'),
                    ]
                );
            }

            if (! Campaign::query()->exists()) {
                app(CampaignSeeder::class)->run();
            }
        } catch (\Throwable $exception) {
            Log::error('Wasmer production initialization failed', [
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
