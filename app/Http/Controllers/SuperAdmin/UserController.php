<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\Audits;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    use Audits;

    public const STATUSES = ['active', 'suspended'];

    /** Role names that must never be suspended, demoted or deleted from this screen. */
    private const PROTECTED_ROLES = ['superadmin', 'super_admin'];

    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $roleId = $request->query('role');
        $status = $request->query('status');

        $users = User::with('role')
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x
                ->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")))
            ->when($roleId, fn ($w) => $w->where('role_id', $roleId))
            ->when($status, fn ($w) => $w->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $roles  = Role::orderBy('name')->get();
        $counts = [
            'total'     => User::count(),
            'admins'    => User::whereHas('role', fn ($r) => $r->where('name', 'admin'))->count(),
            'suspended' => User::where('status', 'suspended')->count(),
        ];

        return view('superadmin.users.index', [
            'users'       => $users,
            'roles'       => $roles,
            'adminRoleId' => $roles->firstWhere('name', 'admin')?->id,
            'counts'      => $counts,
            'q'           => $q,
            'roleId'      => $roleId,
            'status'      => $status,
        ]);
    }

    /**
     * JSON for the "Activity" slide-over.
     * NOTE: adjust the AuditLog model/columns to whatever your Audits trait writes to.
     */
    public function show(User $user)
    {
        $user->load('role');

        $activities = \App\Models\AuditLog::where('subject_id', $user->id)
            ->latest()
            ->take(30)
            ->get()
            ->map(fn ($a) => [
                'id'          => $a->id,
                'event'       => $a->action,
                'description' => $a->description,
                'time_ago'    => $a->created_at->diffForHumans(),
                'changes'     => $a->meta ?? null,
            ]);

        return response()->json([
            'user' => [
                'name'                 => $user->name,
                'email'                => $user->email,
                'role'                 => $user->role,
                'created_at_formatted' => $user->created_at->format('M d, Y'),
            ],
            'activities' => $activities,
        ]);
    }

    public function create(Request $request)
    {
        return view('superadmin.users.form', [
            'user'    => null,
            'roles'   => Role::orderBy('name')->get(),
            'preRole' => $request->query('role'), // used by "Add Admin"
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'phone'    => 'nullable|string|max:30',
            'role_id'  => 'required|exists:roles,id',
            'status'   => ['required', Rule::in(self::STATUSES)],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $generated = empty($data['password']);
        $plain     = $data['password'] ?? Str::random(12);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'] ?? null,
            'role_id'  => $data['role_id'],
            'status'   => $data['status'],
            'password' => Hash::make($plain),
        ]);

        $role = Role::find($data['role_id']);
        $this->audit('created', $user, "Created account for {$user->name} as " . ($role->label ?: $role->name), ['role' => $role->name]);

        return redirect()->route('superadmin.users.index')
            ->with('success', "Account created for {$user->name}.")
            ->with('generated_password', $generated ? $plain : null);
    }

    public function edit(User $user)
    {
        return view('superadmin.users.form', [
            'user'    => $user->load('role'),
            'roles'   => Role::orderBy('name')->get(),
            'preRole' => null,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'   => 'nullable|string|max:30',
            'role_id' => 'required|exists:roles,id',
            'status'  => ['required', Rule::in(self::STATUSES)],
        ]);

        // You can edit your own name/email/phone, but not your own role or status.
        if ($user->id === auth()->id()) {
            $data['role_id'] = $user->role_id;
            $data['status']  = $user->status;
        } else {
            $this->guardProtected($user);
        }

        $oldRole   = $user->role?->label ?: $user->role?->name ?: 'no role';
        $oldStatus = $user->status;

        $user->update($data);
        $user->load('role');
        $this->afterStatusOrRoleChange($user, $oldRole, $oldStatus);

        $this->audit('updated', $user, "Updated account details for {$user->name}");

        return redirect()->route('superadmin.users.index')->with('success', "{$user->name} was updated.");
    }

    /** One-click role change, used by "Make admin" and the inline role dropdown. */
    public function changeRole(Request $request, User $user)
    {
        $this->guardSelf($user);
        $this->guardProtected($user);

        $data    = $request->validate(['role_id' => 'required|exists:roles,id']);
        $oldRole = $user->role?->label ?: $user->role?->name ?: 'no role';

        $user->update(['role_id' => $data['role_id']]);
        $user->load('role');
        $this->afterStatusOrRoleChange($user, $oldRole, $user->status);

        return back()->with('success', "{$user->name} is now " . ($user->role->label ?: $user->role->name) . '.');
    }

    public function suspend(User $user)
    {
        $this->guardSelf($user);
        $this->guardProtected($user);

        $user->update(['status' => 'suspended']);
        $this->killSessions($user);
        $this->audit('suspended', $user, "Suspended {$user->name}");

        return back()->with('success', "{$user->name} is suspended and has been signed out.");
    }

    public function activate(User $user)
    {
        $user->update(['status' => 'active']);
        $this->audit('reactivated', $user, "Reactivated {$user->name}");

        return back()->with('success', "{$user->name} can sign in again.");
    }

    public function resetPassword(Request $request, User $user)
    {
        $this->guardSelf($user);

        $data = $request->validate(['password' => 'nullable|string|min:8|confirmed']);

        $generated = empty($data['password']);
        $plain     = $data['password'] ?? Str::random(12);

        $user->forceFill(['password' => Hash::make($plain)])->save();
        $this->killSessions($user);
        $this->audit('password_reset', $user, "Reset the password for {$user->name}");

        return back()->with('success', "Password reset for {$user->name}. They have been signed out.")
            ->with('generated_password', $generated ? $plain : null);
    }

    public function destroy(User $user)
    {
        $this->guardSelf($user);
        $this->guardProtected($user);

        $name  = $user->name;
        $email = $user->email;
        $role  = $user->role?->name;

        try {
            DB::transaction(function () use ($user) {
                $user->student()->delete();
                $user->staff()->delete();
                $user->parentProfile()->delete();
                $user->delete();
            });
        } catch (QueryException $e) {
            report($e);

            return back()->with('error', "{$name} can't be deleted because results, exam attempts or other records still depend on this account. Suspend it instead.");
        }

        $this->audit('deleted', $user, "Deleted account {$name}", ['email' => $email, 'role' => $role]);

        return redirect()->route('superadmin.users.index')->with('success', "{$name} was deleted.");
    }

    /* --------------------------------------------------------- */

    /** Block actions a super admin must not perform on their own account. */
    private function guardSelf(User $user): void
    {
        abort_if($user->id === auth()->id(), 403, 'You cannot do this to your own account.');
    }

    /** Block suspend/demote/delete on other super admin accounts. */
    private function guardProtected(User $user): void
    {
        $user->loadMissing('role');

        abort_if(
            in_array($user->role?->name, self::PROTECTED_ROLES, true),
            403,
            'Super admin accounts cannot be changed from here.'
        );
    }

    private function afterStatusOrRoleChange(User $user, string $oldRole, ?string $oldStatus): void
    {
        $newRole = $user->role?->label ?: $user->role?->name ?: 'no role';

        if ($oldRole !== $newRole) {
            $this->audit('role_changed', $user, "Changed {$user->name} from {$oldRole} to {$newRole}", ['from' => $oldRole, 'to' => $newRole]);
        }
        if ($oldStatus !== $user->status) {
            if ($user->status === 'suspended') {
                $this->killSessions($user);
                $this->audit('suspended', $user, "Suspended {$user->name}");
            } else {
                $this->audit('reactivated', $user, "Reactivated {$user->name}");
            }
        }
    }

    /** Sign the account out everywhere (database sessions and "remember me"). */
    private function killSessions(User $user): void
    {
        $user->forceFill(['remember_token' => Str::random(60)])->save();

        try {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        } catch (\Throwable $e) {
            // Not using the database session driver; EnsureAccountActive signs them out on their next request.
        }
    }
}