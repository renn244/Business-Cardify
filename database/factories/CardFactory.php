<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Card>
 */
class CardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'company' => fake()->company(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->randomDigit(),
            'website' => fake()->url(),
            'address' => fake()->address(),
            'logo_path' => 'logos/nintendo.png',
            'favorite' => fake()->boolean($chanceOfGettingTrue = 20),
        ];
    }
}
