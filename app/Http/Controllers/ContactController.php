<?php

namespace App\Http\Controllers;

use App\Http\Requests\Contact\StoreContactRequest;
use App\Mail\ContactEnquiryReceived;
use App\Models\ContactEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request): RedirectResponse
    {
        $enquiry = ContactEnquiry::create($request->validated());

        $configuredRecipient = config('mail.contact_recipient');
        $recipient = is_string($configuredRecipient) && $configuredRecipient !== ''
            ? $configuredRecipient
            : 'plasidussirri@gmail.com';

        try {
            Mail::to($recipient)->send(new ContactEnquiryReceived($enquiry));

            $enquiry->forceFill(['emailed_at' => now()])->save();
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'contact' => 'Your enquiry could not be sent. Please try again later or contact us directly by email.',
            ])->withInput();
        }

        return back()->with('success', 'Your enquiry has been submitted successfully.');
    }
}
