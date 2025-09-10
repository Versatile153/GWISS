<?php

namespace App\Http\Controllers;

use App\Models\Job;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::where('status', 'open')->get();
        return view('jobs.index', compact('jobs'));
    }
}
