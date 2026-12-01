<?php

namespace App\Http\Controllers;

use App\Models\ResultCard;
use App\Support\ResultSheetPresenter;
use Illuminate\Http\Request;

class ResultCheckController extends Controller
{
    /**
     * Show the public result-check form.
     */
    public function form()
    {
        return view('results.check-form');
    }

    /**
     * Validate the result card and grant temporary access.
     */
    public function check(Request $request)
    {
        $data = $request->validate([
            'serial'  => 'required|string|max:32',
            'pin'     => 'required|string|max:20',
            'student' => 'required|string|max:120',
        ]);

        $card = ResultCard::where(
            'serial',
            strtoupper(trim($data['serial']))
        )->first();

        // Generic failure response — never reveal which field was wrong.
        $fail = fn (string $msg = 'Invalid card details.') => back()
            ->withInput($request->only('serial', 'student'))
            ->withErrors(['check' => $msg]);

        if (! $card) {
            return $fail();
        }

        if (! $card->verifyPin($data['pin'])) {
            return $fail();
        }

        if (! $card->isUsable()) {
            return $fail(
                'This card has expired or has been used the maximum number of times (5).'
            );
        }

        /*
         * Identity check — the supplied value must match
         * the student's name or admission number.
         */
        $student = $card->student;

        if (! $student) {
            return $fail();
        }

        $needle      = strtolower(trim($data['student']));
        $studentName = strtolower(trim($student->name ?? ''));
        $admissionNo = strtolower(trim((string) ($student->admission_number ?? '')));

        $match = $studentName === $needle
            || str_contains($studentName, $needle)
            || ($admissionNo !== '' && $admissionNo === $needle);

        if (! $match) {
            return $fail();
        }

        /*
         * Consume one card use and record the access.
         */
        $card->consume(
            $request->ip(),
            $request->userAgent()
        );

        /*
         * Create a short-lived result viewing grant.
         */
        $request->session()->put('result_check_card_id', $card->id);
        $request->session()->put(
            'result_check_expires',
            now()->addMinutes(5)->timestamp
        );

        return redirect()->route('results.check.view');
    }

    /**
     * Display the result after successful verification.
     */
    public function view(Request $request)
    {
        $id  = $request->session()->get('result_check_card_id');
        $exp = $request->session()->get('result_check_expires');

        abort_unless(
            $id && $exp && now()->timestamp < $exp,
            403,
            'Session expired. Please enter your card details again.'
        );

        $card = ResultCard::with([
            'sheet.student',
            'sheet.schoolClass',
            'sheet.entries',
        ])->findOrFail($id);

        $sheet = $card->sheet;

        // Same variables the student portal's printSheet() passes.
        $data = ResultSheetPresenter::for($sheet);

        // Extras only the public path needs.
        $data['card']         = $card;
        $data['isPublicView'] = true;

        return view('student.results.print', $data);
    }
}