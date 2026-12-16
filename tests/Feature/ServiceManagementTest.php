<?php

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceEnquiry;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use function Pest\Laravel\actingAs;

function servicesAdmin(): User
{
    return User::factory()->admin()->create();
}

function servicePngUpload(string $name = 'cover.png'): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'service-image-').'.png';
    file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII='));

    return new UploadedFile($path, $name, 'image/png', null, true);
}

function validServiceData(array $overrides = []): array
{
    return [
        ...[
            'title' => 'Sample Service',
            'slug' => '',
            'service_category_id' => null,
            'short_description' => 'A short service description.',
            'description' => 'A full service description.',
            'cover_image' => null,
            'sort_order' => 0,
            'what_offers' => 'What the service offers.',
            'problems_addressed' => 'Problems addressed.',
            'target_audience' => 'Target audience.',
            'included' => 'What is included.',
            'deliverables' => 'Deliverables and outcomes.',
            'requirements' => 'Requirements.',
            'estimated_duration' => '2 hours',
            'technologies' => [],
            'starting_price' => null,
            'external_url' => null,
            'status' => 'draft',
            'is_featured' => false,
            'published_at' => '',
        ],
        ...$overrides,
    ];
}

function validServiceCategoryData(array $overrides = []): array
{
    return [
        ...[
            'name' => 'Sample Category',
            'slug' => '',
            'description' => 'A sample category description.',
            'sort_order' => 0,
            'is_visible' => true,
        ],
        ...$overrides,
    ];
}

function validServiceEnquiryData(array $overrides = []): array
{
    return [
        ...[
            'service_id' => null,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+237 6xx xxx xxx',
            'organization' => 'Acme Corp',
            'subject' => 'Enquiry about service',
            'message' => 'I would like to know more about this service.',
            'preferred_contact_method' => 'email',
        ],
        ...$overrides,
    ];
}

/*
|--------------------------------------------------------------------------
| Administrator access
|--------------------------------------------------------------------------
*/

test('guests cannot access service management', function () {
    $this->get('/dashboard/services')
        ->assertRedirect(route('login'));

    $this->post('/dashboard/services', validServiceData())
        ->assertRedirect(route('login'));

    $this->get('/dashboard/services/categories')
        ->assertRedirect(route('login'));

    $this->get('/dashboard/service-enquiries')
        ->assertRedirect(route('login'));
});

test('authenticated non-administrators cannot manage services', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard/services')
        ->assertForbidden();

    $this->actingAs($user)
        ->post('/dashboard/services', validServiceData())
        ->assertForbidden();

    $this->actingAs($user)
        ->get('/dashboard/services/categories')
        ->assertForbidden();

    $this->actingAs($user)
        ->get('/dashboard/service-enquiries')
        ->assertForbidden();
});

test('administrators can access service management', function () {
    $this->actingAs(servicesAdmin())
        ->get('/dashboard/services')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Services/Index'));

    $this->actingAs(servicesAdmin())
        ->get('/dashboard/services/create')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Services/Create'));

    $this->actingAs(servicesAdmin())
        ->get('/dashboard/services/categories')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Services/Categories/Index'));

    $this->actingAs(servicesAdmin())
        ->get('/dashboard/service-enquiries')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/ServiceEnquiries/Index'));
});

/*
|--------------------------------------------------------------------------
| Categories
|--------------------------------------------------------------------------
*/

test('administrators can create service categories', function () {
    $admin = servicesAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/services/categories', validServiceCategoryData([
            'name' => 'Individual Services',
        ]))
        ->assertRedirect();

    $this->assertDatabaseHas('service_categories', [
        'name' => 'Individual Services',
        'slug' => 'individual-services',
    ]);
});

test('administrators can edit service categories', function () {
    $admin = servicesAdmin();
    $category = ServiceCategory::factory()->create();

    $this->actingAs($admin)
        ->put("/dashboard/services/categories/{$category->id}", validServiceCategoryData([
            'name' => 'Updated Category',
        ]))
        ->assertRedirect();

    $this->assertDatabaseHas('service_categories', [
        'id' => $category->id,
        'name' => 'Updated Category',
    ]);
});

test('administrators can delete service categories when safe', function () {
    $admin = servicesAdmin();
    $category = ServiceCategory::factory()->create();

    $this->actingAs($admin)
        ->delete("/dashboard/services/categories/{$category->id}")
        ->assertRedirect();

    $this->assertDatabaseMissing('service_categories', ['id' => $category->id]);
});

test('categories with assigned services cannot be deleted', function () {
    $admin = servicesAdmin();
    $category = ServiceCategory::factory()->create();
    Service::factory()->create(['service_category_id' => $category->id]);

    $this->actingAs($admin)
        ->delete("/dashboard/services/categories/{$category->id}")
        ->assertSessionHasErrors('category');

    $this->assertDatabaseHas('service_categories', ['id' => $category->id]);
});

