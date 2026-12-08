<?php

use App\Models\ContactEnquiry;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('public registration route is disabled for admin-only login', function () {
    $this->get('/register')->assertNotFound();
    $this->post('/register', [
        'name' => 'Intruder',
        'email' => 'intruder@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertNotFound();
});

test('guests cannot update or delete enquiries', function () {
    $enquiry = ContactEnquiry::query()->create([
        'name' => 'Visitor',
        'email' => 'visitor@example.com',
        'category' => 'Consulting',
        'subject' => 'SOP setup',
        'message' => 'Need help documenting our standard operating procedures.',
    ]);

    $this->patch(route('enquiries.update', $enquiry), ['status' => 'read'])
        ->assertRedirect(route('login'));

    $this->delete(route('enquiries.destroy', $enquiry))
        ->assertRedirect(route('login'));
});

test('non-admin users receive forbidden on admin enquiry routes', function () {
    $user = User::factory()->create();
    $enquiry = ContactEnquiry::query()->create([
        'name' => 'Visitor',
        'email' => 'visitor@example.com',
        'category' => 'Consulting',
        'subject' => 'SOP setup',
        'message' => 'Need help documenting our standard operating procedures.',
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertForbidden();

    $this->actingAs($user)
        ->patch(route('enquiries.update', $enquiry), ['status' => 'read'])
        ->assertForbidden();

    $this->actingAs($user)
        ->delete(route('enquiries.destroy', $enquiry))
        ->assertForbidden();
});

test('authenticated admin sees enquiries on dashboard and can update status or delete', function () {
    $admin = User::factory()->admin()->create();

    $enquiry = ContactEnquiry::query()->create([
        'name' => 'Alice',
        'email' => 'alice@example.com',
        'category' => 'Mentorship',
        'subject' => 'Mentorship enquiry',
        'message' => 'Interested in mentorship for my upcoming internship.',
    ]);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->has('enquiries', 1)
            ->where('enquiries.0.id', $enquiry->id)
            ->where('stats.total', 1)
            ->where('stats.new', 1)
        );

    $this->actingAs($admin)
        ->patch(route('enquiries.update', $enquiry), ['status' => 'replied'])
        ->assertRedirect();

    expect($enquiry->fresh()->status)->toBe('replied');

    $this->actingAs($admin)
        ->patch(route('enquiries.update', $enquiry), ['status' => 'invalid'])
        ->assertSessionHasErrors(['status']);

    $this->actingAs($admin)
        ->delete(route('enquiries.destroy', $enquiry))
        ->assertRedirect();

    expect(ContactEnquiry::query()->find($enquiry->id))->toBeNull();
});
