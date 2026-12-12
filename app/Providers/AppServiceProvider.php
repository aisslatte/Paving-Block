<?php
namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        // Di Blade:  @rp($angka)  ->  Rp 1.250.000
        Blade::directive('rp', fn ($e) => "<?php echo 'Rp '.number_format((float)($e), 0, ',', '.'); ?>");
    }
}
