<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('seeder refuses to run without an admin password', function () {
    config(['auth.admin.password' => null]);

    $this->seed(DatabaseSeeder::class);
})->throws(RuntimeException::class, 'ADMIN_PASSWORD');

test('seeder creates a verified admin who can log in even with a mixed-case email', function () {
    config([
        'auth.admin.name' => 'Seeded Admin',
        'auth.admin.email' => 'Admin.Person@Example.com',
        'auth.admin.password' => 'seeded-admin-password',
    ]);

    $this->seed(DatabaseSeeder::class);

    $admin = User::query()->sole();

    expect($admin->email)->toBe('admin.person@example.com')
        ->and($admin->is_admin)->toBeTrue()
        ->and($admin->hasVerifiedEmail())->toBeTrue();

    $this->post(route('login.store'), [
        'email' => 'Admin.Person@Example.com',
        'password' => 'seeded-admin-password',
    ])->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($admin);
    $this->get(route('dashboard'))->assertOk();
});

test('re-running the seeder does not duplicate the admin', function () {
    config([
        'auth.admin.email' => 'admin@example.com',
        'auth.admin.password' => 'seeded-admin-password',
    ]);

    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(User::query()->count())->toBe(1);
});
