<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\StaffCredentialsMail;
use App\Models\ParentModel;
use App\Models\Role;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
use App\Support\PasswordGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class UsersController extends Controller
{
    /* =========================================================
     |  INDEX / CREATE / STORE
     | ========================================================= */

    public function index()
    {
        $users = User::with(['role', 'staff'])->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();
        $departments = ['Sciences', 'Arts & Humanities', 'Commercial', 'Administration', 'ICT'];

        return view('admin.users.create', compact('roles', 'departments'));
    }

   
public function store(Request $request)
{
    $data = $request->validate([
        'name'       => 'required|string|max:255',
        'email'      => 'required|email|unique:users,email',
        'phone'      => 'nullable|string|max:20',
        'password'   => ['nullable', Password::min(8)],
        'role_id'    => 'required|exists:roles,id',
        'status'     => 'required|in:active,pending,suspended',
        'position'   => 'nullable|string|max:255',
        'department' => 'nullable|string|max:255',
        'send_email' => 'nullable|boolean',
    ]);

    $sendEmail = $request->boolean('send_email');
    $plain     = ! empty($data['password']) ? $data['password'] : PasswordGenerator::make();

    try {
        $created = DB::transaction(function () use ($data, $plain) {
            $role = Role::findOrFail($data['role_id']);

            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'phone'    => $data['phone'] ?? null,
                'password' => Hash::make($plain),
                'role_id'  => $role->id,
                'status'   => $data['status'],
            ]);

            $parts     = explode(' ', trim($data['name']), 2);
            $admission = null;

            if ($role->name === 'student') {
                $admission = 'GWISS/' . date('Y') . '/' . str_pad($user->id, 4, '0', STR_PAD_LEFT);

                Student::create([
                    'user_id'          => $user->id,
                    'admission_number' => $admission,
                    'first_name'       => $parts[0] ?? $data['name'],
                    'last_name'        => $parts[1] ?? '',
                    'class_level'      => 'JSS 1',
                    'gender'           => 'other',
                    'date_of_birth'    => now()->subYears(12),
                    'guardian_name'    => 'Pending Update',
                    'guardian_phone'   => '0000000000',
                ]);
            } elseif ($role->name === 'staff') {
                Staff::create([
                    'user_id'      => $user->id,
                    'staff_number' => 'GWISS/STF/' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                    'first_name'   => $parts[0] ?? $data['name'],
                    'last_name'    => $parts[1] ?? '',
                    'position'     => $data['position'] ?? 'Teacher',
                    'department'   => $data['department'] ?? 'General',
                ]);
            } elseif ($role->name === 'parent') {
                ParentModel::create([
                    'user_id'      => $user->id,
                    'first_name'   => $parts[0] ?? $data['name'],
                    'last_name'    => $parts[1] ?? '',
                    'relationship' => 'guardian',
                    'phone'        => $data['phone'] ?? '0000000000',
                ]);
            }

            return ['user' => $user, 'role' => $role, 'admission' => $admission];
        });
    } catch (\Throwable $e) {
        report($e);

        return back()
            ->withErrors(['error' => 'Could not create user: ' . $e->getMessage()])
            ->withInput();
    }

    $user    = $created['user'];
    $emailed = false;

    if ($sendEmail) {
        try {
            Mail::to($user->email)->queue(new StaffCredentialsMail($user, $plain));
            $user->forceFill(['credentials_sent_at' => now()])->save();
            $emailed = true;
        } catch (\Throwable $e) {
            report($e); // the account exists; the admin can still copy the details below
        }
    }

    session()->flash('created_credentials', [
        'name'             => $user->name,
        'role'             => ucwords(str_replace('_', ' ', $created['role']->name)),
        'email'            => $user->email,
        'password'         => $plain,
        'admission_number' => $created['admission'],
        'emailed'          => $emailed,
    ]);

    $message = match (true) {
        $emailed   => 'User created and login details emailed to ' . $user->email . '.',
        $sendEmail => 'User created, but the email could not be queued. Copy the details below and send them yourself.',
        default    => 'User created successfully.',
    };

    return redirect()->route('portal.admin.users.create')->with('status', $message);
}
    /* =========================================================
     |  SHOW / EDIT / UPDATE / DESTROY
     | ========================================================= */

    public function show(User $user)
    {
        $user->load('role', 'student', 'staff', 'parentProfile');
        return view('admin.users.show', compact('user'));
    }

    public function showStaff(User $user)
    {
        abort_unless($user->role && $user->role->name === 'staff', 404);
        $user->load('role', 'staff');
        return view('admin.users.staff-show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        $user->load('role', 'staff');
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $rules = [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'phone'   => 'nullable|string|max:20',
            'role_id' => 'required|exists:roles,id',
            'status'  => 'required|in:active,pending,suspended',
        ];

        $isStaff = $user->role && $user->role->name === 'staff';

        if ($isStaff) {
            $rules = array_merge($rules, [
                'first_name'    => 'nullable|string|max:100',
                'last_name'     => 'nullable|string|max:100',
                'other_name'    => 'nullable|string|max:100',
                'date_of_birth' => 'nullable|date|before:today',
                'gender'        => 'nullable|in:male,female,other',
                'address'       => 'nullable|string|max:500',
                'bio'           => 'nullable|string|max:2000',
                'position'      => 'nullable|string|max:255',
                'department'    => 'nullable|string|max:255',
                'qualification' => 'nullable|string|max:255',
                'hired_at'      => 'nullable|date',
                'emergency_contact_name'  => 'nullable|string|max:255',
                'emergency_contact_phone' => 'nullable|string|max:20',
                'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
                'image_1'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
                'image_2'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
                'image_3'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
                'remove_profile_photo' => 'nullable|boolean',
                'remove_image_1'       => 'nullable|boolean',
                'remove_image_2'       => 'nullable|boolean',
                'remove_image_3'       => 'nullable|boolean',
            ]);
        }

        $data = $request->validate($rules);

        try {
            DB::transaction(function () use ($request, $user, $data, $isStaff) {

                $user->update([
                    'name'    => $data['name'],
                    'email'   => $data['email'],
                    'phone'   => $data['phone'] ?? null,
                    'role_id' => $data['role_id'],
                    'status'  => $data['status'],
                ]);

                if ($isStaff) {
                    $staff = $user->staff;

                    if (! $staff) {
                        $staff = $user->staff()->create([
                            'staff_number' => 'GWISS/STF/' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                            'first_name'   => $data['first_name'] ?? $data['name'],
                            'last_name'    => $data['last_name'] ?? '',
                        ]);
                    }

                    $staffFields = [
                        'first_name'              => $data['first_name'] ?? $staff->first_name,
                        'last_name'               => $data['last_name'] ?? $staff->last_name,
                        'other_name'              => $data['other_name'] ?? null,
                        'date_of_birth'           => $data['date_of_birth'] ?? null,
                        'gender'                  => $data['gender'] ?? null,
                        'position'                => $data['position'] ?? null,
                        'department'              => $data['department'] ?? null,
                        'qualification'           => $data['qualification'] ?? null,
                        'hired_at'                => $data['hired_at'] ?? null,
                        'address'                 => $data['address'] ?? null,
                        'bio'                     => $data['bio'] ?? null,
                        'emergency_contact_name'  => $data['emergency_contact_name'] ?? null,
                        'emergency_contact_phone' => $data['emergency_contact_phone'] ?? null,
                    ];

                    foreach (['profile_photo', 'image_1', 'image_2', 'image_3'] as $field) {
                        if (! empty($data['remove_' . $field]) && $staff->{$field}) {
                            Storage::disk('public')->delete($staff->{$field});
                            $staffFields[$field] = null;
                        }
                    }

                    foreach (['profile_photo', 'image_1', 'image_2', 'image_3'] as $field) {
                        if ($request->hasFile($field)) {
                            if ($staff->{$field}) {
                                Storage::disk('public')->delete($staff->{$field});
                            }
                            $staffFields[$field] = $request->file($field)->store('staff/' . $staff->id, 'public');
                        }
                    }

                    $staff->update($staffFields);
                }
            });

            return redirect()->route('portal.admin.users')
                ->with('status', 'User updated successfully.');
        } catch (\Throwable $e) {
            return back()
                ->withErrors(['error' => 'Could not update user: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot delete your own account.']);
        }

        DB::transaction(function () use ($user) {
            if ($user->staff) {
                foreach (['profile_photo', 'image_1', 'image_2', 'image_3'] as $f) {
                    if ($user->staff->{$f}) {
                        Storage::disk('public')->delete($user->staff->{$f});
                    }
                }
            }

            $user->student()->delete();
            $user->staff()->delete();
            $user->parentProfile()->delete();
            $user->delete();
        });

        return redirect()->route('portal.admin.users')
            ->with('status', 'User deleted successfully.');
    }

    /* =========================================================
     |  STAFF DIRECTORY
     | ========================================================= */

    public function staffIndex()
    {
        $staff = User::with(['role', 'staff'])
            ->whereHas('role', function ($q) {
                $q->where('name', 'staff');
            })
            ->orderBy('name')
            ->paginate(12);

        $departments = Staff::query()
            ->whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return view('admin.users.staff-index', compact('staff', 'departments'));
    }

    /* =========================================================
     |  SINGLE STAFF LOGIN GENERATION
     | ========================================================= */

    public function generateLogin(Request $request, Staff $staff)
    {
        $request->validate([
            'email'      => 'nullable|email|max:255',
            'send_email' => 'nullable|boolean',
            'reset'      => 'nullable|boolean',
        ]);

        try {
            $result = DB::transaction(function () use ($request, $staff) {

                $existingUser = $staff->user;

                if ($existingUser && ! $request->boolean('reset')) {
                    return [
                        'already_exists' => true,
                        'user'           => $existingUser,
                        'password'       => null,
                    ];
                }

                $email = $request->input('email')
                      ?: $existingUser?->email
                      ?: $this->suggestEmailFor($staff);

                $conflict = User::where('email', $email)
                    ->when($existingUser, fn ($q) => $q->where('id', '!=', $existingUser->id))
                    ->exists();

                if ($conflict) {
                    throw new \RuntimeException("The email {$email} is already in use by another account.");
                }

                $plain = PasswordGenerator::make();
                $staffRole = Role::where('name', 'staff')->firstOrFail();

                if ($existingUser) {
                    $existingUser->forceFill([
                        'password'            => Hash::make($plain),
                        'email'               => $email,
                        'credentials_sent_at' => now(),
                    ])->save();

                    $user = $existingUser;
                } else {
                    $user = User::create([
                        'name'                => $staff->full_name ?: 'Staff Member',
                        'email'               => $email,
                        'password'            => Hash::make($plain),
                        'role_id'             => $staffRole->id,
                        'status'              => 'active',
                        'credentials_sent_at' => now(),
                    ]);

                    $staff->update(['user_id' => $user->id]);
                }

                return [
                    'already_exists' => false,
                    'user'           => $user,
                    'password'       => $plain,
                ];
            });

            if (! $result['already_exists'] && $request->boolean('send_email', true)) {
                try {
                    Mail::to($result['user']->email)->queue(
                        new StaffCredentialsMail($result['user'], $result['password'])
                    );
                } catch (\Throwable $e) {
                    report($e);
                }
            }

            if ($result['already_exists']) {
                return back()->with('status', $staff->full_name . ' already has a login account. Use "Reset" to generate a new password.');
            }

            session()->flash('staff_credentials', [
                'staff_id' => $staff->id,
                'name'     => $staff->full_name,
                'email'    => $result['user']->email,
                'password' => $result['password'],
                'emailed'  => $request->boolean('send_email', true),
            ]);

            return back()->with('status', 'Login credentials generated for ' . $staff->full_name . '.');
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['error' => 'Could not generate login: ' . $e->getMessage()]);
        }
    }

    /* =========================================================
     |  BULK LOGIN GENERATION
     | ========================================================= */

    public function bulkLoginForm(Request $request)
    {
        $ids = array_filter((array) $request->input('ids', []));

        if (empty($ids)) {
            return redirect()->route('portal.admin.staff')
                ->withErrors(['error' => 'Select at least one staff member.']);
        }

        $staff = Staff::with('user')
            ->whereIn('id', $ids)
            ->orderBy('first_name')
            ->get();

        if ($staff->isEmpty()) {
            return redirect()->route('portal.admin.staff')
                ->withErrors(['error' => 'No valid staff selected.']);
        }

        $suggestions = [];
        foreach ($staff as $s) {
            $suggestions[$s->id] = $s->user?->email ?: $this->suggestEmailFor($s);
        }

        return view('admin.users.bulk-login', compact('staff', 'suggestions'));
    }

    public function bulkGenerateLogin(Request $request)
    {
        $request->validate([
            'staff'         => 'required|array|min:1',
            'staff.*.email' => 'nullable|email|max:255',
            'staff.*.reset' => 'nullable|boolean',
            'send_email'    => 'nullable|boolean',
            'pattern'       => 'nullable|in:first.last,firstlast,flast,first,last,staffid',
        ]);

        $pattern   = $request->input('pattern', 'first.last');
        $staffRole = Role::where('name', 'staff')->firstOrFail();
        $results   = [];
        $errors    = [];

        DB::beginTransaction();
        try {
            foreach ($request->input('staff', []) as $staffId => $row) {
                $staff = Staff::with('user')->find($staffId);
                if (! $staff) {
                    continue;
                }

                $existing = $staff->user;
                $reset    = ! empty($row['reset']);

                if ($existing && ! $reset) {
                    continue;
                }

                $email = ! empty($row['email'])
                    ? $row['email']
                    : ($existing?->email ?: $this->suggestEmailFor($staff, $pattern));

                $conflict = User::where('email', $email)
                    ->when($existing, fn ($q) => $q->where('id', '!=', $existing->id))
                    ->exists();

                if ($conflict) {
                    $errors[] = "{$staff->full_name}: email {$email} already in use — skipped.";
                    continue;
                }

                $plain = PasswordGenerator::make();

                if ($existing) {
                    $existing->forceFill([
                        'password'            => Hash::make($plain),
                        'email'               => $email,
                        'credentials_sent_at' => now(),
                    ])->save();
                    $user = $existing;
                } else {
                    $user = User::create([
                        'name'                => $staff->full_name ?: 'Staff Member',
                        'email'               => $email,
                        'password'            => Hash::make($plain),
                        'role_id'             => $staffRole->id,
                        'status'              => 'active',
                        'credentials_sent_at' => now(),
                    ]);
                    $staff->update(['user_id' => $user->id]);
                }

                $results[] = [
                    'staff_id' => $staff->id,
                    'user_id'  => $user->id,
                    'name'     => $staff->full_name,
                    'email'    => $user->email,
                    'password' => $plain,
                ];
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->withErrors(['error' => 'Bulk generation failed: ' . $e->getMessage()])->withInput();
        }

        $emailed = false;
        if ($request->boolean('send_email', true) && ! empty($results)) {
            $emailed = true;
            foreach ($results as $r) {
                try {
                    $user = User::find($r['user_id']);
                    if ($user) {
                        Mail::to($r['email'])->queue(new StaffCredentialsMail($user, $r['password']));
                    }
                } catch (\Throwable $e) {
                    report($e);
                    $emailed = false;
                }
            }
        }

        if (empty($results)) {
            return redirect()->route('portal.admin.staff')
                ->with('status', 'No credentials were generated (all selected staff already have logins and reset was not requested).')
                ->withErrors($errors ? ['error' => implode(' ', $errors)] : []);
        }

        session()->flash('bulk_credentials', [
            'results' => $results,
            'emailed' => $emailed,
            'errors'  => $errors,
            'pattern' => $pattern,
        ]);

        return redirect()->route('portal.admin.staff')
            ->with('status', count($results) . ' staff login(s) generated successfully.');
    }

    public function regenerateAllStaff(Request $request)
    {
        $request->validate([
            'send_email' => 'nullable|boolean',
            'pattern'    => 'nullable|in:first.last,firstlast,flast,first,last,staffid',
        ]);

        $pattern   = $request->input('pattern', 'first.last');
        $staffRole = Role::where('name', 'staff')->firstOrFail();
        $results   = [];
        $errors    = [];

        DB::beginTransaction();
        try {
            $staff = Staff::with('user')->orderBy('id')->get();

            foreach ($staff as $s) {
                $existing = $s->user;
                $email    = $existing?->email ?: $this->suggestEmailFor($s, $pattern);

                $conflict = User::where('email', $email)
                    ->when($existing, fn ($q) => $q->where('id', '!=', $existing->id))
                    ->exists();

                if ($conflict) {
                    $errors[] = "{$s->full_name}: email {$email} already in use — skipped.";
                    continue;
                }

                $plain = PasswordGenerator::make();

                if ($existing) {
                    $existing->forceFill([
                        'password'            => Hash::make($plain),
                        'email'               => $email,
                        'credentials_sent_at' => now(),
                    ])->save();
                    $user = $existing;
                } else {
                    $user = User::create([
                        'name'                => $s->full_name ?: 'Staff Member',
                        'email'               => $email,
                        'password'            => Hash::make($plain),
                        'role_id'             => $staffRole->id,
                        'status'              => 'active',
                        'credentials_sent_at' => now(),
                    ]);
                    $s->update(['user_id' => $user->id]);
                }

                $results[] = [
                    'staff_id' => $s->id,
                    'user_id'  => $user->id,
                    'name'     => $s->full_name,
                    'email'    => $user->email,
                    'password' => $plain,
                ];
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->withErrors(['error' => 'Regenerate-all failed: ' . $e->getMessage()]);
        }

        $emailed = false;
        if ($request->boolean('send_email', true) && ! empty($results)) {
            $emailed = true;
            foreach ($results as $r) {
                try {
                    $user = User::find($r['user_id']);
                    if ($user) {
                        Mail::to($r['email'])->queue(new StaffCredentialsMail($user, $r['password']));
                    }
                } catch (\Throwable $e) {
                    report($e);
                    $emailed = false;
                }
            }
        }

        session()->flash('bulk_credentials', [
            'results' => $results,
            'emailed' => $emailed,
            'errors'  => $errors,
            'pattern' => $pattern,
        ]);

        return redirect()->route('portal.admin.staff')
            ->with('status', count($results) . ' staff credentials regenerated.');
    }

    /* =========================================================
     |  HELPERS — EMAIL SUGGESTION
     | ========================================================= */

    /**
     * Build an email local-part from a staff member's name using a pattern.
     * Patterns: first.last | firstlast | flast | first | last | staffid
     */
    private function buildEmailLocal(Staff $staff, string $pattern = 'first.last'): string
    {
        $first = Str::slug($staff->first_name ?? '');
        $last  = Str::slug($staff->last_name  ?? '');
        $id    = $staff->id ?: 0;

        $first = $first ?: 'staff';
        $last  = $last  ?: '';

        switch ($pattern) {
            case 'firstlast': $local = $first . $last; break;
            case 'flast':     $local = substr($first, 0, 1) . $last; break;
            case 'first':     $local = $first; break;
            case 'last':      $local = $last ?: $first; break;
            case 'staffid':   $local = 'staff' . $id; break;
            case 'first.last':
            default:          $local = $last ? ($first . '.' . $last) : $first;
        }

        return trim($local, '.');
    }

    /**
     * Suggest a unique email. Optional pattern controls the local-part shape.
     */
    private function suggestEmailFor(Staff $staff, string $pattern = 'first.last'): string
    {
        $local  = $this->buildEmailLocal($staff, $pattern) ?: ('staff' . $staff->id);
        $base   = $local;
        $domain = 'gwiss.edu.ng';
        $i      = 0;

        while (User::where('email', $local . '@' . $domain)->exists()) {
            $i++;
            $local = $base . $i;
        }

        return $local . '@' . $domain;
    }
    
    
    
    public function bulkStore(Request $request)
{
    $request->validate([
        'school_class_id' => 'required|exists:school_classes,id',
        'term'            => 'required|string',
        'session'         => 'required|string',
    ]);

    $sheets = ResultSheet::where('school_class_id', $request->school_class_id)
        ->where('term', $request->term)
        ->where('session', $request->session)
        ->get();

    $generated = [];
    DB::transaction(function () use ($sheets, &$generated) {
        foreach ($sheets as $sheet) {
            $plain = ResultPinGenerator::make();
            $card = ResultCard::updateOrCreate(
                ['result_sheet_id' => $sheet->id],
                [
                    'serial'       => ResultPinGenerator::serial(now()->year, $sheet->id),
                    'pin_hash'     => Hash::make($plain),
                    'student_id'   => $sheet->student_id,
                    'max_uses'     => 5,
                    'used_count'   => 0,
                    'generated_by' => auth()->id(),
                ]
            );
            $generated[] = ['card' => $card, 'plain' => $plain];
        }
    });

    // Flash once, render a print-all page
    session()->flash('cards_generated', $generated);
    return redirect()->route('portal.admin.results.cards.bulk-print');
}
}