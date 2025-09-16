<?php

namespace App\Providers;
use App\Models\Invoice;
use App\Policies\InvoicePolicy;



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
        //
    }


    protected $policies = [
        Invoice::class => InvoicePolicy::class,
    ];
}
