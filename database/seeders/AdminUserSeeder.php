<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$email || !$password) {
            throw new RuntimeException('Définissez ADMIN_EMAIL et ADMIN_PASSWORD dans .env.');
        }

        User::updateOrCreate(
            ['email' => strtolower($email)],
            [
                'name' => env('ADMIN_NAME', 'Administrateur'),
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_active' => true,
                'can_kyntus' => true,
                'can_tesseo' => true,
            ]
        );
    }
}
