<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Staff>
 */
class StaffFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'grade' => $this->faker->randomElement(['SOF. 1RO.', 'MY.', 'SUBTTE.', 'TEC. II']),
            'name' => mb_strtoupper($this->faker->firstName, 'UTF-8'),
            'pat_surname' => mb_strtoupper($this->faker->lastName, 'UTF-8'),
            'mat_surname' => mb_strtoupper($this->faker->lastName, 'UTF-8'),
            'code' => $this->faker->unique()->bothify('STF###'),
            'departamento_id' => $this->faker->numberBetween(1, 5), 
            'status' => $this->faker->boolean(100),
        ];
    }
}
