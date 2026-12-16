<?php

namespace App\Mail;

use App\Models\ServiceEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ServiceEnquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ServiceEnquiry $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->enquiry->email, $this->enquiry->name)],
            subject: 'Service enquiry: '.$this->enquiry->subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'mail.service-enquiry',
        );
    }
}
