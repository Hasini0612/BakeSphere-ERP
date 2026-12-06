<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        View::composer('*', function ($view) {
            $settings = [
                'theme' => 'dark',
                'brand_color' => '#e85d04',
                'accent_color' => '#ffba08',
                'text_style' => 'Inter',
                'brightness' => '100',
                'receipt_width' => '80mm',
                'shop_name' => 'BakeSphere Pastry House',
                'currency' => 'LKR',
            ];

            try {
                if (Schema::hasTable('settings')) {
                    $settings = array_merge($settings, Setting::query()->pluck('value', 'key')->toArray());
                }
            } catch (Throwable $exception) {
                // Database may not be migrated yet; keep defaults.
            }

            $view->with('erpSettings', $settings);
        });
    }
}
