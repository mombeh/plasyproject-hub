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

test('guests cannot view, update or delete enquiries', function () {
    $enquiry = ContactEnquiry::query()->create([
        'name' => 'Visitor',
        'email' => 'visitor@example.com',
        'category' => 'Consulting',
        'subject' => 'SOP setup',
        'message' => 'Need help documenting our standard operating procedures.',
    ]);

    $this->get(route('enquiries.index'))
        ->assertRedirect(route('login'));

    $this->get(route('enquiries.show', $enquiry))
        ->assertRedirect(route('login'));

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
        ->get(route('enquiries.index'))
        ->assertForbidden();

    $this->actingAs($user)
        ->get(route('enquiries.show', $enquiry))
        ->assertForbidden();

    $this->actingAs($user)
        ->patch(route('enquiries.update', $enquiry), ['status' => 'read'])
        ->assertForbidden();

    $this->actingAs($user)
        ->delete(route('enquiries.destroy', $enquiry))
        ->assertForbidden();
});

test('authenticated admin can retrieve and view enquiries via endpoints', function () {
    $admin = User::factory()->admin()->create();

    $pending = ContactEnquiry::query()->create([
        'name' => 'Pending Sender',
        'email' => 'pending@example.com',
        'category' => 'Consulting',
        'subject' => 'Pending enquiry',
        'message' => 'Need help documenting operational procedures.',
        'status' => 'pending',
    ]);

    $resolved = ContactEnquiry::query()->create([
        'name' => 'Resolved Sender',
        'email' => 'resolved@example.com',
        'category' => 'Training',
        'subject' => 'Resolved enquiry',
        'message' => 'Following up on project management training.',
        'status' => 'resolved',
    ]);

    $this->actingAs($admin)
        ->getJson(route('enquiries.index'))
        ->assertOk()
        ->assertJsonCount(2, 'data');

    $this->actingAs($admin)
        ->getJson(route('enquiries.index', ['status' => 'pending']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $pending->id);

    $this->actingAs($admin)
        ->getJson(route('enquiries.index', ['status' => 'invalid']))
        ->assertUnprocessable();

    $this->actingAs($admin)
        ->getJson(route('enquiries.show', $resolved))
        ->assertOk()
        ->assertJsonPath('enquiry.id', $resolved->id)
        ->assertJsonPath('enquiry.subject', 'Resolved enquiry');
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
        ->patch(route('enquiries.update', $enquiry), ['status' => 'reviewed'])
        ->assertRedirect();

    expect($enquiry->fresh()->status)->toBe('reviewed');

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

test('admin privilege cannot be assigned via mass assignment or profile update', function () {
    $created = User::query()->create([
        'name' => 'Regular User',
        'email' => 'regular@example.com',
        'password' => 'password',
        'is_admin' => true,
    ]);

    expect($created->fresh()->is_admin)->toBeFalse();

    $this->actingAs($created)
        ->patch(route('profile.update'), [
            'name' => 'Regular User Updated',
            'email' => 'regular@example.com',
            'is_admin' => true,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect($created->fresh()->is_admin)->toBeFalse();

    $created->markEmailAsVerified();

    $this->actingAs($created)
        ->get(route('dashboard'))
        ->assertForbidden();
});

test('admin logout revokes access to dashboard and enquiry endpoints', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();

    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('enquiries.index'))->assertRedirect(route('login'));
});
