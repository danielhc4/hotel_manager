<?php

namespace Database\Factories;

use App\Models\BonusesType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BonusesType>
 */
class BonusesTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'amount' => fake()->randomFloat(2, 100, 5000),
        ];
    }
}
