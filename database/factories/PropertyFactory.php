<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Property::class;


    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true), // ex: "Villa bord de mer"
            'description' => fake()->paragraph(3),
            'price_per_night' => fake()->randomFloat(2, 50, 300), // entre 50€ et 300€
            'city' => fake()->city(),
            'user_id' => User::factory(), // sera écrasé dans le seeder
            'image' => 'https://picsum.photos/640/480?random=' . rand(1, 1000),


        ];
    }
}
