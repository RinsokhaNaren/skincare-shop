<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\PickupLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        $locations = PickupLocation::where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('store.contact', compact('locations'));
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
            // honeypot — real users never fill this hidden field
            'company' => ['prohibited'],
        ]);

        try {
            $recipients = array_filter(array_map('trim', explode(',', env('ADMIN_EMAIL', ''))));
            $to = !empty($recipients) ? $recipients : [config('store.contact_email')];

            Mail::to($to)->queue(new ContactMessageReceived(
                $data['name'],
                $data['email'],
                $data['subject'],
                $data['message'],
            ));
        } catch (\Throwable $e) {
            Log::error('Contact form email failed: ' . $e->getMessage());

            return back()->withInput()->with('error', 'Sorry, something went wrong sending your message. Please try again.');
        }

        return back()->with('success', 'Thanks! Your message has been sent — we\'ll get back to you soon.');
    }
}
