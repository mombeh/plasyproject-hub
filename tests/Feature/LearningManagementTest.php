<?php

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CourseModule;
use App\Models\LearningResource;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function learningAdmin(): User
{
    return User::factory()->admin()->create();
}

function learningPngUpload(string $name = 'cover.png'): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'learning-image-').'.png';
    file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII='));

    return new UploadedFile($path, $name, 'image/png', null, true);
}

function validCourseData(array $overrides = []): array
{
    return [
        ...[
            'title' => 'Sample Learning Course',
            'slug' => '',
            'excerpt' => 'A short course excerpt.',
            'description' => 'A full course description.',
            'difficulty' => 'beginner',
            'estimated_duration' => '2 hours',
            'technologies' => ['Trello'],
            'status' => 'draft',
            'is_featured' => false,
        ],
        ...$overrides,
    ];
}

function validLessonData(array $overrides = []): array
{
    return [
        ...[
            'title' => 'Sample Lesson',
            'slug' => '',
            'excerpt' => 'A short lesson excerpt.',
            'content' => [
                'type' => 'doc',
                'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Lesson body.'],
                        ],
                    ],
                ],
            ],
            'video_url' => '',
            'estimated_minutes' => 10,
            'status' => 'draft',
        ],
        ...$overrides,
    ];
}

/**
 * @return array{0: Course, 1: CourseModule, 2: Lesson}
 */
function publishedCourseStructure(): array
{
    $course = Course::factory()->published()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->published()->forModule($module)->create();

    return [$course, $module, $lesson];
}

/*
|--------------------------------------------------------------------------
| Administrator access
|--------------------------------------------------------------------------
*/

test('guests cannot access learning management', function () {
    $this->get('/dashboard/learning')
        ->assertRedirect(route('login'));

    $this->get('/dashboard/learning/courses')
        ->assertRedirect(route('login'));

    $this->get('/dashboard/learning/resources')
        ->assertRedirect(route('login'));
});

test('authenticated non-administrators cannot manage learning content', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard/learning')
        ->assertForbidden();

    $this->actingAs($user)
        ->post('/dashboard/learning/courses', validCourseData())
        ->assertForbidden();
});

test('administrators can access the learning dashboard', function () {
    $this->actingAs(learningAdmin())
        ->get('/dashboard/learning')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Learning/Index')
            ->has('stats.courses')
            ->has('recentCourses'));
});

/*
|--------------------------------------------------------------------------
| Categories
|--------------------------------------------------------------------------
*/

test('administrators can create and delete categories', function () {
    $admin = learningAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/learning/categories', [
            'name' => 'Project Management',
            'topics' => ['Scope', 'Scheduling'],
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('course_categories', [
        'name' => 'Project Management',
        'slug' => 'project-management',
    ]);

    $category = CourseCategory::query()->where('slug', 'project-management')->firstOrFail();

    $this->actingAs($admin)
        ->delete("/dashboard/learning/categories/{$category->id}")
        ->assertRedirect();

    $this->assertDatabaseMissing('course_categories', ['id' => $category->id]);
});

test('categories with assigned courses cannot be deleted', function () {
    $admin = learningAdmin();
    $category = CourseCategory::factory()->create();
    Course::factory()->create(['course_category_id' => $category->id]);

    $this->actingAs($admin)
        ->delete("/dashboard/learning/categories/{$category->id}")
        ->assertSessionHasErrors('category');

    $this->assertDatabaseHas('course_categories', ['id' => $category->id]);
});

/*
|--------------------------------------------------------------------------
| Courses
|--------------------------------------------------------------------------
*/

test('administrators can create a course with a generated unique slug', function () {
    $admin = learningAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/learning/courses', validCourseData())
        ->assertRedirect(route('admin.learning.courses.index'));

    $this->actingAs($admin)
        ->post('/dashboard/learning/courses', validCourseData())
        ->assertRedirect(route('admin.learning.courses.index'));

    $this->assertDatabaseHas('courses', ['slug' => 'sample-learning-course']);
    $this->assertDatabaseHas('courses', ['slug' => 'sample-learning-course-2']);
    expect(Course::query()->count())->toBe(2);
});

