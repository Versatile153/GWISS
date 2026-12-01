<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use App\Models\ParentModel;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Departments available for staff selection.
     */
    public const DEPARTMENTS = [
        'Sciences',
        'Arts & Humanities',
        'Commercial',
        'Mathematics',
        'Languages',
        'ICT & Computer Studies',
        'Administration',
        'Bursary / Finance',
        'Library',
        'Guidance & Counselling',
        'Sports & Physical Education',
        'Boarding / Hostel',
        'Maintenance',
        'Security',
        'Other',
    ];

    public function showRegistrationForm()
    {
        // Only staff-eligible roles (exclude student & parent)
        // If you want students/parents to register via this form too, change this to:
        // Role::whereIn('name', ['student', 'parent', 'staff'])->orderBy('name')->get();
        $roles = Role::whereNotIn('name', ['student', 'parent'])
            ->orderBy('name')
            ->get();

        $departments = self::DEPARTMENTS;

        // Real school classes, so the form can offer them in a dropdown
        // (the class names then always match what the timetable uses).
        $classes = SchoolClass::orderBy('name')->get();

        return view('auth.register', compact('roles', 'departments', 'classes'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'phone'     => 'nullable|string|max:20',
            'password'  => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'role'      => 'required|in:student,parent,staff',
            'terms'     => 'accepted',

            'date_of_birth'  => 'required_if:role,student|nullable|date|before:today',
            'gender'         => 'required_if:role,student|nullable|in:male,female,other',
            'class_level'    => 'required_if:role,student|nullable|string',
            'guardian_name'  => 'required_if:role,student|nullable|string|max:255',
            'guardian_phone' => 'required_if:role,student|nullable|string|max:20',

            // Staff: position is now a role name (validated against roles table)
            'position'   => 'required_if:role,staff|nullable|string|exists:roles,name',
            'department' => 'required_if:role,staff|nullable|string|in:' . implode(',', self::DEPARTMENTS),

            'relationship' => 'required_if:role,parent|nullable|in:father,mother,guardian,other',
        ]);

        $user = DB::transaction(function () use ($data) {
            $role = Role::where('name', $data['role'])->firstOrFail();

            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'phone'    => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'role_id'  => $role->id,
                'status'   => $data['role'] === 'student' ? 'active' : 'pending',
            ]);

            $parts = explode(' ', trim($data['name']), 2);

            if ($data['role'] === 'student') {
                Student::create([
                    'user_id'          => $user->id,
                    'admission_number' => 'GWISS/' . date('Y') . '/' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                    'first_name'       => $parts[0] ?? $data['name'],
                    'last_name'        => $parts[1] ?? '',
                    'date_of_birth'    => $data['date_of_birth'],
                    'gender'           => $data['gender'],
                    'class_level'      => $data['class_level'],
                    'guardian_name'    => $data['guardian_name'],
                    'guardian_phone'   => $data['guardian_phone'],
                ]);

                // Link the student to their school class so the timetable
                // (and anything else that reads class_student) can find it.
                $this->linkStudentToClass($user->id, $data['class_level']);
            } elseif ($data['role'] === 'staff') {
                Staff::create([
                    'user_id'      => $user->id,
                    'staff_number' => 'GWISS/STF/' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                    'first_name'   => $parts[0] ?? $data['name'],
                    'last_name'    => $parts[1] ?? '',
                    'position'     => $data['position'],   // role name e.g. "teacher"
                    'department'   => $data['department'],
                ]);
            } elseif ($data['role'] === 'parent') {
                ParentModel::create([
                    'user_id'      => $user->id,
                    'first_name'   => $parts[0] ?? $data['name'],
                    'last_name'    => $parts[1] ?? '',
                    'relationship' => $data['relationship'],
                    'phone'        => $data['phone'] ?? '',
                ]);
            }

            return $user;
        });

        // Send welcome email (queued so registration isn't blocked if mail is slow)
        try {
            Mail::to($user->email)->queue(new WelcomeMail($user));
        } catch (\Throwable $e) {
            // Don't fail registration if mail fails — log it instead
            report($e);
        }

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('status', 'Welcome to GWISS! Your account is ready.');
    }

    /**
     * Adds the class_student row for a student, matching class_level to a
     * school class name (case/space-insensitive). If there is no match, or
     * more than one class has that name, nothing is linked, and an admin can
     * assign the class by hand rather than the system guessing.
     */
    private function linkStudentToClass(int $userId, ?string $classLevel): void
    {
        if (! filled($classLevel)) {
            return;
        }

        $ids = SchoolClass::whereRaw('LOWER(TRIM(name)) = ?', [strtolower(trim($classLevel))])
            ->pluck('id');

        if ($ids->count() !== 1) {
            return;
        }

        DB::table('class_student')->updateOrInsert(
            ['user_id' => $userId, 'school_class_id' => $ids->first()],
            ['created_at' => now(), 'updated_at' => now()]
        );
    }
}