<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->admin()->create([
            'firstname' => 'Super',
            'lastname' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        User::factory()->manager()->create([
            'firstname' => 'Paul',
            'lastname' => 'Martin',
            'email' => 'manager@example.com',
        ]);

        User::factory()->storekeeper()->create([
            'firstname' => 'Jean',
            'lastname' => 'Dupont',
            'email' => 'storekeeper@example.com',
        ]);

        User::factory()->create([
            'firstname' => 'Luc',
            'lastname' => 'Bernard',
            'email' => 'technician@example.com',
            'role' => UserRole::Technician,
        ]);

        $this->call(ReferentielSeeder::class);
    }
}