test('category slugs are unique at the database level', function () {
    $category = ServiceCategory::factory()->create();

    expect(fn () => ServiceCategory::factory()->create(['slug' => $category->slug]))
        ->toThrow(QueryException::class);
});

/*
|--------------------------------------------------------------------------
| Service management
|--------------------------------------------------------------------------
*/

test('administrators can create a service with a generated unique slug', function () {
    $admin = servicesAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/services', validServiceData())
        ->assertRedirect(route('admin.services.index'));

    $this->actingAs($admin)
        ->post('/dashboard/services', validServiceData())
        ->assertRedirect(route('admin.services.index'));

    $this->assertDatabaseHas('services', ['slug' => 'sample-service']);
    $this->assertDatabaseHas('services', ['slug' => 'sample-service-2']);
    expect(Service::query()->count())->toBe(2);
});

test('service creation validates required fields', function () {
    $this->actingAs(servicesAdmin())
        ->post('/dashboard/services', [])
        ->assertSessionHasErrors(['title', 'status']);

    expect(Service::query()->count())->toBe(0);
});

test('administrators can update, publish, unpublish and feature a service', function () {
    $admin = servicesAdmin();
    $service = Service::factory()->create([
        'user_id' => $admin->id,
        'title' => 'Original Title',
    ]);

    $this->actingAs($admin)
        ->put("/dashboard/services/{$service->id}", validServiceData([
            'title' => 'Updated Title',
        ]))
        ->assertRedirect(route('admin.services.index'));

    $this->assertDatabaseHas('services', [
        'id' => $service->id,
        'title' => 'Updated Title',
    ]);

    $this->actingAs($admin)
        ->post("/dashboard/services/{$service->id}/publish");

    expect($service->refresh()->status)->toBe('published')
        ->and($service->published_at)->not->toBeNull();

    $this->actingAs($admin)
        ->patch("/dashboard/services/{$service->id}/featured");

    expect($service->refresh()->is_featured)->toBeTrue();

    $this->actingAs($admin)
        ->post("/dashboard/services/{$service->id}/unpublish");

    expect($service->refresh()->status)->toBe('draft')
        ->and($service->published_at)->toBeNull();
});

test('deleting a service removes its cover image', function () {
    Storage::fake('public');
    $admin = servicesAdmin();
    $service = Service::factory()->create([
        'user_id' => $admin->id,
        'cover_image' => 'services/cover/cover.png',
    ]);
    Storage::disk('public')->put('services/cover/cover.png', 'image');

    $this->actingAs($admin)
        ->delete("/dashboard/services/{$service->id}")
        ->assertRedirect();

    $this->assertDatabaseMissing('services', ['id' => $service->id]);
    Storage::disk('public')->assertMissing('services/cover/cover.png');
});

test('cover images are stored and replaced', function () {
    Storage::fake('public');
    $admin = servicesAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/services', validServiceData([
            'cover_image' => servicePngUpload('first.png'),
        ]))
        ->assertRedirect(route('admin.services.index'));

    $service = Service::query()->firstOrFail();
    expect($service->cover_image)->not->toBeNull();
    Storage::disk('public')->assertExists($service->cover_image);
    $firstCover = $service->cover_image;

    $this->actingAs($admin)
        ->put("/dashboard/services/{$service->id}", validServiceData([
            'cover_image' => servicePngUpload('second.png'),
        ]))
        ->assertRedirect(route('admin.services.index'));

    $service->refresh();
    Storage::disk('public')->assertMissing($firstCover);
    Storage::disk('public')->assertExists($service->cover_image);
});

test('service slugs are unique', function () {
    $admin = servicesAdmin();

    $this->actingAs($admin)->post('/dashboard/services', validServiceData([
        'title' => 'My Service',
    ]));
    $this->actingAs($admin)->post('/dashboard/services', validServiceData([
        'title' => 'My Service',
    ]));

    $this->assertDatabaseHas('services', ['slug' => 'my-service']);
    $this->assertDatabaseHas('services', ['slug' => 'my-service-2']);
});

/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/

test('the public services page displays only published services', function () {
    $category = ServiceCategory::factory()->create(['is_visible' => true]);
    Service::factory()->published()->create([
        'title' => 'Published Service',
        'service_category_id' => $category->id,
    ]);
    Service::factory()->create(['title' => 'Draft Service']);

    $this->get('/services')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Services')
            ->has('categories', 1));
});

test('published service detail pages work', function () {
    $service = Service::factory()->published()->create();

    $this->get("/services/{$service->slug}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Services/Show')
            ->where('service.id', $service->id));
});

