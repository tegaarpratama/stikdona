<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Shift::create([
            'name' => 'Shift Pagi',
            'checkin_start' => '07:00:00',
            'checkin_end' => '08:00:00',
            'checkout_start' => '16:00:00',
            'checkout_end' => '18:00:00',
            'late_after' => '08:01:00',
            'is_active' => true,
        ]);
    }
}
