<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Role: Créer 4 users propriétaires et 5 users Vacanciers
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'), 
            'role' => User::ROLE_ADMIN,
        ]);

        // 5 propriétaires
        User::factory()->count(5)->create([
            'role' => User::ROLE_PROPRIETAIRE,
        ]);

        // 10 vacanciers
        User::factory()->count(10)->create([
            'role' => User::ROLE_VACANCIER,
        ]);

    }
}
