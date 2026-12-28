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
            'name' => 'Project Management',
            'slug' => 'project-management',
            'description' => 'Templates and guides for project management.',
            'sort_order' => 1,
            'is_visible' => true,
        ])
        ->assertRedirect(route('admin.resources.categories.index'));

    $category = ResourceCategory::query()->where('slug', 'project-management')->firstOrFail();

    expect($category->name)->toBe('Project Management');

    $this->actingAs($admin)
        ->put("/dashboard/resources/categories/{$category->id}", [
            'name' => 'Project Management Templates',
            'slug' => 'project-management-templates',
            'description' => 'Updated description.',
            'sort_order' => 2,
            'is_visible' => true,
        ])
        ->assertRedirect(route('admin.resources.categories.index'));

    expect($category->refresh()->name)->toBe('Project Management Templates');

    $this->actingAs($admin)
        ->delete("/dashboard/resources/categories/{$category->id}")
        ->assertRedirect(route('admin.resources.categories.index'));

    expect(ResourceCategory::query()->count())->toBe(0);
});

test('categories with associated resources cannot be deleted', function () {
    $admin = resourceAdmin();
    $category = ResourceCategory::factory()->create(['name' => 'Templates']);
    LearningResource::factory()->create(['resource_category_id' => $category->id]);

    $this->actingAs($admin)
        ->delete("/dashboard/resources/categories/{$category->id}")
        ->assertSessionHasErrors('category');

    expect(ResourceCategory::query()->count())->toBe(1);
});
