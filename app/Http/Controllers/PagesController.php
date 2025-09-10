<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function about(){
        return view('front.about');
    }
    
     public function faca(){
        return view('front.fac');
    }
    
     public function news(){
        return view('front.news');
    }
    
     public function admission(){
        return view('front.admission');
    }
    
    public function portal(){
        return view('front.portal');
    }
    
    
    public function staff(){
        return view('front.staff');
    }
       
    public function faq(){
        return view('front.faq');
    }
    
        
    public function privacy(){
        return view('front.privacy');
    }
}
