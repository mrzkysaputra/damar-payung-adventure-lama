<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
        Paginator::defaultView('pagination.default');

        // Pemakaian di Blade: @rupiah($curug->ticket_price)  ->  Rp15.000
        Blade::directive('rupiah', function (string $expression) {
            return "<?php echo 'Rp' . number_format((float) ({$expression}), 0, ',', '.'); ?>";
        });
    }
}
