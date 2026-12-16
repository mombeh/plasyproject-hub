<?php

use App\Models\Article;
use App\Models\Course;
use App\Models\HomepageSection;
use App\Models\HomepageSettings;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;
use function Pest\Laravel\actingAs;

function homepageAdmin(): User
{
    return User::factory()->admin()->create();
}

test('homepage renders with dynamic content', function () {
    HomepageSettings::query()->firstOrCreate([], [
        'hero_heading' => 'Custom hero heading',
        'hero_subtitle' => 'Custom hero subtitle.',
        'hero_primary_cta_text' => 'View Work',
        'hero_primary_cta_url' => 'https://example.com/portfolio',
        'hero_secondary_cta_text' => 'Learn More',
        'hero_secondary_cta_url' => 'https://example.com/learn',
        'about_heading' => 'Custom about heading.',
        'about_description' => 'Custom about description.',
        'about_button_text' => 'Contact Me',
        'about_button_url' => 'https://example.com/contact',
        'promo_heading' => 'Custom promo heading.',
        'promo_description' => 'Custom promo description.',
        'promo_button_text' => 'Reach Out',
        'promo_button_url' => 'https://example.com/contact',
    ]);

    Project::factory()->published()->featured()->create([
        'title' => 'Featured Project One',
    ]);

    $response = $this->get('/');

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('homepageSettings.hero_heading', 'Custom hero heading')
            ->where('homepageSettings.about_heading', 'Custom about heading.')
            ->where('homepageSettings.promo_heading', 'Custom promo heading.')
            ->has('portfolioProjects', 1));
});

test('homepage renders defaults when no settings exist', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('homepageSettings.hero_heading', 'Turning ideas into structured work')
            ->where('homepageSettings.about_heading', 'Bringing structure, knowledge and people together.'));
});

test('guests cannot access homepage management', function () {
    $this->get('/dashboard/homepage')->assertRedirect(route('login'));
});

test('non-administrators cannot access homepage management', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard/homepage')
        ->assertForbidden();
});

test('administrators can access homepage management', function () {
    $admin = homepageAdmin();

    $this->actingAs($admin)
        ->get('/dashboard/homepage')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Homepage/Edit')
            ->has('settings')
            ->has('sections'));
});

test('administrators can update homepage settings', function () {
    $admin = homepageAdmin();

    $settings = HomepageSettings::query()->firstOrCreate([], [
        'hero_heading' => 'Old heading',
        'hero_subtitle' => 'Old subtitle.',
        'hero_primary_cta_text' => 'Old CTA',
        'hero_primary_cta_url' => 'https://example.com/portfolio',
        'hero_secondary_cta_text' => 'Old CTA 2',
        'hero_secondary_cta_url' => 'https://example.com/learn',
        'about_heading' => 'Old about.',
        'about_description' => 'Old about description.',
        'about_button_text' => 'Old button',
        'about_button_url' => 'https://example.com/contact',
        'promo_heading' => 'Old promo.',
        'promo_description' => 'Old promo description.',
        'promo_button_text' => 'Old promo button',
        'promo_button_url' => 'https://example.com/contact',
    ]);

    $this->actingAs($admin)
        ->put('/dashboard/homepage', [
            'hero_heading' => 'New hero heading',
            'hero_subtitle' => 'New hero subtitle.',
            'hero_primary_cta_text' => 'New Primary',
            'hero_primary_cta_url' => 'https://example.com/services',
            'hero_secondary_cta_text' => 'New Secondary',
            'hero_secondary_cta_url' => 'https://example.com/about',
            'hero_image' => 'https://example.com/hero.jpg',
            'about_heading' => 'New about heading.',
            'about_description' => 'New about description.',
            'about_button_text' => 'New about button',
            'about_button_url' => 'https://example.com/contact',
            'promo_heading' => 'New promo heading.',
            'promo_description' => 'New promo description.',
            'promo_button_text' => 'New promo button',
            'promo_button_url' => 'https://example.com/contact',
        ])
        ->assertRedirect(route('admin.homepage.edit'))
        ->assertSessionHas('success');

    expect($settings->refresh()->hero_heading)->toBe('New hero heading');
    expect($settings->refresh()->hero_image)->toBe('https://example.com/hero.jpg');
});

