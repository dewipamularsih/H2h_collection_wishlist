<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pemakaian di Blade: @rp($angka)  ->  Rp 1.250.000
        Blade::directive('rp', fn ($expr) => "<?php echo 'Rp '.number_format((int) ({$expr}), 0, ',', '.'); ?>");
    }
}
