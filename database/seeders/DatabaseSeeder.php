<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $name = config('auth.admin.name');
        $email = config('auth.admin.email');
        $password = config('auth.admin.password');

        if (! is_string($password) || $password === '') {
            throw new RuntimeException(
                'ADMIN_PASSWORD must be configured before seeding the administrator.'
            );
        }

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('A valid ADMIN_EMAIL must be configured.');
        }

        // Fortify lowercases the login email (fortify.lowercase_usernames), so store it the same way.
        $email = Str::lower($email);

        $user = User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => is_string($name) && $name !== '' ? $name : 'Sirri Placidus',
                'password' => $password,
                'email_verified_at' => now(),
            ],
        );

        $user->forceFill(['is_admin' => true])->save();
    }
}
