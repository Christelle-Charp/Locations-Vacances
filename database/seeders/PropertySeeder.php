<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Property;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // On récupère tous les utilisateurs propriétaires
        $proprietaires = User::where('role', User::ROLE_PROPRIETAIRE)->get();

        foreach ($proprietaires as $user) {
            // On génère entre 2 et 3 propriétés pour chaque propriétaire
            Property::factory()
                ->count(rand(2, 3))
                ->create([
                    'user_id' => $user->id,
                ]);
        }

    }
}
