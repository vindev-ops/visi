<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@visi.local'],
            [
                'name' => 'Administrator',
                'password' => 'SupervisiTest!2026',
                'email_verified_at' => now(),
                'role' => 'admin',
                'is_active' => true,
            ],
        );
    }
}
