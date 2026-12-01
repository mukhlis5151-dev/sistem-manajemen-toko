<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('admin.password');

        if (! is_string($password) || $password === '') {
            throw new RuntimeException('Set ADMIN_PASSWORD in the environment before seeding the admin account.');
        }

        User::firstOrCreate(
            ['email' => config('admin.email')],
            [
                'name' => 'Administrator',
                'password' => $password,
            ],
        );
    }
}