test('updating homepage settings does not create duplicate records', function () {
    $admin = homepageAdmin();

    HomepageSettings::query()->firstOrCreate([], [
        'hero_heading' => 'Original',
        'hero_subtitle' => 'Original subtitle.',
        'hero_primary_cta_text' => 'Original CTA',
        'hero_primary_cta_url' => 'https://example.com/portfolio',
        'hero_secondary_cta_text' => 'Original CTA 2',
        'hero_secondary_cta_url' => 'https://example.com/learn',
        'about_heading' => 'Original about.',
        'about_description' => 'Original about description.',
        'about_button_text' => 'Original button',
        'about_button_url' => 'https://example.com/contact',
        'promo_heading' => 'Original promo.',
        'promo_description' => 'Original promo description.',
        'promo_button_text' => 'Original promo button',
        'promo_button_url' => 'https://example.com/contact',
    ]);

    $this->actingAs($admin)
        ->put('/dashboard/homepage', [
            'hero_heading' => 'Updated',
            'hero_subtitle' => 'Updated subtitle.',
            'hero_primary_cta_text' => 'Updated Primary',
            'hero_primary_cta_url' => 'https://example.com/services',
            'hero_secondary_cta_text' => 'Updated Secondary',
            'hero_secondary_cta_url' => 'https://example.com/about',
            'about_heading' => 'Updated about.',
            'about_description' => 'Updated about description.',
            'about_button_text' => 'Updated about button',
            'about_button_url' => 'https://example.com/contact',
            'promo_heading' => 'Updated promo.',
            'promo_description' => 'Updated promo description.',
            'promo_button_text' => 'Updated promo button',
            'promo_button_url' => 'https://example.com/contact',
        ])
        ->assertRedirect();

    expect(HomepageSettings::query()->count())->toBe(1);
});

test('invalid homepage settings input is rejected', function () {
    $admin = homepageAdmin();

    $this->actingAs($admin)
        ->put('/dashboard/homepage', [
            'hero_heading' => '',
            'hero_subtitle' => '',
            'hero_primary_cta_text' => '',
            'hero_primary_cta_url' => '',
            'hero_secondary_cta_text' => '',
            'hero_secondary_cta_url' => '',
            'about_heading' => '',
            'about_description' => '',
            'about_button_text' => '',
            'about_button_url' => '',
            'promo_heading' => '',
            'promo_description' => '',
            'promo_button_text' => '',
            'promo_button_url' => '',
        ])
        ->assertSessionHasErrors([
            'hero_heading',
            'hero_subtitle',
            'hero_primary_cta_text',
            'hero_primary_cta_url',
            'hero_secondary_cta_text',
            'hero_secondary_cta_url',
            'about_heading',
            'about_description',
            'about_button_text',
            'about_button_url',
            'promo_heading',
            'promo_description',
            'promo_button_text',
            'promo_button_url',
        ]);
});

test('section visibility can be toggled by administrator', function () {
    $admin = homepageAdmin();

    $section = HomepageSection::query()->firstOrCreate(
        ['section_key' => 'promo'],
        [
            'heading' => 'Promotional Section',
            'description' => 'Promo section description.',
            'is_visible' => true,
            'sort_order' => 7,
        ]
    );

    $this->actingAs($admin)
        ->patch("/dashboard/homepage/sections/{$section->id}", [
            'heading' => 'Promotional Section',
            'description' => 'Promo section description.',
            'is_visible' => '0',
            'sort_order' => 7,
        ])
        ->assertRedirect(route('admin.homepage.edit'));

    expect($section->refresh()->is_visible)->toBeFalse();
});

test('section toggle preserves saved content when hidden', function () {
    $admin = homepageAdmin();

    $section = HomepageSection::query()->firstOrCreate(
        ['section_key' => 'promo'],
        [
            'heading' => 'Promotional Section',
            'description' => 'Promo section description.',
            'is_visible' => true,
            'sort_order' => 7,
        ]
    );

    $this->actingAs($admin)
        ->patch("/dashboard/homepage/sections/{$section->id}", [
            'heading' => 'Promotional Section',
            'description' => 'Promo section description.',
            'is_visible' => '0',
            'sort_order' => 7,
        ]);

    expect($section->refresh()->heading)->toBe('Promotional Section');
    expect($section->refresh()->is_visible)->toBeFalse();
});

