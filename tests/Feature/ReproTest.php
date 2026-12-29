<?php
use App\Models\User;
test('repro resource index', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)->get('/dashboard/learning/resources')->assertOk();
});
test('repro resource create', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)->get('/dashboard/learning/resources/create')->assertOk();
});