test('course creation validates difficulty and status', function () {
    $this->actingAs(learningAdmin())
        ->post('/dashboard/learning/courses', validCourseData([
            'difficulty' => 'expert',
            'status' => 'archived',
        ]))
        ->assertSessionHasErrors(['difficulty', 'status']);

    expect(Course::query()->count())->toBe(0);
});

test('administrators can update, publish, unpublish and feature a course', function () {
    $admin = learningAdmin();
    $course = Course::factory()->create([
        'user_id' => $admin->id,
        'title' => 'Original Title',
    ]);

    $this->actingAs($admin)
        ->put("/dashboard/learning/courses/{$course->id}", validCourseData([
            'title' => 'Updated Title',
        ]))
        ->assertRedirect(route('admin.learning.courses.index'));

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'title' => 'Updated Title',
    ]);

    $this->actingAs($admin)
        ->post("/dashboard/learning/courses/{$course->id}/publish");

    expect($course->refresh()->status)->toBe('published')
        ->and($course->published_at)->not->toBeNull();

    $this->actingAs($admin)
        ->patch("/dashboard/learning/courses/{$course->id}/featured");

    expect($course->refresh()->is_featured)->toBeTrue();

    $this->actingAs($admin)
        ->post("/dashboard/learning/courses/{$course->id}/unpublish");

    expect($course->refresh()->status)->toBe('draft')
        ->and($course->published_at)->toBeNull();
});

test('deleting a course deletes its modules and lessons', function () {
    $admin = learningAdmin();
    [$course, $module, $lesson] = publishedCourseStructure();

    $this->actingAs($admin)
        ->delete("/dashboard/learning/courses/{$course->id}")
        ->assertRedirect();

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    $this->assertDatabaseMissing('course_modules', ['id' => $module->id]);
    $this->assertDatabaseMissing('lessons', ['id' => $lesson->id]);
});

test('course cover images are stored, replaced and cleaned up', function () {
    Storage::fake('public');
    $admin = learningAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/learning/courses', validCourseData([
            'cover_image' => learningPngUpload('first.png'),
        ]))
        ->assertRedirect(route('admin.learning.courses.index'));

    $course = Course::query()->firstOrFail();
    expect($course->cover_image)->not->toBeNull();
    Storage::disk('public')->assertExists($course->cover_image);
    $firstCover = $course->cover_image;

    $this->actingAs($admin)
        ->put("/dashboard/learning/courses/{$course->id}", validCourseData([
            'cover_image' => learningPngUpload('second.png'),
        ]))
        ->assertRedirect(route('admin.learning.courses.index'));

    $course->refresh();
    Storage::disk('public')->assertMissing($firstCover);
    Storage::disk('public')->assertExists($course->cover_image);

    $secondCover = $course->cover_image;

    $this->actingAs($admin)
        ->delete("/dashboard/learning/courses/{$course->id}");

    Storage::disk('public')->assertMissing($secondCover);
});

/*
|--------------------------------------------------------------------------
| Modules
|--------------------------------------------------------------------------
*/

