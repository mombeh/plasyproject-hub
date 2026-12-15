<?php

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function portfolioAdmin(): User
{
    return User::factory()->admin()->create();
}

function portfolioPngUpload(string $name = 'cover.png'): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'portfolio-image-').'.png';
    file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII='));

    return new UploadedFile($path, $name, 'image/png', null, true);
}

function validProjectData(array $overrides = []): array
{
    return [
        ...[
            'title' => 'Sample Portfolio Project',
            'slug' => '',
            'excerpt' => 'A short description of the project.',
            'description' => 'A full description of the project.',
            'category' => 'Consulting',
            'technologies' => ['Trello', 'Google Workspace'],
            'problem' => 'The challenge.',
            'objectives' => 'The objectives.',
            'approach' => 'The approach.',
            'responsibilities' => 'My responsibilities.',
            'results' => 'The results.',
            'status' => 'draft',
            'is_featured' => false,
        ],
        ...$overrides,
    ];
}

/*
|--------------------------------------------------------------------------
| Administrator access
|--------------------------------------------------------------------------
*/

test('guests cannot access project management', function () {
    $this->get('/dashboard/portfolio')
        ->assertRedirect(route('login'));

    $this->post('/dashboard/portfolio', validProjectData())
        ->assertRedirect(route('login'));
});

test('authenticated non-administrators cannot manage projects', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard/portfolio')
        ->assertForbidden();

    $this->actingAs($user)
        ->post('/dashboard/portfolio', validProjectData())
        ->assertForbidden();
});

test('administrators can access project management', function () {
    $project = Project::factory()->create([
        'user_id' => portfolioAdmin()->id,
    ]);

    $this->actingAs($project->author)
        ->get('/dashboard/portfolio')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Projects/Index')
            ->has('projects.data', 1)
        );

    $this->actingAs($project->author)
        ->get('/dashboard/portfolio/create')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Admin/Projects/Create'));

    $this->actingAs($project->author)
        ->get("/dashboard/portfolio/{$project->id}/edit")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Projects/Edit')
            ->where('project.id', $project->id)
        );
});

/*
|--------------------------------------------------------------------------
| Project management
|--------------------------------------------------------------------------
*/

test('administrator can create a draft project with a generated slug', function () {
    $admin = portfolioAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/portfolio', validProjectData())
        ->assertRedirect('/dashboard/portfolio');

    $this->assertDatabaseHas('projects', [
        'title' => 'Sample Portfolio Project',
        'slug' => 'sample-portfolio-project',
        'status' => 'draft',
        'user_id' => $admin->id,
    ]);
});

test('slugs remain unique when titles repeat', function () {
    $admin = portfolioAdmin();

    $this->actingAs($admin)->post('/dashboard/portfolio', validProjectData());
    $this->actingAs($admin)->post('/dashboard/portfolio', validProjectData());

    $this->assertDatabaseHas('projects', ['slug' => 'sample-portfolio-project']);
    $this->assertDatabaseHas('projects', ['slug' => 'sample-portfolio-project-2']);
});

test('the slug column has a database level unique constraint', function () {
    $project = Project::factory()->create();

    expect(fn () => Project::factory()->create(['slug' => $project->slug]))
        ->toThrow(QueryException::class);
});

test('administrator can create a published featured project', function () {
    $admin = portfolioAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/portfolio', validProjectData([
            'slug' => 'my-featured-project',
            'status' => 'published',
            'is_featured' => true,
        ]))
        ->assertRedirect('/dashboard/portfolio');

    $project = Project::query()->where('slug', 'my-featured-project')->first();

    expect($project)->not->toBeNull()
        ->and($project->status)->toBe('published')
        ->and($project->is_featured)->toBeTrue()
        ->and($project->published_at)->not->toBeNull();
});

test('invalid project information is rejected', function () {
    $admin = portfolioAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/portfolio', validProjectData([
            'title' => '',
            'status' => 'bogus',
            'live_url' => 'not-a-url',
        ]))
        ->assertSessionHasErrors(['title', 'status', 'live_url']);
});

test('administrator can edit a project', function () {
    $admin = portfolioAdmin();
    $project = Project::factory()->create([
        'user_id' => $admin->id,
        'title' => 'Old Title',
    ]);

    $this->actingAs($admin)
        ->put("/dashboard/portfolio/{$project->id}", validProjectData([
            'title' => 'Updated Title',
        ]))
        ->assertRedirect('/dashboard/portfolio');

    $this->assertDatabaseHas('projects', [
        'id' => $project->id,
        'title' => 'Updated Title',
    ]);
});

test('administrator can delete a project', function () {
    $admin = portfolioAdmin();
    $project = Project::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin)
        ->from('/dashboard/portfolio')
        ->delete("/dashboard/portfolio/{$project->id}")
        ->assertRedirect('/dashboard/portfolio');

    $this->assertDatabaseMissing('projects', ['id' => $project->id]);
});

test('administrator can publish and unpublish a project', function () {
    $admin = portfolioAdmin();
    $project = Project::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin)
        ->from('/dashboard/portfolio')
        ->post("/dashboard/portfolio/{$project->id}/publish")
        ->assertRedirect('/dashboard/portfolio');

    $project->refresh();

    expect($project->status)->toBe('published')
        ->and($project->published_at)->not->toBeNull();

    $this->actingAs($admin)
        ->from('/dashboard/portfolio')
        ->post("/dashboard/portfolio/{$project->id}/unpublish")
        ->assertRedirect('/dashboard/portfolio');

    $project->refresh();

    expect($project->status)->toBe('draft')
        ->and($project->published_at)->toBeNull();
});

