<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceEnquiryRequest;
use App\Mail\ServiceEnquiryReceived;
use App\Models\Service;
use App\Models\ServiceEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ServiceEnquiryController extends Controller
{
    public function store(StoreServiceEnquiryRequest $request, Service $service): RedirectResponse
    {
        $enquiry = ServiceEnquiry::create(array_merge($request->validated(), [
            'service_id' => $service->id,
        ]));

        $configuredRecipient = config('mail.contact_recipient');
        $recipient = is_string($configuredRecipient) && $configuredRecipient !== ''
            ? $configuredRecipient
            : 'plasidussirri@gmail.com';

        try {
            Mail::to($recipient)->send(new ServiceEnquiryReceived($enquiry));

            $enquiry->forceFill(['emailed_at' => now()])->save();
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'service_enquiry' => 'Your enquiry could not be sent. Please try again later or contact us directly by email.',
            ])->withInput();
        }

        return back()->with('success', 'Your service enquiry has been submitted successfully.');
    }
}
