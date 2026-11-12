<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Mail\ContactMessageReceived;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Honeypot spam protection
        if ($request->filled('website')) {
            return redirect()
                ->route('contact')
                ->with('success', 'Your message has been submitted successfully.');
        }

        // Validate contact form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
            'website' => 'nullable|max:255',
        ]);

        unset($validated['website']);

        // Save message
        $contactMessage = ContactMessage::create($validated);

        // Send email to restaurant owner
        $ownerEmail = config('mail.contact_to');

        if ($ownerEmail) {
            Mail::to($ownerEmail)->send(
                new ContactMessageReceived($contactMessage)
            );
        }

        return redirect()
            ->route('contact')
            ->with('success', 'Your message has been submitted successfully.');
    }
}