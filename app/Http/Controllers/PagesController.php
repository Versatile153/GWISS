<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function about(){
        return view('front.about');
    }
    
     public function faca(){
        return view('front.fac');
    }
    
    public function academics()
{
    return view('front.academics');
}
     public function news(){
        return view('front.news');
    }
    
      public function hub(){
        return view('pages.hub');
    }
    
     public function admission(){
        return view('front.admission');
    }
    
    public function portal(){
        return view('front.portal');
    }
    
    public function staff()
{
    $staff = \App\Models\Staff::with('user')
        ->whereHas('user', function ($q) {
            $q->where('status', 'active');   // only active staff shown publicly
        })
        ->orderBy('department')
        ->orderBy('last_name')
        ->get();

    // Group by department for the department sections
    $byDepartment = $staff->groupBy(function ($s) {
        return $s->department ?: 'General';
    });

    // Unique departments for the filter dropdown
    $departments = $byDepartment->keys()->sort()->values();

    // Counts for the stats bar
    $totals = [
        'total'       => $staff->count(),
        'departments' => $departments->count(),
        'leadership'  => $staff->filter(fn ($s) =>
            in_array(strtolower($s->position ?? ''), [
                'principal', 'vice principal', 'head of school',
                'dean', 'bursar',
            ])
        )->count(),
    ];

    return view('front.staff', compact('staff', 'byDepartment', 'departments', 'totals'));
}
       
    public function faq(){
        return view('front.faq');
    }
    
        
    public function privacy(){
        return view('front.privacy');
    }
    
  
public function studentLife()
{
    // Fetch ALL students (with or without a photo). Only safe fields are loaded:
    // never guardian, address or medical data on a public page.
    $students = Cache::remember('student_life_all_students', 300, function () {
        return Student::query()
            ->orderByRaw("(photo IS NULL OR photo = '') ASC")   // students with photos first
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name', 'class_level', 'house', 'photo']);
    });

    // Options for the filter dropdowns
    $classes = $students->pluck('class_level')
        ->map(fn ($v) => trim((string) $v))->filter()->unique()
        ->sort(SORT_NATURAL | SORT_FLAG_CASE)->values();

    $houses = $students->pluck('house')
        ->map(fn ($v) => trim((string) $v))->filter()->unique()
        ->sort(SORT_NATURAL | SORT_FLAG_CASE)->values();

    return view('front.student-life', compact('students', 'classes', 'houses'));
}


public function contact()
{
    return view('front.contact');
}

public function legal()
{
    return view('front.legal');
}
public function submitContact(Request $request)
{
    $data = $request->validate([
        'name'       => 'required|string|max:120',
        'email'      => 'required|email|max:160',
        'phone'      => 'nullable|string|max:30',
        'department' => 'required|in:admissions,fees,academics,boarding,general',
        'subject'    => 'required|string|max:180',
        'message'    => 'required|string|max:4000',
    ]);

    // TODO: persist to DB + send email to the routed department.
    // Example:
    // ContactMessage::create($data);
    // Mail::to($this->routeEmail($data['department']))->send(new ContactMail($data));

    return back()->with('contact_success', 'Thanks for reaching out! We\'ll reply within 24 working hours.');
}
}
