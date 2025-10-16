<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\vehicles>
 */
class VehiclesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'brand' => $this->faker->randomElement([
                'Toyota', 'Honda', 'Ford', 'BMW', 'Mercedes', 'Tesla', 'Chevrolet'
            ]),
            'price' => $this->faker->randomFloat(2, 10000, 90000),
        ];
    }
}
