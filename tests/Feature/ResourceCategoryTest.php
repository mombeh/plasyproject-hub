<?php

use App\Models\LearningResource;
use App\Models\ResourceCategory;
use App\Models\User;

function resourceAdmin(): User
{
    return User::factory()->admin()->create();
}

/*
|--------------------------------------------------------------------------
| Authorization
|--------------------------------------------------------------------------
*/

test('guests cannot access resource category management', function () {
    $this->get('/dashboard/resources/categories')->assertRedirect(route('login'));
    $this->post('/dashboard/resources/categories', [
        'name' => 'Project Management',
        'slug' => 'project-management',
    ])->assertRedirect(route('login'));
});

test('authenticated non-administrators cannot manage resource categories', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/dashboard/resources/categories')->assertForbidden();
    $this->actingAs($user)->post('/dashboard/resources/categories', [
        'name' => 'Project Management',
        'slug' => 'project-management',
    ])->assertForbidden();
});

/*
|--------------------------------------------------------------------------
| Resource categories
|--------------------------------------------------------------------------
*/

test('administrators can create, edit and delete resource categories', function () {
    $admin = resourceAdmin();

    $this->actingAs($admin)
        ->post('/dashboard/resources/categories', [
            'name' => 'Print Templates',
            'slug' => 'print-templates',
            'description' => 'Printable project templates.',
            'sort_order' => 1,
            'is_visible' => true,
        ])
        ->assertRedirect(route('admin.resources.categories.index'));

    $category = ResourceCategory::query()->where('slug', 'print-templates')->firstOrFail();

    expect($category->name)->toBe('Print Templates');

    $this->actingAs($admin)
        ->put("/dashboard/resources/categories/{$category->id}", [
            'name' => 'Print Templates & Forms',
            'slug' => 'print-templates-forms',
            'description' => 'Updated description.',
            'sort_order' => 2,
            'is_visible' => true,
        ])
        ->assertRedirect(route('admin.resources.categories.index'));

    expect($category->refresh()->name)->toBe('Print Templates & Forms');

    $this->actingAs($admin)
        ->get('/dashboard/resources/categories')
        ->assertOk();

    $this->actingAs($admin)
        ->delete("/dashboard/resources/categories/{$category->id}")
        ->assertRedirect(route('admin.resources.categories.index'));

    $this->assertDatabaseMissing('resource_categories', ['id' => $category->id]);
});

test('categories with associated resources cannot be deleted', function () {
    $admin = resourceAdmin();
    $category = ResourceCategory::factory()->create(['name' => 'Print Templates']);
    LearningResource::factory()->create(['resource_category_id' => $category->id]);

    $this->actingAs($admin)
        ->delete("/dashboard/resources/categories/{$category->id}")
        ->assertSessionHasErrors('category');

    expect(ResourceCategory::query()->where('id', $category->id)->exists())->toBeTrue();
});
