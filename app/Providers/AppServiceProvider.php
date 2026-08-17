<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Contract\AuthContract::class, \App\Services\AuthService::class);
        $this->app->bind(\App\Contract\CustomerContract::class, \App\Services\CustomerService::class);
        $this->app->bind(\App\Contract\MembershipContract::class, \App\Services\MembershipService::class);
        $this->app->bind(\App\Contract\ServiceCatalogContract::class, \App\Services\ServiceCatalogService::class);
        $this->app->bind(\App\Contract\ProductCatalogContract::class, \App\Services\ProductCatalogService::class);
        $this->app->bind(\App\Contract\EmployeeContract::class, \App\Services\EmployeeService::class);
        $this->app->bind(\App\Contract\BookingContract::class, \App\Services\BookingService::class);
        $this->app->bind(\App\Contract\POSContract::class, \App\Services\POSService::class);
        $this->app->bind(\App\Contract\ReportContract::class, \App\Services\ReportService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
