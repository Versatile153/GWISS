<?php

namespace App\Providers;

use App\Models\Message;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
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
        Paginator::defaultView('vendor.pagination.custom');
        Paginator::defaultSimpleView('vendor.pagination.custom');

        /*
         * Unread messaging count available to staff,
         * student and admin layouts.
         */
        View::composer(
            ['layouts.staff', 'layouts.student', 'layouts.admin'],
            function ($view) {
                if (auth()->check()) {
                    $view->with(
                        'unreadMessages',
                        Message::unreadFor(auth()->id())->count()
                    );
                } else {
                    $view->with('unreadMessages', 0);
                }
            }
        );
    }
}