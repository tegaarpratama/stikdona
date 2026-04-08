<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'username' => 'admin',

            'email' => 'admin@telkom.co.id',
            'password' => Hash::make('admin123'),
            'department' => 'IT',
            'position' => 'System Administrator',
            'is_active' => true,
        ]);
    }
}