test('section can be re-enabled after being hidden', function () {
    $admin = homepageAdmin();

    $section = HomepageSection::query()->firstOrCreate(
        ['section_key' => 'promo'],
        [
            'heading' => 'Promotional Section',
            'description' => 'Promo section description.',
            'is_visible' => false,
            'sort_order' => 7,
        ]
    );

    $this->actingAs($admin)
        ->patch("/dashboard/homepage/sections/{$section->id}", [
            'heading' => 'Promotional Section',
            'description' => 'Promo section description.',
            'is_visible' => '1',
            'sort_order' => 7,
        ]);

    expect($section->refresh()->is_visible)->toBeTrue();
});

test('homepage hides sections that are not visible', function () {
    HomepageSection::query()->update(['is_visible' => false]);
    HomepageSection::query()->where('section_key', 'hero')->update(['is_visible' => true]);
    HomepageSection::query()->where('section_key', 'about')->update(['is_visible' => true]);
    HomepageSection::query()->where('section_key', 'projects')->update(['is_visible' => true]);
    HomepageSection::query()->where('section_key', 'learning')->update(['is_visible' => true]);
    HomepageSection::query()->where('section_key', 'services')->update(['is_visible' => true]);
    HomepageSection::query()->where('section_key', 'articles')->update(['is_visible' => true]);
    HomepageSection::query()->where('section_key', 'promo')->update(['is_visible' => false]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('visibleSections', array_values(array_diff(
                ['hero', 'about', 'projects', 'learning', 'services', 'articles', 'promo'],
                ['promo']
            ))));
});

test('featured projects come from published portfolio projects', function () {
    Project::factory()->published()->featured()->create([
        'title' => 'Featured Project',
    ]);
    Project::factory()->published()->create([
        'title' => 'Regular Project',
    ]);
    Project::factory()->create([
        'title' => 'Draft Project',
        'status' => 'draft',
        'published_at' => null,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('portfolioProjects', 2));
});

test('draft projects are excluded from homepage', function () {
    Project::factory()->published()->create([
        'title' => 'Published Project',
    ]);
    Project::factory()->create([
        'title' => 'Draft Project',
        'status' => 'draft',
        'published_at' => null,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('portfolioProjects.0.title', 'Published Project'));
});

test('featured courses come from published courses', function () {
    Course::factory()->published()->featured()->create([
        'title' => 'Featured Course',
    ]);
    Course::factory()->published()->create([
        'title' => 'Regular Course',
    ]);
    Course::factory()->create([
        'title' => 'Draft Course',
        'status' => 'draft',
        'published_at' => null,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('featuredCourses', 2));
});

test('draft courses are excluded from homepage', function () {
    Course::factory()->published()->create([
        'title' => 'Published Course',
    ]);
    Course::factory()->create([
        'title' => 'Draft Course',
        'status' => 'draft',
        'published_at' => null,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('featuredCourses.0.title', 'Published Course'));
});

test('featured services come from published services', function () {
    Service::factory()->published()->featured()->create([
        'title' => 'Featured Service',
    ]);
    Service::factory()->published()->create([
        'title' => 'Regular Service',
    ]);
    Service::factory()->create([
        'title' => 'Draft Service',
        'status' => 'draft',
        'published_at' => null,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('featuredServices', 1)
            ->where('featuredServices.0.title', 'Featured Service'));
});

test('draft services are excluded from homepage', function () {
    Service::factory()->published()->featured()->create([
        'title' => 'Published Featured Service',
    ]);
    Service::factory()->create([
        'title' => 'Draft Service',
        'status' => 'draft',
        'published_at' => null,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('featuredServices.0.title', 'Published Featured Service'));
});

test('latest published articles appear on homepage', function () {
    Article::query()->create([
        'user_id' => null,
        'title' => 'Latest Article',
        'slug' => 'latest-article',
        'excerpt' => 'An excerpt.',
        'cover_image' => null,
        'content' => [],
        'category' => 'General',
        'tags' => [],
        'status' => 'published',
        'published_at' => now(),
    ]);
    Article::query()->create([
        'user_id' => null,
        'title' => 'Draft Article',
        'slug' => 'draft-article',
        'excerpt' => 'An excerpt.',
        'cover_image' => null,
        'content' => [],
        'category' => 'General',
        'tags' => [],
        'status' => 'draft',
        'published_at' => null,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('latestArticles', 1)
            ->where('latestArticles.0.title', 'Latest Article'));
});

test('empty content collections are handled safely', function () {
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('portfolioProjects', [])
            ->where('featuredCourses', [])
            ->where('featuredServices', [])
            ->where('latestArticles', []));
});
