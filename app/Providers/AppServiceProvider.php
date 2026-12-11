<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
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
        // @money($amount) => "1,250.00 د.أ"
        Blade::directive('money', function ($expression) {
            return "<?php echo number_format((float) ({$expression}), 2) . ' ' . e(config('app.currency')); ?>";
        });
    }
}
