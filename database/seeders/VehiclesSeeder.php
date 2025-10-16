<?php

namespace Database\Seeders;

use App\Models\vehicles;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehiclesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        vehicles::factory()->count(20)->create();
    }
}
