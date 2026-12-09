<?php

namespace App\Http\Controllers;

use App\Actions\SendContactEnquiryEmail;
use App\Http\Requests\Contact\StoreContactRequest;
use App\Models\ContactEnquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request, SendContactEnquiryEmail $sendEmail): RedirectResponse|JsonResponse
    {
        $enquiry = ContactEnquiry::create($request->validated());

        // The enquiry is stored before emailing, so a mail failure does not lose it.
        // The visitor is told it was received either way: asking them to retry would
        // only create duplicates. Unsent enquiries show on the dashboard and can be
        // resent with `php artisan enquiries:send-pending`.
        $sendEmail($enquiry);

        $successMessage = 'Your enquiry has been submitted successfully.';

        if ($request->expectsJson() && ! $request->header('X-Inertia')) {
            return response()->json([
                'message' => $successMessage,
                'enquiry' => $enquiry->only(['id', 'name', 'email', 'category', 'subject', 'message', 'status', 'created_at']),
            ], 201);
        }

        return back()->with('success', $successMessage);
    }
}
