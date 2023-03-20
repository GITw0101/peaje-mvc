<?php

namespace Database\Seeders;

use App\Models\suscripcion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SusceventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        suscripcion::factory()->count(30)->create();
    }
}
