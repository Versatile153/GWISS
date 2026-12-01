<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    public function index()
    {
        // Fetch applications, latest first, paginated
        $applications = Application::latest()->paginate(20);
        
        return view('superadmin.admissions.index', compact('applications'));
    }
}