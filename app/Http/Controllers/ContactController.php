<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Example: send email (optional)
        // Mail::to('admin@example.com')->send(new ContactMail($request->all()));

        return back()->with('success', 'Message sent successfully!');
    }
}