test('administrators can create, publish, reorder and delete modules', function () {
    $admin = learningAdmin();
    $course = Course::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin)
        ->post("/dashboard/learning/courses/{$course->id}/modules", [
            'title' => 'Getting Started',
            'status' => 'draft',
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post("/dashboard/learning/courses/{$course->id}/modules", [
            'title' => 'Going Deeper',
            'status' => 'draft',
        ])
        ->assertRedirect();

    $modules = $course->modules()->orderBy('id')->get();
    expect($modules)->toHaveCount(2);

    $this->actingAs($admin)
        ->post("/dashboard/learning/courses/{$course->id}/modules/{$modules[0]->id}/publish");

    expect($modules[0]->refresh()->status)->toBe('published');

    $this->actingAs($admin)
        ->patch("/dashboard/learning/courses/{$course->id}/modules/reorder", [
            'module_ids' => [$modules[1]->id, $modules[0]->id],
        ])
        ->assertRedirect();

    expect($modules[1]->refresh()->sort_order)->toBe(0)
        ->and($modules[0]->refresh()->sort_order)->toBe(1);

    $this->actingAs($admin)
        ->delete("/dashboard/learning/courses/{$course->id}/modules/{$modules[0]->id}")
        ->assertRedirect();

    $this->assertDatabaseMissing('course_modules', ['id' => $modules[0]->id]);
});

/*
|--------------------------------------------------------------------------
| Lessons
|--------------------------------------------------------------------------
*/

test('administrators can create lessons with slugs unique within a module', function () {
    $admin = learningAdmin();
    $course = Course::factory()->create(['user_id' => $admin->id]);
    $module = CourseModule::factory()->create(['course_id' => $course->id]);

    $this->actingAs($admin)
        ->post("/dashboard/learning/courses/{$course->id}/modules/{$module->id}/lessons", validLessonData([
            'slug' => 'intro',
        ]))
        ->assertRedirect(route('admin.learning.courses.show', $course));

    $this->actingAs($admin)
        ->post("/dashboard/learning/courses/{$course->id}/modules/{$module->id}/lessons", validLessonData([
            'slug' => 'intro',
        ]))
        ->assertRedirect(route('admin.learning.courses.show', $course));

    $this->assertDatabaseHas('lessons', [
        'course_module_id' => $module->id,
        'slug' => 'intro',
    ]);
    $this->assertDatabaseHas('lessons', [
        'course_module_id' => $module->id,
        'slug' => 'intro-2',
    ]);
});

test('lesson video URLs must be YouTube or Vimeo', function () {
    $admin = learningAdmin();
    $course = Course::factory()->create(['user_id' => $admin->id]);
    $module = CourseModule::factory()->create(['course_id' => $course->id]);

    $this->actingAs($admin)
        ->post("/dashboard/learning/courses/{$course->id}/modules/{$module->id}/lessons", validLessonData([
            'video_url' => 'https://www.dailymotion.com/video/x12345',
        ]))
        ->assertSessionHasErrors('video_url');

    $this->actingAs($admin)
        ->post("/dashboard/learning/courses/{$course->id}/modules/{$module->id}/lessons", validLessonData([
            'video_url' => 'https://www.youtube.com/watch?v=abc123XYZ',
        ]))
        ->assertRedirect(route('admin.learning.courses.show', $course));

    expect(Lesson::query()->firstOrFail()->video_embed_url)
        ->toBe('https://www.youtube-nocookie.com/embed/abc123XYZ');
});

test('lessons cannot be accessed through an unrelated course or module', function () {
    $admin = learningAdmin();
    [$course, $module, $lesson] = publishedCourseStructure();
    $otherCourse = Course::factory()->create();

    $this->actingAs($admin)
        ->get("/dashboard/learning/courses/{$otherCourse->id}/modules/{$module->id}/lessons/{$lesson->id}/edit")
        ->assertNotFound();
});

test('administrators can publish, reorder and delete lessons', function () {
    $admin = learningAdmin();
    $course = Course::factory()->create(['user_id' => $admin->id]);
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $first = Lesson::factory()->forModule($module)->create(['sort_order' => 0]);
    $second = Lesson::factory()->forModule($module)->create(['sort_order' => 1]);

    $this->actingAs($admin)
        ->post("/dashboard/learning/courses/{$course->id}/modules/{$module->id}/lessons/{$first->id}/publish");

    expect($first->refresh()->status)->toBe('published')
        ->and($first->published_at)->not->toBeNull();

    $this->actingAs($admin)
        ->patch("/dashboard/learning/courses/{$course->id}/modules/{$module->id}/lessons/reorder", [
            'lesson_ids' => [$second->id, $first->id],
        ])
        ->assertRedirect();

    expect($second->refresh()->sort_order)->toBe(0)
        ->and($first->refresh()->sort_order)->toBe(1);

    $this->actingAs($admin)
        ->delete("/dashboard/learning/courses/{$course->id}/modules/{$module->id}/lessons/{$first->id}")
        ->assertRedirect();

    $this->assertDatabaseMissing('lessons', ['id' => $first->id]);
});

/*
|--------------------------------------------------------------------------
| Learning resources
|--------------------------------------------------------------------------
*/

test('administrators can create a resource from an uploaded file', function () {
    Storage::fake('public');
    $admin = learningAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/learning/resources', [
            'title' => 'Planning Guide',
            'file' => UploadedFile::fake()->create('guide.pdf', 12, 'application/pdf'),
            'status' => 'draft',
        ])
        ->assertRedirect(route('admin.learning.resources.index'));

    $resource = LearningResource::query()->firstOrFail();
    expect($resource->file_path)->not->toBeNull()
        ->and($resource->original_filename)->toBe('guide.pdf')
        ->and($resource->external_url)->toBeNull();
    Storage::disk('public')->assertExists($resource->file_path);
});

