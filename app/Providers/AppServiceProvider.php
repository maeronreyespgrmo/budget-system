<?php

namespace App\Providers;

use App\Models\BudgetItem;
use App\Models\Expenditure;
use App\Models\Obligation;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\View;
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
        Relation::enforceMorphMap([
            'budget_item' => BudgetItem::class,
            'expenditure' => Expenditure::class,
            'obligation' => Obligation::class,
        ]);

        View::composer('layouts.adminlte', function (): void {
            if (auth()->check()) {
                auth()->user()->loadMissing(['role', 'agency']);
            }
        });
    }
}
