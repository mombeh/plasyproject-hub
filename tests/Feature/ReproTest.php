<?php
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
test('repro resource create full', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)
        ->post('/dashboard/learning/resources', [
            'title' => 'Planning Guide',
            'description' => 'A guide',
            'file' => UploadedFile::fake()->create('guide.pdf', 12, 'application/pdf'),
            'course_category_id' => 1,
            'resource_category_id' => 1,
            'resource_type' => 'general',
            'sort_order' => 5,
            'status' => 'draft',
        ])
        ->assertRedirect(route('admin.learning.resources.index'));
});