test('administrators can create a resource from an external URL', function () {
    $this->actingAs(learningAdmin())
        ->post('/dashboard/learning/resources', [
            'title' => 'External Guide',
            'external_url' => 'https://example.com/guide',
            'status' => 'published',
        ])
        ->assertRedirect(route('admin.learning.resources.index'));

    $this->assertDatabaseHas('learning_resources', [
        'title' => 'External Guide',
        'external_url' => 'https://example.com/guide',
        'file_path' => null,
    ]);
});

test('resource creation requires a file or an external URL', function () {
    $this->actingAs(learningAdmin())
        ->post('/dashboard/learning/resources', [
            'title' => 'Empty Resource',
            'status' => 'draft',
        ])
        ->assertSessionHasErrors(['file', 'external_url']);

    expect(LearningResource::query()->count())->toBe(0);
});

test('resource uploads reject unsupported file types', function () {
    Storage::fake('public');

    $this->actingAs(learningAdmin())
        ->post('/dashboard/learning/resources', [
            'title' => 'Bad Upload',
            'file' => UploadedFile::fake()->create('malware.exe', 12, 'application/octet-stream'),
            'status' => 'draft',
        ])
        ->assertSessionHasErrors('file');

    expect(LearningResource::query()->count())->toBe(0);
});

test('replacing a resource file deletes the old file and external links clear the file', function () {
    Storage::fake('public');
    $admin = learningAdmin();
    $resource = LearningResource::factory()->create([
        'user_id' => $admin->id,
        'file_path' => 'learning-resources/original.pdf',
        'external_url' => null,
    ]);
    Storage::disk('public')->put('learning-resources/original.pdf', 'original');

    $this->actingAs($admin)
        ->put("/dashboard/learning/resources/{$resource->id}", [
            'title' => $resource->title,
            'file' => UploadedFile::fake()->create('replacement.pdf', 12, 'application/pdf'),
            'status' => 'draft',
        ])
        ->assertRedirect(route('admin.learning.resources.index'));

    $resource->refresh();
    Storage::disk('public')->assertMissing('learning-resources/original.pdf');
    Storage::disk('public')->assertExists($resource->file_path);
    $replacementPath = $resource->file_path;

    $this->actingAs($admin)
        ->put("/dashboard/learning/resources/{$resource->id}", [
            'title' => $resource->title,
            'external_url' => 'https://example.com/replacement',
            'status' => 'draft',
        ])
        ->assertRedirect(route('admin.learning.resources.index'));

    $resource->refresh();
    expect($resource->external_url)->toBe('https://example.com/replacement')
        ->and($resource->file_path)->toBeNull();
    Storage::disk('public')->assertMissing($replacementPath);
});

test('deleting a resource removes its stored file', function () {
    Storage::fake('public');
    $admin = learningAdmin();
    $resource = LearningResource::factory()->create([
        'user_id' => $admin->id,
        'file_path' => 'learning-resources/delete-me.pdf',
    ]);
    Storage::disk('public')->put('learning-resources/delete-me.pdf', 'contents');

    $this->actingAs($admin)
        ->delete("/dashboard/learning/resources/{$resource->id}")
        ->assertRedirect();

    $this->assertDatabaseMissing('learning_resources', ['id' => $resource->id]);
    Storage::disk('public')->assertMissing('learning-resources/delete-me.pdf');
});

