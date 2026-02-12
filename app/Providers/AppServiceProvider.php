<?php

namespace App\Providers;

use App\Repositories\Contracts\CustomerRepositoryInterface;
use App\Repositories\Contracts\TicketAttachmentRepositoryInterface;
use App\Repositories\Contracts\TicketRepositoryInterface;
use App\Repositories\EloquentCustomerRepository;
use App\Repositories\EloquentTicketAttachmentRepository;
use App\Repositories\EloquentTicketRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CustomerRepositoryInterface::class, EloquentCustomerRepository::class);
        $this->app->bind(TicketRepositoryInterface::class, EloquentTicketRepository::class);
        $this->app->bind(TicketAttachmentRepositoryInterface::class, EloquentTicketAttachmentRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
