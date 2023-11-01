<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        \App\Models\User::factory()->create([
            'CodUser' => 'LACM',
            'name' => 'Leidi Andrea Caseres Maruja',
            'email' => 'LACM@gmaiil.com',
            'password' => bcrypt("12345"),
            'tipo' => 1
        ]);
    }
}
