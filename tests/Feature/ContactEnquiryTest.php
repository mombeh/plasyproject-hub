<?php

use App\Mail\ContactEnquiryReceived;
use App\Models\ContactEnquiry;
use Illuminate\Support\Facades\Exceptions;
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
        $mail->assertSeeInText('Jane Doe');
        $mail->assertSeeInText('jane@example.com');
        $mail->assertSeeInText('Consulting');
        $mail->assertSeeInText('We would like support setting up our weekly task tracker.');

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

test('mail failure keeps the enquiry, reports the error and still confirms receipt once', function () {
    Exceptions::fake();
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

    // The enquiry is stored, so the visitor must not be asked to resubmit (that creates duplicates).
    $response
        ->assertRedirect(route('contact'))
        ->assertSessionHas('success', 'Your enquiry has been submitted successfully.')
        ->assertSessionHasNoErrors();

    expect(ContactEnquiry::query()->count())->toBe(1)
        ->and(ContactEnquiry::query()->sole()->emailed_at)->toBeNull();

    Exceptions::assertReported(fn (RuntimeException $e) => $e->getMessage() === 'SMTP connection failed');
});

test('pending enquiries are resent by the artisan command once mail works again', function () {
    Mail::fake();
    config()->set('mail.contact_recipient', 'owner@example.com');

    $unsent = ContactEnquiry::query()->create([
        'name' => 'Unsent Visitor',
        'email' => 'unsent@example.com',
        'category' => 'Training',
        'subject' => 'Was not emailed',
        'message' => 'This enquiry was stored while SMTP was down.',
    ]);
    $alreadySent = ContactEnquiry::query()->create([
        'name' => 'Sent Visitor',
        'email' => 'sent@example.com',
        'category' => 'Consulting',
        'subject' => 'Already emailed',
        'message' => 'This enquiry was emailed at submission time.',
    ]);
    $alreadySent->forceFill(['emailed_at' => now()->subDay()])->save();

    $this->artisan('enquiries:send-pending')
        ->expectsOutput('Sent 1 of 1 pending enquiries.')
        ->assertSuccessful();

    Mail::assertSentCount(1);
    Mail::assertSent(ContactEnquiryReceived::class, fn (ContactEnquiryReceived $mail) => $mail->enquiry->is($unsent)
        && $mail->hasTo('owner@example.com')
        && $mail->hasReplyTo('unsent@example.com', 'Unsent Visitor'));

    expect($unsent->fresh()->emailed_at)->not->toBeNull();

    $this->artisan('enquiries:send-pending')
        ->expectsOutput('No pending enquiries.')
        ->assertSuccessful();
});

test('resend command fails and keeps enquiries pending when mail is still broken', function () {
    Exceptions::fake();
    Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP still down'));

    $enquiry = ContactEnquiry::query()->create([
        'name' => 'Pending Visitor',
        'email' => 'pending@example.com',
        'category' => 'Mentorship',
        'subject' => 'Still pending',
        'message' => 'This enquiry cannot be emailed yet.',
    ]);

    $this->artisan('enquiries:send-pending')
        ->expectsOutput('Sent 0 of 1 pending enquiries.')
        ->assertFailed();

    expect($enquiry->fresh()->emailed_at)->toBeNull();
});

test('contact enquiry rejects whitespace-only fields and strips header newlines', function () {
    Mail::fake();

    $this->from(route('contact'))
        ->post(route('contact.store'), [
            'name' => '   ',
            'email' => 'valid@example.com',
            'category' => 'Consulting',
            'subject' => '   ',
            'message' => '          ',
        ])
        ->assertRedirect(route('contact'))
        ->assertSessionHasErrors(['name', 'subject', 'message']);

    $this->post(route('contact.store'), [
        'name' => "Jane\r\nBcc: evil@example.com",
        'email' => 'jane@example.com',
        'category' => 'Consulting',
        'subject' => "Hello\nWorld",
        'message' => 'Valid message with more than ten characters.',
    ])->assertRedirect();

    $enquiry = ContactEnquiry::query()->first();

    expect($enquiry)->not->toBeNull()
        ->and($enquiry->name)->not->toContain("\r")
        ->and($enquiry->name)->not->toContain("\n")
        ->and($enquiry->subject)->not->toContain("\n");
});

test('contact json errors hide sensitive exception details on mail failure', function () {
    $this->postJson(route('contact.store'), [
        'name' => '',
        'email' => 'bad',
        'category' => 'Unknown',
        'subject' => '',
        'message' => 'short',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'category', 'subject', 'message']);

    Exceptions::fake();
    Mail::shouldReceive('to')
        ->once()
        ->andThrow(new RuntimeException('SMTP password secret-123 rejected'));

    $response = $this->postJson(route('contact.store'), [
        'name' => 'API User',
        'email' => 'api@example.com',
        'category' => 'Consulting',
        'subject' => 'API test',
        'message' => 'Checking that sensitive exception messages never leak.',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('message', 'Your enquiry has been submitted successfully.')
        ->assertJsonPath('enquiry.status', 'new')
        ->assertJsonMissingPath('enquiry.emailed_at');

    expect($response->getContent())->not->toContain('secret-123')
        ->and($response->getContent())->not->toContain('SMTP');
});
