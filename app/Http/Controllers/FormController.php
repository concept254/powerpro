<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use App\Support\EnquiryService;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function contact(Request $request, EnquiryService $service)
    {
        // Honeypot: real visitors never see or fill the "website" field.
        if ($request->filled('website')) {
            return back()->with('success', 'Thank you, your message has been sent.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:3000'],
        ]);
        $service->create('contact', $data);

        return back()->with('success', 'Thank you, your message has been sent. We will reply during business hours.');
    }

    public function subscribe(Request $request)
    {
        if (! $request->filled('website')) {
            $data = $request->validate(['email' => ['required', 'email', 'max:160']]);
            Subscriber::updateOrCreate(['email' => strtolower($data['email'])], ['is_active' => true]);
        }

        return back()->with('success', 'You are subscribed. Thank you.');
    }
}
