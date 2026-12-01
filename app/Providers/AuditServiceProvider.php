<?php

namespace App\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Spatie\Activitylog\CauserResolver;

class AuditServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // 1. Make model-change logs (created/updated/deleted) credit the super admin too,
        //    not only users of the default guard. Needs spatie/laravel-activitylog 4.7+.
        if (class_exists(CauserResolver::class)) {
            app(CauserResolver::class)->resolveUsing(
                fn () => Auth::guard('super_admin')->user() ?? Auth::user()
            );
        }

        // 2. Log every sign-in and sign-out for all guards (students, staff, admins, parents, super admins).
        Event::listen(Login::class, fn (Login $e) => $this->logAuth($e->user, $e->guard, 'login', 'Signed in'));
        Event::listen(Logout::class, fn (Logout $e) => $e->user && $this->logAuth($e->user, $e->guard, 'logout', 'Signed out'));
    }

    private function logAuth($user, string $guard, string $event, string $description): void
    {
        try {
            activity('auth')
                ->causedBy($user)
                ->event($event)
                ->withProperties([
                    'guard'      => $guard,
                    'ip'         => request()->ip(),
                    'user_agent' => substr((string) request()->userAgent(), 0, 255),
                ])
                ->log($description);
        } catch (\Throwable $e) {
            report($e); // never block a login because logging failed
        }
    }
}