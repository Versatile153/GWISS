<?php

namespace App\Http\Controllers\SuperAdmin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait Audits
{
    /**
     * Record a super admin action in the audit log, credited to the signed-in super admin.
     * $event is shown as the badge in activity tables (created, updated, deleted, suspended,
     * reactivated, role_changed, password_reset ...).
     */
    protected function audit(string $event, ?Model $subject, string $description, array $properties = []): void
    {
        $logger = activity('superadmin')
            ->causedBy(Auth::guard('super_admin')->user())
            ->event($event)
            ->withProperties($properties);

        if ($subject) {
            $logger = $logger->performedOn($subject);
        }

        $logger->log($description);
    }
}