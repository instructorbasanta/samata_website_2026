<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact.index');
    }

    public function store(Request $request)
    {
        // Honeypot: real visitors never fill this hidden field.
        if ($request->filled('website')) {
            return back();
        }

        $data = $request->validate([
            'name'    => ['required', 'string', 'min:2', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'phone'   => ['required', 'regex:/^[0-9+\-\s]{7,15}$/', 'max:20'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'name.required'  => 'Please enter your full name.',
            'email.email'    => 'Please enter a valid email address.',
            'phone.regex'    => 'Please enter a valid phone number.',
            'message.min'    => 'Message should be at least 10 characters long.',
        ]);

        Contact::create($data + ['status' => false]);

        return redirect()->route('contact')
            ->with('success', 'Thank you! Your message has been sent. We will get back to you soon.');
    }
}
