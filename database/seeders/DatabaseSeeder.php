<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Property;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Role: Lancer les seeders
     */
    public function run(): void
    {
        /*//Appel de mon UserSeeder

        $this->call([
            UserSeeder::class,
        ]);*/

        /*//Appel de mon PropertySeeder
        $this->call([
            UserSeeder::class,
            PropertySeeder::class,
        ]);*/

        /*//Appel de mon BookingSeeder
        $this->call([
            UserSeeder::class,
            PropertySeeder::class,
            BookingSeeder::class,
        ]);*/

        //lance tout
        $this->call([
            UserSeeder::class,
            PropertySeeder::class,
            BookingSeeder::class,
        ]);

    }
}
