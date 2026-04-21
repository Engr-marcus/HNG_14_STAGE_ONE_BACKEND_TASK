<?php

namespace App\Providers;

use App\Domain\Repositories\ProfileRepositoryInterface;
use Illuminate\Support\ServiceProvider;
use App\Infrastructure\External\GenderizeClient;
use App\Infrastructure\External\AgifyClient;
use App\Infrastructure\External\NationalizeClient;
use App\Infrastructure\Persistence\Repositories\EloquentProfileRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */


    public function register(): void
    {
    $this->app->bind(GenderizeClient::class, function () {
        return new GenderizeClient();
    });

    $this->app->bind(AgifyClient::class, function () {
        return new AgifyClient();
    });

    $this->app->bind(NationalizeClient::class, function () {
        return new NationalizeClient();
    });

        $this->app->bind(
            ProfileRepositoryInterface::class,
            EloquentProfileRepository::class
        );


    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
