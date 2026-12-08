<?php

namespace Database\Factories;

use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pegawai>
 */
class PegawaiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pegawai' => fake()->name(),
            'ruangan' => fake()->randomElement(['IGD', 'Rawat Inap', 'Rawat Jalan', 'Laboratorium']),
            'tim' => fake()->randomElement(['Tim A', 'Tim B', 'Tim C']),
        ];
    }
}