test('administrator can toggle the featured flag', function () {
    $admin = portfolioAdmin();
    $project = Project::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin)
        ->from('/dashboard/portfolio')
        ->patch("/dashboard/portfolio/{$project->id}/featured")
        ->assertRedirect('/dashboard/portfolio');

    expect($project->refresh()->is_featured)->toBeTrue();
});

test('administrators can preview an unpublished project', function () {
    $admin = portfolioAdmin();
    $project = Project::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin)
        ->get("/dashboard/portfolio/{$project->id}/preview")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio/Show')
            ->where('project.id', $project->id)
            ->where('preview', true)
        );

    auth()->logout();

    $this->get("/dashboard/portfolio/{$project->id}/preview")
        ->assertRedirect(route('login'));
});

/*
|--------------------------------------------------------------------------
| Image uploads
|--------------------------------------------------------------------------
*/

test('administrator can upload a featured image', function () {
    Storage::fake('public');
    $admin = portfolioAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/portfolio', validProjectData([
            'featured_image' => portfolioPngUpload(),
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect('/dashboard/portfolio');

    $project = Project::query()->where('slug', 'sample-portfolio-project')->first();

    expect($project->featured_image)->not->toBeNull();

    Storage::disk('public')->assertExists($project->featured_image);
});

test('non-image uploads are rejected', function () {
    Storage::fake('public');
    $admin = portfolioAdmin();

    $path = tempnam(sys_get_temp_dir(), 'portfolio-file-').'.txt';
    file_put_contents($path, 'not an image');

    $this->actingAs($admin)
        ->post('/dashboard/portfolio', validProjectData([
            'featured_image' => new UploadedFile($path, 'notes.txt', 'text/plain', null, true),
        ]))
        ->assertSessionHasErrors('featured_image');
});

test('replacing the featured image deletes the old stored file', function () {
    Storage::fake('public');
    $admin = portfolioAdmin();

    Storage::disk('public')->put('projects/featured/old.png', 'old image');

    $project = Project::factory()->create([
        'user_id' => $admin->id,
        'featured_image' => 'projects/featured/old.png',
    ]);

    $this->actingAs($admin)
        ->post("/dashboard/portfolio/{$project->id}", [
            ...validProjectData(['title' => $project->title]),
            '_method' => 'put',
            'featured_image' => portfolioPngUpload('new-cover.png'),
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect('/dashboard/portfolio');

    $project->refresh();

    expect($project->featured_image)->not->toBe('projects/featured/old.png');

    Storage::disk('public')->assertMissing('projects/featured/old.png');
    Storage::disk('public')->assertExists($project->featured_image);
});

test('deleting a project deletes its stored images', function () {
    Storage::fake('public');
    $admin = portfolioAdmin();

    Storage::disk('public')->put('projects/gallery/one.png', 'image');

    $project = Project::factory()->create([
        'user_id' => $admin->id,
        'gallery' => ['projects/gallery/one.png'],
    ]);

    $this->actingAs($admin)
        ->from('/dashboard/portfolio')
        ->delete("/dashboard/portfolio/{$project->id}")
        ->assertRedirect('/dashboard/portfolio');

    Storage::disk('public')->assertMissing('projects/gallery/one.png');
});

/*
|--------------------------------------------------------------------------
| Public publishing
|--------------------------------------------------------------------------
*/

test('draft projects do not appear on the public portfolio page', function () {
    Project::factory()->create(['status' => 'draft', 'published_at' => null]);

    $this->get('/portfolio')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio')
            ->has('projects', 0)
        );
});

test('published projects appear on the public portfolio page', function () {
    $published = Project::factory()->published()->create();

    $this->get('/portfolio')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio')
            ->has('projects', 1)
            ->where('projects.0.slug', $published->slug)
        );
});

test('unpublished projects return 404 on their public case study route', function () {
    $draft = Project::factory()->create([
        'status' => 'draft',
        'published_at' => null,
    ]);

    $future = Project::factory()->published()->create([
        'published_at' => now()->addDay(),
    ]);

    $this->get("/portfolio/{$draft->slug}")->assertNotFound();
    $this->get("/portfolio/{$future->slug}")->assertNotFound();
});

test('published projects can be opened by slug', function () {
    $published = Project::factory()->published()->create();

    $this->get("/portfolio/{$published->slug}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio/Show')
            ->where('project.slug', $published->slug)
        );
});

test('homepage shows the latest published projects like the blog section', function () {
    $featured = Project::factory()->published()->featured()->create([
        'published_at' => now()->subDays(30),
    ]);
    $latest = Project::factory()->published()->create();

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->has('portfolioProjects', 2)
            ->where('portfolioProjects.0.slug', $latest->slug)
            ->where('portfolioProjects.1.slug', $featured->slug)
        );
});

test('published projects appear on the homepage even when none are featured', function () {
    $published = Project::factory()->published()->create();

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->has('portfolioProjects', 1)
            ->where('portfolioProjects.0.slug', $published->slug)
        );
});
