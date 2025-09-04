<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function sendEmail()
    {
        Mail::raw('Hello, this is a test email sent when clicking the link.', function ($message) {
            $message->to('info@shoes.com') // Receiver
                ->subject('Contact Link Clicked');
        });

        return back()->with('success', 'Email sent successfully!');
    }
}
