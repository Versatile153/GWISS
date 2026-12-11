<?php

namespace App\Providers;

use App\Models\Message;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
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

        /*
         * Super admin audit privileges.
         * Each ability is granted to the roles listed in
         * config/superadmin.php => 'audit_roles'. A super admin without a
         * `role` value is treated as 'owner'.
         *
         *  view   : see logs and entry details
         *  export : download logs as CSV
         *  revert : roll back an update / restore a deleted record
         *  prune  : bulk-delete old logs
         *  delete : delete, bulk-delete or clear log entries
         */
        foreach (['view', 'export', 'revert', 'prune', 'delete'] as $ability) {
            Gate::define("audit.$ability", function ($admin) use ($ability) {
                $role = $admin->role ?? config('superadmin.default_role', 'owner');

                return in_array($role, config("superadmin.audit_roles.$ability", ['owner']), true);
            });
        }
    }
}