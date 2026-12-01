<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Spatie\Activitylog\Models\Activity;

class AuditLogController extends Controller
{
    public function index()
    {
        // Fetch all changes, newest first, paginated
        $logs = Activity::with('causer') // The user who made the change
            ->latest()
            ->paginate(50);

        return view('superadmin.audit.index', compact('logs'));
    }
}