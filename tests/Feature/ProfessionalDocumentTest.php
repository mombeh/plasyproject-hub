<?php

use App\Models\ProfessionalDocument;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function documentAdmin(): User
{
    return User::factory()->admin()->create();
}

function validDocumentData(array $overrides = []): array
{
    return [
        'title' => 'Professional CV 2026',
        'slug' => '',
        'description' => 'A professional curriculum vitae.',
        'document_type' => 'cv',
        'file' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        'is_primary_cv' => false,
        'is_featured' => false,
        'sort_order' => 0,
        'status' => 'draft',
        'published_at' => null,
        ...$overrides,
    ];
}

/*
|--------------------------------------------------------------------------
| Authorization
|--------------------------------------------------------------------------
*/

test('guests cannot access professional document management', function () {
    $this->get('/dashboard/documents')->assertRedirect(route('login'));
    $this->get('/dashboard/documents/create')->assertRedirect(route('login'));
    $this->post('/dashboard/documents', validDocumentData())->assertRedirect(route('login'));
    $this->get('/dashboard/documents/1/edit')->assertRedirect(route('login'));
});

test('authenticated non-administrators cannot manage professional documents', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/dashboard/documents')->assertForbidden();
    $this->actingAs($user)->post('/dashboard/documents', validDocumentData())->assertForbidden();
});

test('administrators can access and manage professional documents', function () {
    $admin = documentAdmin();

    $this->actingAs($admin)->get('/dashboard/documents')->assertOk();
    $this->actingAs($admin)->get('/dashboard/documents/create')->assertOk();
});

/*
|--------------------------------------------------------------------------
| CV management
|--------------------------------------------------------------------------
*/

test('administrators can upload a cv', function () {
    Storage::fake('public');
    $admin = documentAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/documents', validDocumentData())
        ->assertRedirect(route('admin.documents.index'));

    $document = ProfessionalDocument::query()->firstOrFail();

    expect($document->title)->toBe('Professional CV 2026')
        ->and($document->document_type)->toBe('cv')
        ->and($document->original_filename)->toBe('cv.pdf')
        ->and($document->file_type)->toBe('pdf')
        ->and($document->file_size)->toBe(100)
        ->and($document->file_path)->not->toBeNull();

    Storage::disk('public')->assertExists($document->file_path);
});

test('administrators can replace a cv file without changing its download url', function () {
    Storage::fake('public');
    $admin = documentAdmin();

    $document = ProfessionalDocument::factory()->create([
        'user_id' => $admin->id,
        'document_type' => 'cv',
        'file_path' => 'professional-documents/original.pdf',
        'original_filename' => 'original.pdf',
        'file_type' => 'pdf',
        'status' => 'published',
        'published_at' => now(),
    ]);

    Storage::disk('public')->put('professional-documents/original.pdf', 'original');

    $this->actingAs($admin)
        ->put("/dashboard/documents/{$document->id}", array_merge(validDocumentData(), [
            'file' => UploadedFile::fake()->create('replacement.pdf', 100, 'application/pdf'),
        ]))
        ->assertRedirect(route('admin.documents.index'));

    $document->refresh();

    expect($document->original_filename)->toBe('replacement.pdf')
        ->and($document->file_type)->toBe('pdf')
        ->and($document->file_path)->not->toBe('professional-documents/original.pdf');

    Storage::disk('public')->assertMissing('professional-documents/original.pdf');
    Storage::disk('public')->assertExists($document->file_path);
});

test('administrators can publish and unpublish a cv', function () {
    $admin = documentAdmin();
    $document = ProfessionalDocument::factory()->create([
        'user_id' => $admin->id,
        'document_type' => 'cv',
        'status' => 'draft',
    ]);

    $this->actingAs($admin)
        ->post("/dashboard/documents/{$document->id}/publish")
        ->assertRedirect();

    expect($document->refresh()->status)->toBe('published')
        ->and($document->published_at)->not->toBeNull();

    $this->actingAs($admin)
        ->post("/dashboard/documents/{$document->id}/unpublish")
        ->assertRedirect();

    expect($document->refresh()->status)->toBe('draft')
        ->and($document->published_at)->toBeNull();
});

test('only one primary cv can be designated', function () {
    Storage::fake('public');
    $admin = documentAdmin();

    $first = ProfessionalDocument::factory()->primaryCv()->create([
        'user_id' => $admin->id,
    ]);
    $second = ProfessionalDocument::factory()->primaryCv()->create([
        'user_id' => $admin->id,
        'title' => 'Second Professional CV',
    ]);

    $this->actingAs($admin)
        ->post("/dashboard/documents/{$second->id}/primary-cv")
        ->assertRedirect();

    expect($first->refresh()->is_primary_cv)->toBeFalse();
    expect($second->refresh()->is_primary_cv)->toBeTrue();
    expect(ProfessionalDocument::query()->where('is_primary_cv', true)->count())->toBe(1);
});

test('designating a primary cv publishes it automatically', function () {
    $admin = documentAdmin();
    $document = ProfessionalDocument::factory()->create([
        'user_id' => $admin->id,
        'document_type' => 'cv',
        'status' => 'draft',
        'published_at' => null,
    ]);

    $this->actingAs($admin)
        ->post("/dashboard/documents/{$document->id}/primary-cv")
        ->assertRedirect();

    expect($document->refresh()->is_primary_cv)->toBeTrue();
    expect($document->refresh()->status)->toBe('published');
    expect($document->published_at)->not->toBeNull();
});

/*
|--------------------------------------------------------------------------
| Public CV download
|--------------------------------------------------------------------------
*/

test('public visitors can download the published primary cv', function () {
    Storage::fake('public');
    Storage::disk('public')->put('professional-documents/cv.pdf', 'cv contents');

    $cv = ProfessionalDocument::factory()->primaryCv()->create([
        'file_path' => 'professional-documents/cv.pdf',
        'original_filename' => 'Sirri-CV.pdf',
        'file_type' => 'pdf',
    ]);

    $response = $this->get('/cv/download')->assertOk();

    expect($response->headers->get('Content-Disposition'))->toContain('Sirri-CV.pdf');
});

test('no cv download is available when no primary cv is published', function () {
    ProfessionalDocument::factory()->create([
        'document_type' => 'cv',
        'status' => 'draft',
    ]);

    $this->get('/cv/download')->assertRedirect(route('home'));
});

test('unpublished documents cannot be downloaded publicly', function () {
    $document = ProfessionalDocument::factory()->create(['status' => 'draft']);

    $this->get("/documents/{$document->id}/download")->assertNotFound();
});

test('invalid file types are rejected on document upload', function () {
    Storage::fake('public');
    $admin = documentAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/documents', array_merge(validDocumentData(), [
            'file' => UploadedFile::fake()->create('malware.exe', 100, 'application/octet-stream'),
        ]))
        ->assertSessionHasErrors('file');

    expect(ProfessionalDocument::query()->count())->toBe(0);
});