/*
|--------------------------------------------------------------------------
| Public learning pages
|--------------------------------------------------------------------------
*/

test('the learning hub lists only published courses', function () {
    $published = Course::factory()->published()->create();
    Course::factory()->create(['title' => 'Hidden Draft Course']);

    $this->get('/learn')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Learn')
            ->has('courses', 1)
            ->where('courses.0.slug', $published->slug));
});

test('draft and future courses return 404 publicly', function () {
    $draft = Course::factory()->create();
    $future = Course::factory()->published()->create([
        'published_at' => now()->addDay(),
    ]);

    $this->get("/learn/courses/{$draft->slug}")->assertNotFound();
    $this->get("/learn/courses/{$future->slug}")->assertNotFound();
});

test('public course pages show only published modules and lessons', function () {
    [$course, $module] = publishedCourseStructure();
    $draftModule = CourseModule::factory()->draft()->create(['course_id' => $course->id]);
    Lesson::factory()->forModule($draftModule)->published()->create();
    Lesson::factory()->forModule($module)->create(['status' => 'draft']);

    $publishedLessons = $module->lessons()->where('status', 'published')->count();

    $this->get("/learn/courses/{$course->slug}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Learn/Course')
            ->has('modules', 1)
            ->where('modules.0.lessons', fn ($lessons) => count($lessons) === $publishedLessons));
});

test('public lesson pages enforce course, module and lesson visibility', function () {
    [$course, $module, $lesson] = publishedCourseStructure();
    $otherCourse = Course::factory()->published()->create();

    $this->get("/learn/courses/{$course->slug}/lessons/{$lesson->slug}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Learn/Lesson')
            ->where('lesson.slug', $lesson->slug));

    $this->get("/learn/courses/{$otherCourse->slug}/lessons/{$lesson->slug}")
        ->assertNotFound();

    $module->update(['status' => 'draft']);

    $this->get("/learn/courses/{$course->slug}/lessons/{$lesson->slug}")
        ->assertNotFound();
});

test('lesson pages provide previous and next navigation', function () {
    [$course, $module, $first] = publishedCourseStructure();
    $second = Lesson::factory()->published()->forModule($module)->create([
        'sort_order' => 1,
    ]);

    $this->get("/learn/courses/{$course->slug}/lessons/{$first->slug}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('previousLesson', null)
            ->where('nextLesson.slug', $second->slug));
});

test('published resources can be downloaded and external resources redirect', function () {
    Storage::fake('public');
    Storage::disk('public')->put('learning-resources/public-guide.pdf', 'pdf contents');

    $fileResource = LearningResource::factory()->published()->create([
        'file_path' => 'learning-resources/public-guide.pdf',
        'external_url' => null,
        'original_filename' => 'public-guide.pdf',
    ]);

    $externalResource = LearningResource::factory()->published()->create([
        'file_path' => null,
        'external_url' => 'https://example.com/external-guide',
        'original_filename' => null,
        'file_type' => null,
        'file_size' => null,
    ]);

    $downloadResponse = $this->get("/learn/resources/{$fileResource->id}/download")
        ->assertOk();

    expect($downloadResponse->headers->get('Content-Disposition'))
        ->toContain('public-guide.pdf');

    $this->get("/learn/resources/{$externalResource->id}/download")
        ->assertRedirect('https://example.com/external-guide');
});

test('draft resources cannot be downloaded', function () {
    $resource = LearningResource::factory()->create();

    $this->get("/learn/resources/{$resource->id}/download")
        ->assertNotFound();
});

test('published courses appear on the homepage', function () {
    $course = Course::factory()->published()->create();
    Course::factory()->create();

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->has('featuredCourses', 1)
            ->where('featuredCourses.0.slug', $course->slug));
});
