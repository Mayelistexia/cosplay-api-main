<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\RoleRequestRepositoryInterface;
use App\Repositories\RoleRequestRepository;

class RepositoryServiceProvider extends ServiceProvider
{
/*     public function register(): void
    {
        $this->app->bind(
            RoleRequestRepositoryInterface::class,
            RoleRequestRepository::class
        );
    } */
}