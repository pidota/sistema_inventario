<?php

namespace App\Providers;

use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Observers\ProductoOficinaObserver;
use App\Policies\OrdenCompraPolicy;
use App\Policies\ProductoPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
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
        $rootUrl = config('app.url');
        if (is_string($rootUrl) && $rootUrl !== '') {
            URL::forceRootUrl($rootUrl);
        }

        Gate::policy(OrdenCompra::class, OrdenCompraPolicy::class);
        Gate::policy(Producto::class, ProductoPolicy::class);

        ProductoOficina::observe(ProductoOficinaObserver::class);
    }
}
