<?php

namespace App\Providers;

use App\Models\Ingredient;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer(['layouts.admin', 'kasir'], function ($view) {
            $lowStockIngredients = Ingredient::query()
                ->lowStock()
                ->orderByRaw('(stock - min_stock) asc')
                ->orderBy('name')
                ->get(['id', 'name', 'stock', 'min_stock', 'unit']);

            $view->with('lowStockIngredients', $lowStockIngredients);
            $view->with('lowStockCount', $lowStockIngredients->count());
        });
    }
}
