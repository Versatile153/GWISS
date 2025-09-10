<?php

namespace App\Http\Controllers;

use App\Models\Curriculum;

class CurriculumController extends Controller
{
    public function index()
    {
        $curriculums = Curriculum::all();
        return view('pages.index', compact('curriculums'));
    }
}