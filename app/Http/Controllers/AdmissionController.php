<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\ExamCodeNotification;
use Illuminate\Support\Str;

class AdmissionController extends Controller
{
    public function create()
    {
        return view('admissions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'form_scan' => ['required', 'file', 'mimes:pdf,jpg,png', 'max:2048'],
            'payment_proof' => ['required', 'file', 'mimes:pdf,jpg,png', 'max:2048'],
        ]);

        $formPath = $request->file('form_scan')->store('admissions/forms', 'public');
        $paymentPath = $request->file('payment_proof')->store('admissions/payments', 'public');

        $admission = Admission::create([
            'user_id' => auth()->id(),
            'form_scan_path' => $formPath,
            'payment_proof_path' => $paymentPath,
            'status' => 'pending',
            'exam_code' => Str::random(10),
        ]);

        Mail::to(auth()->user()->email)->send(new ExamCodeNotification($admission->exam_code));

        return redirect()->route('admissions.status')->with('success', 'Application submitted successfully.');
    }

    public function status()
    {
        $admission = auth()->user()->admission;
        return view('admissions.status', compact('admission'));
    }
}
