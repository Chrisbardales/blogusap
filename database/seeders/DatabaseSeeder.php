<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed de datos iniciales del sistema.
     */
    public function run(): void
    {
        // Usuario administrador para acceder al panel
        User::updateOrCreate(
            ['email' => 'admin@blogusap.com'],
            [
                'name' => 'Christopher R. Bardales Garcia',
                'password' => Hash::make('root123'),
                'email_verified_at' => now(),
            ]
        );
    }
}