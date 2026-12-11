<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(ContactRequest $request): RedirectResponse
    {
        $success = redirect()
            ->to(route('contact').'#contact-form')
            ->with('status', 'Thank you! Your message has been sent. We will get back to you soon.');

        // Bots that fill the honeypot get the normal success message, but nothing is saved or sent.
        if ($request->isSpam()) {
            return $success;
        }

        $inquiry = Inquiry::query()->create([
            ...$request->safe()->only(['name', 'email', 'phone', 'subject', 'message']),
            'ip_address' => $request->ip(),
        ]);

        // The inquiry is already saved, so a mail problem must not show an error to the visitor.
        if ($to = Settings::get('notification_email')) {
            try {
                Mail::to($to)->send(new InquiryReceived($inquiry));
            } catch (Throwable $e) {
                report($e);
            }
        }

        return $success;
    }
}
