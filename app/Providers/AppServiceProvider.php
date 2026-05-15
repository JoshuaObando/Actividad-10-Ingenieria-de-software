<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\IAnimalRepository;
use App\Repositories\EloquentAnimalRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(IAnimalRepository::class, EloquentAnimalRepository::class);
    }

    public function boot(): void
    {
        //
    }
}