<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResultCard;
use App\Models\ResultSheet;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Support\ResultPinGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentClassImport;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /* =========================================================
     |  INDEX / EDIT / UPDATE / IMPORT / SHOW / DESTROY
     | ========================================================= */

    public function index()
    {
        $students = Student::with('user')->latest()->paginate(15);

        $classes = SchoolClass::orderBy('name')->get();

        $stats = [
            'total'  => Student::count(),
            'male'   => Student::where('gender', 'male')->count(),
            'female' => Student::where('gender', 'female')->count(),
            'active' => Student::whereHas('user', function ($q) {
                $q->where('status', 'active');
            })->count(),
        ];

        return view('admin.students.index', compact('students', 'stats', 'classes'));
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::orderBy('name')->get();
        return view('admin.students.edit', compact('student', 'classes'));
    }

 
public function update(Request $request, Student $student)
{
    $validated = $request->validate([
        'admission_number' => ['nullable', 'string', 'max:50',
                               Rule::unique('students', 'admission_number')->ignore($student->id)],
        'first_name'       => ['required', 'string', 'max:100'],
        'last_name'        => ['required', 'string', 'max:100'],
        'other_name'       => ['nullable', 'string', 'max:100'],
        'date_of_birth'    => ['nullable', 'date', 'before:today'],
        'gender'           => ['nullable', 'in:male,female'],

        'class_level'      => ['required', 'string', 'max:255'],
        'stream'           => ['nullable', 'string', 'max:100'],
        'house'            => ['nullable', 'string', 'max:100'],
        'boarding_status'  => ['nullable', 'string', 'max:50'],
        'previous_school'  => ['nullable', 'string', 'max:255'],
        'enrolled_at'      => ['nullable', 'date'],

        'guardian_name'    => ['nullable', 'string', 'max:150'],
        'guardian_phone'   => ['nullable', 'string', 'max:30'],
        'guardian_email'   => ['nullable', 'email', 'max:150'],
        'address'          => ['nullable', 'string', 'max:500'],

        'blood_group'      => ['nullable', 'string', 'max:5'],
        'genotype'         => ['nullable', 'string', 'max:5'],
        'medical_notes'    => ['nullable', 'string', 'max:2000'],

        'photo'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        'remove_photo'     => ['nullable', 'boolean'],
    ]);

    // ---- Photo: replace, remove, or keep ----
    $data = collect($validated)->except(['photo', 'remove_photo'])->all();

    if ($request->hasFile('photo')) {
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }
        $data['photo'] = $request->file('photo')->store('students', 'public');
    } elseif ($request->boolean('remove_photo') && $student->photo) {
        Storage::disk('public')->delete($student->photo);
        $data['photo'] = null;
    }

    DB::transaction(function () use ($student, $data) {
        $student->update($data);

        // Keep the login account's display name in step with the bio data
        if ($student->user) {
            $student->user->update(['name' => $student->full_name]);
        }
    });

    $this->syncClassLink($student, $data['class_level']);

    return redirect()->route('portal.admin.students')
        ->with('status', 'Student details updated successfully.');
}
    public function importForm()
    {
        $classes = SchoolClass::orderBy('name')->get();
        return view('admin.students.import', compact('classes'));
    }

    public function importStore(Request $request)
    {
        $request->validate([
            'class_level' => 'required|string',
            'excel_file'  => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            Excel::import(new StudentClassImport($request->class_level), $request->file('excel_file'));

            return redirect()->route('portal.admin.students')
                ->with('status', 'Students successfully assigned to ' . $request->class_level);
        } catch (\Exception $e) {
            return back()->withErrors(['excel_file' => 'Error processing file: ' . $e->getMessage()]);
        }
    }

    public function show(Student $student)
    {
        $student->load('user');
        return view('admin.students.show', compact('student'));
    }

    public function destroy(Student $student)
    {
        $user = $student->user;

        $student->delete();
        if ($user) {
            $user->delete();
        }

        return redirect()->route('portal.admin.students')
            ->with('status', 'Student account deleted successfully.');
    }

    /* ==================================================================
       ACCESS: generate | activate | deactivate | cards
       ------------------------------------------------------------------
         action = generate | activate | deactivate | cards
         scope  = selected (student_ids[])  |  class (class_level)

       'cards' does NOT require a User account — it only needs a
       ResultSheet. It is branched BEFORE the account guard so
       students without logins can still receive scratch cards.
       ================================================================== */

    public function access(Request $request)
    {
        $data = $request->validate([
            'action'        => ['required', 'in:generate,activate,deactivate,cards'],
            'scope'         => ['required', 'in:selected,class'],
            'student_ids'   => ['nullable', 'array'],
            'student_ids.*' => ['integer', 'exists:students,id'],
            'class_level'   => ['nullable', 'string', 'max:255'],
        ]);

        // ---- Who is affected? ----
        if ($data['scope'] === 'class') {
            if (! filled($data['class_level'] ?? null)) {
                return back()->withErrors(['access' => 'Choose a class first.']);
            }
            $students = Student::with('user')
                ->whereRaw('LOWER(TRIM(class_level)) = ?', [strtolower(trim($data['class_level']))])
                ->get();
        } else {
            if (empty($data['student_ids'])) {
                return back()->withErrors(['access' => 'Select at least one student.']);
            }
            $students = Student::with('user')->whereIn('id', $data['student_ids'])->get();
        }

        if ($students->isEmpty()) {
            return back()->withErrors(['access' => 'No students matched your selection.']);
        }

        // ---- CARDS FIRST: do not require a User account ----
        if ($data['action'] === 'cards') {
            return $this->generateCards($students);
        }

        // ---- Everything below requires a real login account ----
        $withAccount = $students->filter(fn ($s) => $s->user)->values();
        $skipped     = $students->count() - $withAccount->count();

        if ($withAccount->isEmpty()) {
            return back()->withErrors(['access' => 'No students with user accounts matched your selection.']);
        }

        $userIds = $withAccount->map(fn ($s) => $s->user->id)->all();
        $count   = count($userIds);
        $note    = $skipped ? " ({$skipped} skipped: no user account.)" : '';

        // ---- Activate ----
        if ($data['action'] === 'activate') {
            User::whereIn('id', $userIds)->update(['status' => 'active']);

            return back()->with('status', "{$count} student account(s) activated.{$note}");
        }

        // ---- Deactivate ----
        if ($data['action'] === 'deactivate') {
            User::whereIn('id', $userIds)->update([
                'status'         => 'suspended',
                'remember_token' => null,
            ]);
            $this->endSessions($userIds);

            return back()->with('status', "{$count} student account(s) deactivated.{$note}");
        }

        // ---- Generate / regenerate logins ----
        $credentials = [];

        DB::transaction(function () use ($withAccount, &$credentials) {
            foreach ($withAccount as $s) {
                $plain = $this->makePassword();

                $s->user->forceFill([
                    'password'                 => Hash::make($plain),
                    'status'                   => 'active',
                    'remember_token'           => null,
                    'credentials_generated_at' => now(),
                ])->save();

                $credentials[] = [
                    'name'      => trim($s->first_name . ' ' . $s->last_name),
                    'class'     => $s->class_level,
                    'admission' => $s->admission_number,
                    'email'     => $s->user->email,
                    'password'  => $plain,
                ];
            }
        });

        $this->endSessions($userIds);

        usort($credentials, fn ($a, $b) => strcasecmp($a['name'], $b['name']));

        session()->flash('generated_credentials', $credentials);
        session()->flash('credentials_note', $note);

        return redirect()->route('portal.admin.students.credentials');
    }

    /**
     * Generate result-checker scratch cards for the given students.
     * Does NOT require a User account — only a ResultSheet.
     *
     * ResultSheet.student_id may store users.id or students.id depending
     * on the install; both are tried so cards generate either way.
     */
    private function generateCards($students)
    {
        $cards   = [];
        $noSheet = [];

        DB::transaction(function () use ($students, &$cards, &$noSheet) {
            foreach ($students as $s) {
                $sheet = ResultSheet::where('student_id', $s->user_id)
                    ->orderByDesc('session')
                    ->orderByDesc('term')
                    ->first()
                    ?? ResultSheet::where('student_id', $s->id)
                        ->orderByDesc('session')
                        ->orderByDesc('term')
                        ->first();

                if (! $sheet) {
                    $noSheet[] = trim($s->first_name . ' ' . $s->last_name);
                    continue;
                }

                $existing = ResultCard::where('result_sheet_id', $sheet->id)->first();
                $plain    = ResultPinGenerator::make();
                $serial   = $existing?->serial
                    ?? ResultPinGenerator::serial(now()->year, $sheet->id);

                // Mirror the sheet's key so $card->student resolves correctly
                // on the public checker (whether the sheet used users.id or students.id).
                $card = $existing ?? new ResultCard([
                    'result_sheet_id' => $sheet->id,
                    'student_id'      => $sheet->student_id,
                ]);

                $card->fill([
                    'serial'       => $serial,
                    'pin_hash'     => Hash::make($plain),
                    'max_uses'     => 5,
                    'used_count'   => 0,
                    'expires_at'   => null,
                    'generated_by' => auth()->id(),
                ])->save();

                $cards[] = [
                    'name'    => trim($s->first_name . ' ' . $s->last_name),
                    'class'   => $s->class_level,
                    'term'    => $sheet->term,
                    'session' => $sheet->session,
                    'serial'  => $card->serial,
                    'pin'     => $plain,
                    'print'   => route('portal.admin.results.sheets.card.print', $card),
                ];
            }
        });

        usort($cards, fn ($a, $b) => strcasecmp($a['name'], $b['name']));

        session()->flash('generated_cards', $cards);
        session()->flash('cards_missing', $noSheet);

        if (empty($cards)) {
            return back()->withErrors([
                'access' => 'No result sheets found for the selected students, so no cards could be generated. '
                          . 'Make sure each student has a ResultSheet for at least one term.',
            ]);
        }

        return back()->with('status', count($cards) . ' result card(s) generated.');
    }

    /**
     * One-time page that shows freshly generated login details.
     */
    public function credentials()
    {
        $credentials = session('generated_credentials');

        if (! $credentials) {
            return redirect()->route('portal.admin.students')
                ->with('status', 'Login details are only shown once, right after they are generated. Use Regenerate to issue new ones.');
        }

        $note = session('credentials_note', '');

        return view('admin.students.credentials', compact('credentials', 'note'));
    }

    /* ==================================================================
       HELPERS
       ================================================================== */

    private function makePassword(int $length = 8): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
        $max   = strlen($chars) - 1;

        do {
            $pw = '';
            for ($i = 0; $i < $length; $i++) {
                $pw .= $chars[random_int(0, $max)];
            }
        } while (! preg_match('/[A-Za-z]/', $pw) || ! preg_match('/\d/', $pw));

        return $pw;
    }

    private function endSessions(array $userIds): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->whereIn('user_id', $userIds)->delete();
        }
    }

    private function syncClassLink(Student $student, string $classLevel): void
    {
        if (! $student->user_id) {
            return;
        }

        $ids = SchoolClass::whereRaw('LOWER(TRIM(name)) = ?', [strtolower(trim($classLevel))])->pluck('id');

        if ($ids->count() !== 1) {
            return;
        }

        $classId = $ids->first();

        DB::transaction(function () use ($student, $classId) {
            DB::table('class_student')
                ->where('user_id', $student->user_id)
                ->where('school_class_id', '!=', $classId)
                ->delete();

            DB::table('class_student')->updateOrInsert(
                ['user_id' => $student->user_id, 'school_class_id' => $classId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        });
    }
}