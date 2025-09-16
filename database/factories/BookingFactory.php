<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('now', '+1 month');
        $endDate = (clone $startDate)->modify('+'.rand(2, 7).' days');

        return [
            'user_id' => User::factory(), // sera écrasé dans le seeder
            'property_id' => Property::factory(), // idem
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];

    }
}
