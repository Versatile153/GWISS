<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewsletterConfirmation;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'unique:newsletters,email'],
        ]);

        Newsletter::create(['email' => $request->email]);

        Mail::to($request->email)->send(new NewsletterConfirmation());

        return redirect()->back()->with('success', 'Subscribed successfully!');
    }
}
