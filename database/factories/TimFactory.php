<?php

namespace Database\Factories;

use App\Models\Ruangan;
use App\Models\Tim;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tim>
 */
class TimFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_tim' => fake()->unique()->words(2, true),
            'ruangan_id' => Ruangan::factory(),
        ];
    }
}
