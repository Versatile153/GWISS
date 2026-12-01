<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function redirect(Request $request)
    {
        $route = $request->user()->getDashboardRoute();
        return redirect()->route($route);
    }

    public function student()
    {
        return view('dashboard.student');
    }

    public function parent()
    {
        return view('dashboard.parent');
    }

    public function staff()
    {
        return view('dashboard.staff');
    }

    public function admin()
    {
        return view('dashboard.admin');
    }
}