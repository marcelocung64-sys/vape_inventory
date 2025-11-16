<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Level 1 - Company (Super Admin)
        User::create([
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role_level' => 1,
            'can_delete' => true,
            'can_view_report' => true,
            'can_create_member' => true,
            'can_create_promo' => true,
        ]);

        // Create Level 2 - Manager (example)
        User::create([
            'username' => 'manager',
            'password' => Hash::make('password'),
            'role_level' => 2,
            'assigned_stores' => [],
            'can_delete' => true,
            'can_view_report' => true,
            'can_create_member' => false,
            'can_create_promo' => true,
        ]);

        // Create Level 3 - Vaporista (example)
        User::create([
            'username' => 'vaporista',
            'password' => Hash::make('password'),
            'role_level' => 3,
            'assigned_stores' => [],
            'can_delete' => false,
            'can_view_report' => false,
            'can_create_member' => false,
            'can_create_promo' => false,
        ]);
    }
}

