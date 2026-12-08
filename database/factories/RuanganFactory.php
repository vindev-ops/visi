<?php

namespace Database\Factories;

use App\Models\Ruangan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ruangan>
 */
class RuanganFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_ruangan' => strtoupper(fake()->unique()->bothify('RG-###')),
            'nama_ruangan' => fake()->unique()->words(2, true),
            'keterangan' => fake()->optional()->sentence(),
        ];
    }
}
