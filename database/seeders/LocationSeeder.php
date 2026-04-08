<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Location::create([
            'name' => 'Gedung Telkom Pusat',
            'latitude' => -6.230752,
            'longitude' => 106.820251,
            'radius_meters' => 400,
            'is_active' => true,
        ]);
    }
}
