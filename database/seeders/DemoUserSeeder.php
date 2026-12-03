<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Deux comptes de démonstration (admin + utilisateur).
 * Crée les comptes seulement s'ils n'existent pas (un mot de passe changé n'est jamais écrasé).
 * ⚠️ Changer ces mots de passe (page Utilisateurs) avant une vraie mise en production.
 */
class DemoUserSeeder extends Seeder
{
    public const ACCOUNTS = [
        [
            'name' => 'Administrateur',
            'email' => 'admin@reporting.local',
            'password' => 'Admin@2026',
            'role' => 'admin',
            'can_kyntus' => true,
            'can_tesseo' => true,
        ],
        [
            'name' => 'Utilisateur',
            'email' => 'utilisateur@reporting.local',
            'password' => 'User@2026',
            'role' => 'viewer',
            'can_kyntus' => true,
            'can_tesseo' => true,
        ],
    ];

    public function run(): void
    {
        foreach (self::ACCOUNTS as $account) {
            User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                    'is_active' => true,
                    'can_kyntus' => $account['can_kyntus'],
                    'can_tesseo' => $account['can_tesseo'],
                ]
            );
        }
    }
}
