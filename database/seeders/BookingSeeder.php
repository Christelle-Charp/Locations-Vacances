<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Booking;
use App\Models\Property;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // On prend tous les utilisateurs
        $users = User::all();
        $properties = Property::all();

        foreach ($users as $user) {
            // On choisit des propriétés qui ne lui appartiennent pas
            $propertiesToBook = $properties
                ->where('user_id', '!=', $user->id)
                ->random(rand(1, 3));

            foreach ($propertiesToBook as $property) {
                $start = fake()->dateTimeBetween('now', '+1 month');
                $end = (clone $start)->modify('+' . rand(2, 5) . ' days');

                if ($property->isAvailableFor($start, $end)) {
                    Booking::create([
                        'user_id' => $user->id,
                        'property_id' => $property->id,
                        'start_date' => $start,
                        'end_date' => $end,
                    ]);
                }
            }
        }

    }

}
