<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\HybridExamAttempt;
use App\Models\LessonPlan;
use App\Models\Resource;
use App\Models\ResultEntry;
use App\Models\Role;
use App\Models\SuperAdmin;
use App\Models\User;
use App\Models\VideoResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

class ActivityController extends Controller
{
    public const TYPES = [
        'all'          => 'All accounts',
        'students'     => 'Students',
        'staff'        => 'Staff',
        'admins'       => 'Admins',
        'parents'      => 'Parents',
        'super-admins' => 'Super admins',
    ];

    private const ROLES = ['students' => 'student', 'staff' => 'staff', 'admins' => 'admin', 'parents' => 'parent'];

    /* ---------------------------------------------------------
     | List of accounts with activity summary
     | --------------------------------------------------------- */
    public function index(Request $request)
    {
        $type = $request->query('type', 'all');
        abort_unless(isset(self::TYPES[$type]), 404);

        $q       = trim((string) $request->query('q', ''));
        $isSuper = $type === 'super-admins';

        $query = $isSuper ? SuperAdmin::query() : User::query()->with('role');

        if (isset(self::ROLES[$type])) {
            $query->whereHas('role', fn ($r) => $r->where('name', self::ROLES[$type]));
        }
        if ($q !== '') {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
        }

        $people = $query->orderBy('name')->paginate(20)->withQueryString();

        $morph = $isSuper ? (new SuperAdmin)->getMorphClass() : (new User)->getMorphClass();
        $ids   = $people->getCollection()->pluck('id');

        $totals = Activity::where('causer_type', $morph)->whereIn('causer_id', $ids)
            ->select('causer_id', DB::raw('COUNT(*) as total'), DB::raw('MAX(created_at) as last_at'))
            ->groupBy('causer_id')->get()->keyBy('causer_id');

        $recent = Activity::where('causer_type', $morph)->whereIn('causer_id', $ids)
            ->where('created_at', '>=', now()->subDays(30))
            ->select('causer_id', DB::raw('COUNT(*) as c'))
            ->groupBy('causer_id')->pluck('c', 'causer_id');

        $roleCounts = Role::withCount('users')->pluck('users_count', 'name');
        $tabCounts  = [
            'all'          => User::count(),
            'students'     => $roleCounts['student'] ?? 0,
            'staff'        => $roleCounts['staff'] ?? 0,
            'admins'       => $roleCounts['admin'] ?? 0,
            'parents'      => $roleCounts['parent'] ?? 0,
            'super-admins' => SuperAdmin::count(),
        ];

        return view('superadmin.activity.index', [
            'types'       => self::TYPES,
            'type'        => $type,
            'q'           => $q,
            'people'      => $people,
            'isSuper'     => $isSuper,
            'totals'      => $totals,
            'recent'      => $recent,
            'tabCounts'   => $tabCounts,
            // Account management (not available for super admin accounts)
            'canManage'   => ! $isSuper,
            'adminRoleId' => Role::where('name', 'admin')->value('id'),
        ]);
    }

    /* ---------------------------------------------------------
     | One account's activity
     | --------------------------------------------------------- */
    public function showUser(Request $request, User $user)
    {
        $user->load('role');

        return $this->render($request, $user, 'user');
    }

    public function showSuperAdmin(Request $request, SuperAdmin $superAdmin)
    {
        return $this->render($request, $superAdmin, 'super-admin');
    }

    private function render(Request $request, $person, string $kind)
    {
        $morph = $person->getMorphClass();
        $scope = $request->query('scope') === 'on' ? 'on' : 'by';
        $event = $request->query('event');

        $by = fn () => Activity::where('causer_type', $morph)->where('causer_id', $person->id);
        $on = fn () => Activity::where('subject_type', $morph)->where('subject_id', $person->id);

        $logs = ($scope === 'on' ? $on() : $by())
            ->with('causer')
            ->when($event, fn ($q) => $q->where('event', $event))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $byEvent = $by()->select('event', DB::raw('COUNT(*) as c'))->groupBy('event')->orderByDesc('c')->pluck('c', 'event')->all();

        $byModel = $by()->whereNotNull('subject_type')
            ->select('subject_type', DB::raw('COUNT(*) as c'))->groupBy('subject_type')->orderByDesc('c')->take(6)->get()
            ->mapWithKeys(fn ($r) => [class_basename($r->subject_type) => (int) $r->c])->all();

        $summary = [
            'total'   => $by()->count(),
            'last_30' => $by()->where('created_at', '>=', now()->subDays(30))->count(),
            'last_at' => $by()->max('created_at'),
            'on_me'   => $on()->count(),
            'logins'  => $by()->where('event', 'login')->count(),
        ];

        $role   = $kind === 'user' ? $person->role?->name : 'super-admin';
        $extras = ['authored' => [], 'hybrid' => collect(), 'exams' => collect(), 'attendance' => []];

        if ($kind === 'user') {
            if (in_array($role, ['staff', 'admin'], true)) {
                $extras['authored'] = [
                    'Assignments'          => Assignment::where('staff_id', $person->id)->count(),
                    'Lesson plans'         => LessonPlan::where('staff_id', $person->id)->count(),
                    'Exams created'        => Exam::where('staff_id', $person->id)->count(),
                    'Resources'            => Resource::where('staff_id', $person->id)->count(),
                    'Videos uploaded'      => VideoResource::where('user_id', $person->id)->count(),
                    'Result entries edited'=> ResultEntry::where('updated_by', $person->id)->count(),
                    'Attendance marked'    => Attendance::where('marked_by', $person->id)->count(),
                ];
            }

            if ($role === 'student') {
                $extras['hybrid']     = HybridExamAttempt::with('paper')->where('user_id', $person->id)->latest()->take(10)->get();
                $extras['exams']      = ExamAttempt::with('exam')->where('student_id', $person->id)->latest()->take(10)->get();
                $extras['attendance'] = Attendance::where('student_id', $person->id)
                    ->select('status', DB::raw('COUNT(*) as c'))->groupBy('status')->pluck('c', 'status')->all();
            }
        }

        $backType = match ($role) {
            'student'     => 'students',
            'staff'       => 'staff',
            'admin'       => 'admins',
            'parent'      => 'parents',
            'super-admin' => 'super-admins',
            default       => 'all',
        };

        return view('superadmin.activity.show', [
            'person'      => $person,
            'kind'        => $kind,
            'role'        => $role,
            'scope'       => $scope,
            'event'       => $event,
            'logs'        => $logs,
            'byEvent'     => $byEvent,
            'byModel'     => $byModel,
            'summary'     => $summary,
            'extras'      => $extras,
            'backType'    => $backType,
            // Account management (not available for super admin accounts)
            'canManage'   => $kind === 'user',
            'adminRoleId' => Role::where('name', 'admin')->value('id'),
        ]);
    }
}