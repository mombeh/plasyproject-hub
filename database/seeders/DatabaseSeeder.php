<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $name = config('auth.admin.name');
        $email = config('auth.admin.email');
        $password = config('auth.admin.password');

        $user = User::query()->firstOrCreate(
            ['email' => is_string($email) && $email !== '' ? $email : 'plasidussirri@gmail.com'],
            [
                'name' => is_string($name) && $name !== '' ? $name : 'Sirri Placidus',
                'password' => is_string($password) && $password !== '' ? $password : 'password',
                'email_verified_at' => now(),
            ],
        );

        $user->forceFill(['is_admin' => true])->save();
    }
}
