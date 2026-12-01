<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function submit(Request $request): RedirectResponse
    {
        // Honeypot: real users never fill this hidden field. Pretend success for bots.
        if ($request->filled('website')) {
            return back()->with('success', 'Thank you! Your message has been sent.');
        }

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:120'],
            'email'      => ['required', 'email:rfc', 'max:150'],
            'phone'      => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'department' => ['required', Rule::in(array_keys(ContactMessage::DEPARTMENTS))],
            'subject'    => ['required', 'string', 'max:180'],
            'message'    => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'phone.regex'    => 'Please enter a valid phone number.',
            'department.in'  => 'Please select a valid department.',
            'message.min'    => 'Your message should be at least 10 characters.',
        ]);

        ContactMessage::create($data + [
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        return back()->with(
            'success',
            'Thank you, ' . strtok($data['name'], ' ') . '! Your message has been sent. We will get back to you shortly.'
        );
    }
}