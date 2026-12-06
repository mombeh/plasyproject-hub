<?php

namespace App\Http\Controllers;

use App\Http\Requests\Contact\StoreContactRequest;
use App\Mail\ContactEnquiryReceived;
use App\Models\ContactEnquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request): RedirectResponse|JsonResponse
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

            $errorMessage = 'Your enquiry could not be sent. Please try again later or contact us directly by email.';

            if ($request->expectsJson() && ! $request->header('X-Inertia')) {
                return response()->json(['message' => $errorMessage], 503);
            }

            return back()->withErrors(['contact' => $errorMessage])->withInput();
        }

        $successMessage = 'Your enquiry has been submitted successfully.';

        if ($request->expectsJson() && ! $request->header('X-Inertia')) {
            return response()->json([
                'message' => $successMessage,
                'enquiry' => $enquiry,
            ], 201);
        }

        return back()->with('success', $successMessage);
    }
}
