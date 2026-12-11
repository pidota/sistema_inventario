<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ejecutar el seeder de roles
        $this->call(RolesSeeder::class);
        
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'rut' => '11111111-1',
            'email' => 'test@example.com',
        ]);
    }
}
