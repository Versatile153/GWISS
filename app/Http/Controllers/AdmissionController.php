<?php

namespace App\Http\Controllers;

use App\Mail\AdmissionReceived;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class AdmissionController extends Controller
{
    /**
     * Show the public admissions page.
     */
    public function index()
    {
        return view('front.admission');
    }

    /**
     * Handle a submitted application.
     */
    public function store(Request $request)
    {
        // ---------- 1. Validate ----------
        $validated = $request->validate([
            'parent_first_name' => ['required', 'string', 'max:100'],
            'parent_last_name'  => ['required', 'string', 'max:100'],
            'parent_email'      => ['required', 'email', 'max:150'],
            'parent_phone'      => ['required', 'string', 'max:30'],
            'parent_address'    => ['required', 'string', 'max:1000'],
            'parent_relation'   => ['required', Rule::in(['mother', 'father', 'guardian', 'other'])],
            'parent_occupation' => ['nullable', 'string', 'max:100'],

            'student_first_name' => ['required', 'string', 'max:100'],
            'student_last_name'  => ['required', 'string', 'max:100'],
            'student_dob'        => ['required', 'date', 'before:today'],
            'student_gender'     => ['required', Rule::in(['male', 'female'])],
            'student_state'      => ['required', 'string', 'max:100'],
            'student_lga'        => ['nullable', 'string', 'max:100'],
            'class_applying'     => ['required', Rule::in(['jss1', 'jss2', 'jss3'])],
            'boarding_pref'      => ['required', Rule::in(['boarding', 'day'])],

            'prev_school'          => ['required', 'string', 'max:200'],
            'prev_class'           => ['required', 'string', 'max:50'],
            'prev_year'            => ['required', 'digits:4'],
            'prev_school_location' => ['nullable', 'string', 'max:150'],
            'interests'            => ['nullable', 'array'],
            'interests.*'          => [Rule::in(['mathematics', 'sciences', 'languages', 'arts', 'tech', 'sports'])],
            'learning_needs'       => ['nullable', 'string', 'max:2000'],

            'doc_birth_cert' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'doc_results'    => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'doc_passport'   => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'doc_extra'      => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],

            'declaration_confirm' => ['accepted'],
            'declaration_consent' => ['accepted'],
        ]);

        // ---------- 2. Save to database + files ----------
        try {
            $application = DB::transaction(function () use ($validated, $request) {
                // Store uploaded documents on the private disk
                $paths = [];
                foreach (['doc_birth_cert', 'doc_results', 'doc_passport', 'doc_extra'] as $field) {
                    if ($request->hasFile($field)) {
                        $stored = $request->file($field)
                            ->store('applications/' . now()->format('Y/m'), 'private');

                        if ($stored === false) {
                            throw new \RuntimeException("Failed to store uploaded file: {$field}");
                        }

                        $paths[$field . '_path'] = $stored;
                    }
                }

                // Generate a unique reference (retry once on rare collision)
                $reference = Application::generateReference();

                return Application::create([
                    'reference' => $reference,
                    'status'    => 'submitted',

                    // Parent
                    'parent_first_name' => $validated['parent_first_name'],
                    'parent_last_name'  => $validated['parent_last_name'],
                    'parent_email'      => $validated['parent_email'],
                    'parent_phone'      => $validated['parent_phone'],
                    'parent_address'    => $validated['parent_address'],
                    'parent_relation'   => $validated['parent_relation'],
                    'parent_occupation' => $validated['parent_occupation'] ?? null,

                    // Scholar
                    'student_first_name' => $validated['student_first_name'],
                    'student_last_name'  => $validated['student_last_name'],
                    'student_dob'        => $validated['student_dob'],
                    'student_gender'     => $validated['student_gender'],
                    'student_state'      => $validated['student_state'],
                    'student_lga'        => $validated['student_lga'] ?? null,
                    'class_applying'     => $validated['class_applying'],
                    'boarding_pref'      => $validated['boarding_pref'],

                    // Academic
                    'prev_school'          => $validated['prev_school'],
                    'prev_class'           => $validated['prev_class'],
                    'prev_year'            => $validated['prev_year'],
                    'prev_school_location' => $validated['prev_school_location'] ?? null,
                    'interests'            => $validated['interests'] ?? [],
                    'learning_needs'       => $validated['learning_needs'] ?? null,

                    // Documents
                    'doc_birth_cert_path' => $paths['doc_birth_cert_path'] ?? null,
                    'doc_results_path'    => $paths['doc_results_path'] ?? null,
                    'doc_passport_path'   => $paths['doc_passport_path'] ?? null,
                    'doc_extra_path'      => $paths['doc_extra_path'] ?? null,

                    // Declaration audit
                    'declaration_confirmed_at' => now(),
                    'declaration_consented_at' => now(),
                    'submitted_ip'             => $request->ip(),
                    'submitted_user_agent'     => substr($request->userAgent() ?? '', 0, 500),

                    // Fees
                    'application_fee' => 5000.00,
                    'fee_status'      => 'pending',
                ]);
            });
        } catch (\Throwable $e) {
            // Log the REAL error so you can debug it in storage/logs/laravel.log
            Log::error('Admission save failed', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'parent'  => $validated['parent_email'] ?? null,
                'student' => trim(($validated['student_first_name'] ?? '') . ' ' . ($validated['student_last_name'] ?? '')),
                'ip'      => $request->ip(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['general' => 'We could not save your application. Please try again or contact the school office.']);
        }

        // ---------- 3. Send confirmation email ----------
        try {
            Mail::to($application->parent_email)->send(new AdmissionReceived($application));
        } catch (\Throwable $e) {
            Log::warning('Admission confirmation email failed', [
                'message'     => $e->getMessage(),
                'reference'   => $application->reference,
                'parent_email'=> $application->parent_email,
            ]);
            // Non-blocking — the application is still saved
        }

        // ---------- 4. Redirect to success page ----------
        return redirect()->route('admissions.success', ['reference' => $application->reference]);
    }

    /**
     * Show the dedicated success page.
     */
    public function success(Request $request, string $reference)
    {
        $application = Application::where('reference', $reference)->firstOrFail();

        return view('front.admissions-success', compact('application'));
    }
}