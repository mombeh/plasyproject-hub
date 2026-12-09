<?php

namespace App\Actions;

use App\Mail\ContactEnquiryReceived;
use App\Models\ContactEnquiry;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendContactEnquiryEmail
{
    public const string DEFAULT_RECIPIENT = 'plasidussirri@gmail.com';

    /**
     * Email the enquiry to the site owner and record when it was sent.
     *
     * Failures are reported to the log instead of thrown: the enquiry is already
     * stored, so it stays visible on the dashboard (emailed_at = null) and can be
     * resent later with `php artisan enquiries:send-pending`.
     */
    public function __invoke(ContactEnquiry $enquiry): bool
    {
        $recipient = config('mail.contact_recipient');

        if (! is_string($recipient) || $recipient === '') {
            $recipient = self::DEFAULT_RECIPIENT;
        }

        try {
            Mail::to($recipient)->send(new ContactEnquiryReceived($enquiry));
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        $enquiry->forceFill(['emailed_at' => now()])->save();

        return true;
    }
}
