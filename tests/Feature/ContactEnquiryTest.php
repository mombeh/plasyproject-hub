<?php

use App\Mail\ContactEnquiryReceived;
use App\Models\ContactEnquiry;
use Illuminate\Support\Facades\Mail;

test('valid contact enquiry is persisted and emailed to configured recipient', function () {
    Mail::fake();
    config()->set('mail.contact_recipient', 'owner@example.com');

    $response = $this->from(route('contact'))->post(route('contact.store'), [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'category' => 'Consulting',
        'subject' => 'Workflow setup enquiry',
        'message' => 'We would like support setting up our weekly task tracker.',
    ]);

    $response
        ->assertRedirect(route('contact'))
        ->assertSessionHas('success', 'Your enquiry has been submitted successfully.');

    $enquiry = ContactEnquiry::query()->first();

    expect($enquiry)->not->toBeNull()
        ->and($enquiry->name)->toBe('Jane Doe')
        ->and($enquiry->email)->toBe('jane@example.com')
        ->and($enquiry->category)->toBe('Consulting')
        ->and($enquiry->subject)->toBe('Workflow setup enquiry')
        ->and($enquiry->status)->toBe('new')
        ->and($enquiry->emailed_at)->not->toBeNull();

    Mail::assertSent(ContactEnquiryReceived::class, function (ContactEnquiryReceived $mail) {
        return $mail->hasTo('owner@example.com')
            && $mail->hasReplyTo('jane@example.com', 'Jane Doe');
    });
});

test('contact enquiry falls back to default recipient when config is empty', function () {
    Mail::fake();
    config()->set('mail.contact_recipient', '');

    $this->post(route('contact.store'), [
        'name' => 'John Smith',
        'email' => 'john@example.com',
        'category' => 'Mentorship',
        'subject' => 'Career mentorship request',
        'message' => 'Looking for one-on-one project management mentorship.',
    ])->assertRedirect();

    Mail::assertSent(ContactEnquiryReceived::class, fn (ContactEnquiryReceived $mail) => $mail->hasTo('plasidussirri@gmail.com'));
});

test('contact enquiry validates required and constrained fields', function () {
    Mail::fake();

    $response = $this->from(route('contact'))->post(route('contact.store'), [
        'name' => '',
        'email' => 'not-an-email',
        'category' => 'Invalid Category',
        'subject' => '',
        'message' => 'Too short',
    ]);

    $response
        ->assertRedirect(route('contact'))
        ->assertSessionHasErrors(['name', 'email', 'category', 'subject', 'message']);

    expect(ContactEnquiry::query()->count())->toBe(0);
    Mail::assertNothingSent();
});

test('contact enquiry is rate limited after five submissions per minute', function () {
    Mail::fake();

    $payload = [
        'name' => 'Rate Test',
        'email' => 'rate@example.com',
        'category' => 'Training',
        'subject' => 'Training inquiry',
        'message' => 'Testing rate limiting on the public contact form.',
    ];

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('contact.store'), $payload)->assertRedirect();
    }

    $this->post(route('contact.store'), $payload)->assertTooManyRequests();
});

test('contact enquiry remains stored in database if mail transport fails', function () {
    Mail::shouldReceive('to')
        ->once()
        ->andThrow(new RuntimeException('SMTP connection failed'));

    $response = $this->from(route('contact'))->post(route('contact.store'), [
        'name' => 'Fallback User',
        'email' => 'fallback@example.com',
        'category' => 'Job Opportunity',
        'subject' => 'Project coordinator opening',
        'message' => 'We have an opening and would love to speak with you.',
    ]);

    $response
        ->assertRedirect(route('contact'))
        ->assertSessionHasErrors(['contact']);

    $enquiry = ContactEnquiry::query()->first();

    expect($enquiry)->not->toBeNull()
        ->and($enquiry->emailed_at)->toBeNull();
});
