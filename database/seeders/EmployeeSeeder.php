<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'employee_id' => 'TSEL123456',
            'name' => 'Budi Karyawan',
            'email' => 'budi@telkom.co.id',
            'password' => Hash::make('Karyawan@123'),
            'department' => 'Marketing',
            'position' => 'Staff',
            'is_active' => true,
        ]);
    }
}
