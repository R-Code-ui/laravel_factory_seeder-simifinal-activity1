<?php

namespace Database\Factories;

use App\Models\departments;
use App\Models\vehicles;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\employees>
 */
class EmployeesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'department_id' => departments::factory(),
            'name' => $this->faker->name(),
            'salary' => $this->faker->randomFloat(2, 150000, 9200000),
            'vehicle_id' => $this->faker->boolean(99) ? vehicles::factory() : null
        ];
    }
}