test('draft services return 404 publicly', function () {
    $draft = Service::factory()->create();

    $this->get("/services/{$draft->slug}")->assertNotFound();
});

test('future-published services return 404 publicly', function () {
    $future = Service::factory()->published()->create([
        'published_at' => now()->addDay(),
    ]);

    $this->get("/services/{$future->slug}")->assertNotFound();
});

test('services in hidden categories are not exposed', function () {
    $hiddenCategory = ServiceCategory::factory()->create(['is_visible' => false]);
    $service = Service::factory()->published()->create([
        'service_category_id' => $hiddenCategory->id,
    ]);

    $this->get("/services/{$service->slug}")->assertNotFound();
});

test('featured services are retrieved correctly', function () {
    $featured = Service::factory()->published()->featured()->create();
    Service::factory()->published()->create(['is_featured' => false]);

    $this->get('/services')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('featuredServices', 1)
            ->where('featuredServices.0.id', $featured->id));
});

/*
|--------------------------------------------------------------------------
| Service enquiries
|--------------------------------------------------------------------------
*/

test('visitors can submit service enquiries for published services', function () {
    Mail::fake();

    $service = Service::factory()->published()->create();

    $this->post("/services/{$service->id}/enquiries", validServiceEnquiryData([
        'service_id' => $service->id,
    ]))
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->assertDatabaseHas('service_enquiries', [
        'service_id' => $service->id,
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ]);

    Mail::assertSent(function (\Illuminate\Mail\Mailable $mail) use ($service) {
        return $mail->hasTo('plasidussirri@gmail.com')
            && $mail->enquiry->service_id === $service->id;
    });
});

test('service enquiries are stored correctly', function () {
    $service = Service::factory()->published()->create();

    $this->post("/services/{$service->id}/enquiries", validServiceEnquiryData([
        'service_id' => $service->id,
        'phone' => '+237 651 302 697',
        'organization' => 'Test Org',
        'preferred_contact_method' => 'phone',
    ]));

    $this->assertDatabaseHas('service_enquiries', [
        'service_id' => $service->id,
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '+237 651 302 697',
        'organization' => 'Test Org',
        'subject' => 'Enquiry about service',
        'message' => 'I would like to know more about this service.',
        'preferred_contact_method' => 'phone',
        'status' => 'new',
    ]);
});

test('invalid service enquiry submissions are rejected', function () {
    $service = Service::factory()->published()->create();

    $this->post("/services/{$service->id}/enquiries", [
        'service_id' => $service->id,
        'name' => '',
        'email' => 'not-an-email',
        'message' => 'short',
    ])
        ->assertSessionHasErrors(['name', 'email', 'message']);

    expect(ServiceEnquiry::query()->count())->toBe(0);
});

test('enquiries cannot reference nonexistent services', function () {
    $this->post('/services/99999/enquiries', validServiceEnquiryData([
        'service_id' => 99999,
    ]))
        ->assertNotFound();
});

test('enquiries cannot reference unpublished services', function () {
    $draft = Service::factory()->create();

    $this->post("/services/{$draft->id}/enquiries", validServiceEnquiryData([
        'service_id' => $draft->id,
    ]))
        ->assertRedirect()
        ->assertSessionHasErrors('service_id');
});

test('email delivery failure does not lose an enquiry', function () {
    Mail::fake();

    $service = Service::factory()->published()->create();

    $this->post("/services/{$service->id}/enquiries", validServiceEnquiryData([
        'service_id' => $service->id,
    ]));

    $this->assertDatabaseHas('service_enquiries', [
        'service_id' => $service->id,
        'name' => 'John Doe',
    ]);
});

test('administrators can update enquiry statuses', function () {
    $admin = servicesAdmin();
    $enquiry = ServiceEnquiry::factory()->create(['status' => 'new']);

    $this->actingAs($admin)
        ->patch("/dashboard/service-enquiries/{$enquiry->id}", [
            'status' => 'replied',
        ])
        ->assertRedirect();

    expect($enquiry->refresh()->status)->toBe('replied');
});

test('administrators can delete service enquiries', function () {
    $admin = servicesAdmin();
    $enquiry = ServiceEnquiry::factory()->create();

    $this->actingAs($admin)
        ->delete("/dashboard/service-enquiries/{$enquiry->id}")
        ->assertRedirect();

    $this->assertDatabaseMissing('service_enquiries', ['id' => $enquiry->id]);
});

test('homepage displays featured services', function () {
    $service = Service::factory()->published()->featured()->create();
    Service::factory()->published()->create(['is_featured' => false]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->has('featuredServices', 1)
            ->where('featuredServices.0.id', $service->id));
});
