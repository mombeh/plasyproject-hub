<?php

namespace App\Console\Commands;

use App\Actions\SendContactEnquiryEmail;
use App\Models\ContactEnquiry;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('enquiries:send-pending')]
#[Description('Email every stored contact enquiry that has not been emailed yet')]
class SendPendingEnquiries extends Command
{
    public function handle(SendContactEnquiryEmail $sendEmail): int
    {
        $pending = ContactEnquiry::query()->whereNull('emailed_at')->oldest()->get();

        if ($pending->isEmpty()) {
            $this->info('No pending enquiries.');

            return self::SUCCESS;
        }

        $failed = $pending->reject(fn (ContactEnquiry $enquiry): bool => $sendEmail($enquiry))->count();
        $sent = $pending->count() - $failed;

        $this->info("Sent {$sent} of {$pending->count()} pending enquiries.");

        if ($failed > 0) {
            $this->error("{$failed} could not be sent. Check the mail settings and the log, then run this again.");

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
