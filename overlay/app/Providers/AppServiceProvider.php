<?php

namespace App\Providers;

use App\Models\CartItem;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // @rp(15000) => Rp 15.000
        Blade::directive('rp', fn ($e) => "<?php echo 'Rp '.number_format($e, 0, ',', '.'); ?>");

        View::composer('layouts.app', fn ($v) => $v->with(
            'cartCount',
            auth()->check() ? CartItem::where('user_id', auth()->id())->sum('qty') : 0
        ));
    }
}
