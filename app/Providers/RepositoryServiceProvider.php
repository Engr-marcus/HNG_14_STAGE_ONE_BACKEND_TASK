<?php

namespace App\Providers;

use App\Domain\Repositories\ProfileRepositoryInterface;
use App\Infrastructure\Persistence\Repositories\EloquentProfileRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            ProfileRepositoryInterface::class,
            EloquentProfileRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
