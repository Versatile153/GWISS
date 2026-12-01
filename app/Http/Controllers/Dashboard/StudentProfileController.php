<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateStudentProfileRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentProfileController extends Controller
{
    public function edit()
    {
        $user    = Auth::user();
        $student = $user->student;          // relation on User model

        abort_if(! $student, 404, 'Student record not found.');

        return view('student.profile', compact('user', 'student'));
    }

    public function update(UpdateStudentProfileRequest $request)
    {
        $student = Auth::user()->student;
        abort_if(! $student, 404, 'Student record not found.');

        // Only these keys are writable by the student.
        // Anything else (admission_number, class_level, house, boarding_status…)
        // is admin-controlled and silently ignored here.
        $data = $request->only([
            'first_name', 'last_name', 'other_name',
            'date_of_birth', 'gender',
            'guardian_name', 'guardian_phone', 'guardian_email',
            'address', 'blood_group', 'genotype', 'medical_notes',
        ]);

        if ($request->hasFile('photo')) {
            if ($student->photo && Storage::disk('public')->exists($student->photo)) {
                Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = $request->file('photo')->store('students/photos', 'public');
        }

        $student->update($data);

        return redirect()
            ->route('student.profile.edit')
            ->with('status', 'Your profile has been updated.');
    }
}