<?php

use App\Models\Article;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function articlePayload(array $overrides = []): array
{
    return [
        'title' => 'Planning Projects That Ship',
        'excerpt' => 'How to keep a project on schedule.',
        'content' => ['type' => 'doc', 'content' => [
            ['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => 'Hello world']]],
        ]],
        'category' => 'Project Management',
        'tags' => ['planning', 'delivery'],
        'status' => 'published',
        ...$overrides,
    ];
}

function makeArticle(User $author, array $overrides = []): Article
{
    return Article::query()->create([
        'user_id' => $author->id,
        'title' => 'Article',
        'slug' => 'article-'.uniqid(),
        'content' => ['type' => 'doc', 'content' => []],
        'status' => 'published',
        'published_at' => now()->subDay(),
        ...$overrides,
    ]);
}

test('guests and non-admins cannot reach the blog admin', function () {
    $this->get(route('admin.articles.index'))->assertRedirect(route('login'));
    $this->post(route('admin.articles.store'), articlePayload())->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create());

    $this->get(route('admin.articles.index'))->assertForbidden();
    $this->post(route('admin.articles.store'), articlePayload())->assertForbidden();

    expect(Article::query()->count())->toBe(0);
});

test('admin creates a published article with a unique slug, owned by them', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);

    $this->post(route('admin.articles.store'), articlePayload())
        ->assertRedirect(route('admin.articles.index'));
    $this->post(route('admin.articles.store'), articlePayload())
        ->assertRedirect(route('admin.articles.index'));

    $slugs = Article::query()->orderBy('id')->pluck('slug')->all();
    $first = Article::query()->orderBy('id')->first();

    expect($slugs)->toBe(['planning-projects-that-ship', 'planning-projects-that-ship-2'])
        ->and($first->user_id)->toBe($admin->id)
        ->and($first->published_at)->not->toBeNull()
        ->and($first->tags)->toBe(['planning', 'delivery'])
        ->and($first->content['type'])->toBe('doc');
});

test('article validation rejects bad input and a client-supplied author', function () {
    $admin = User::factory()->admin()->create();
    $other = User::factory()->create();
    $this->actingAs($admin);

    $this->post(route('admin.articles.store'), articlePayload([
        'title' => '',
        'content' => ['type' => 'not-a-doc'],
        'status' => 'archived',
    ]))->assertSessionHasErrors(['title', 'content.type', 'status']);

    $this->post(route('admin.articles.store'), articlePayload(['user_id' => $other->id]));

    expect(Article::query()->sole()->user_id)->toBe($admin->id);
});

test('drafts get no publish date and stay off the public blog', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)
        ->post(route('admin.articles.store'), articlePayload(['status' => 'draft', 'title' => 'Secret Draft']));

    $draft = Article::query()->sole();
    expect($draft->published_at)->toBeNull();

    auth()->logout();

    $this->get(route('blog.show', $draft->slug))->assertNotFound();
    $this->get(route('blog.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Blog/Index')->where('articles.total', 0));
});

test('public blog lists only published articles and shows one by slug', function () {
    $author = User::factory()->create();
    $live = makeArticle($author, ['title' => 'Live post', 'slug' => 'live-post']);
    makeArticle($author, ['title' => 'Scheduled', 'slug' => 'scheduled', 'published_at' => now()->addWeek()]);
    makeArticle($author, ['title' => 'Draft', 'slug' => 'draft', 'status' => 'draft', 'published_at' => null]);

    $this->get(route('blog.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Blog/Index')
            ->where('articles.total', 1)
            ->where('articles.data.0.slug', 'live-post'));

    $this->get(route('blog.show', 'live-post'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Blog/Show')
            ->where('article.id', $live->id)
            ->where('article.author.name', $author->name));

    $this->get(route('blog.show', 'scheduled'))->assertNotFound();
    $this->get(route('blog.show', 'does-not-exist'))->assertNotFound();
});

test('home page shows the three latest published articles', function () {
    $author = User::factory()->create();
    foreach (range(1, 4) as $i) {
        makeArticle($author, ['slug' => "post-{$i}", 'published_at' => now()->subDays(10 - $i)]);
    }

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->has('latestArticles', 3)
            ->where('latestArticles.0.slug', 'post-4'));
});

test('admin updates and deletes an article', function () {
    $admin = User::factory()->admin()->create();
    $article = makeArticle($admin, ['slug' => 'old-slug']);
    $this->actingAs($admin);

    $this->put(route('admin.articles.update', $article), articlePayload([
        'title' => 'Renamed',
        'slug' => 'new-slug',
        'status' => 'draft',
    ]))->assertRedirect(route('admin.articles.index'));

    $article->refresh();
    expect($article->title)->toBe('Renamed')
        ->and($article->slug)->toBe('new-slug')
        ->and($article->published_at)->toBeNull();

    $this->delete(route('admin.articles.destroy', $article))->assertRedirect();
    expect(Article::query()->count())->toBe(0);
});

test('deleting the author keeps their articles', function () {
    $author = User::factory()->admin()->create();
    $article = makeArticle($author);

    $author->delete();

    expect($article->fresh())->not->toBeNull()
        ->and($article->fresh()->user_id)->toBeNull();
});
