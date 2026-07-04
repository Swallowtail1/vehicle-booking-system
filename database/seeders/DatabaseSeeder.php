<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Driver;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Manager Operasional',
            'username' => 'manager',
            'email' => 'manager@example.com',
            'password' => Hash::make('password'),
            'role' => 'approver',
        ]);

        User::create([
            'name' => 'General Manager',
            'username' => 'generalmanager',
            'email' => 'generalmanager@example.com',
            'password' => Hash::make('password'),
            'role' => 'approver',
        ]);

        Vehicle::create([
            'code' => 'VH-001',
            'name' => 'Toyota Hilux',
            'plate_number' => 'B 1001 NKL',
            'type' => 'angkutan_barang',
            'ownership' => 'perusahaan',
            'region' => 'Tambang Morowali',
            'status' => 'tersedia',
            'fuel_consumption' => 12,
            'service_schedule' => now()->addMonth(),
        ]);

        Vehicle::create([
            'code' => 'VH-002',
            'name' => 'Toyota HiAce',
            'plate_number' => 'B 2002 NKL',
            'type' => 'angkutan_orang',
            'ownership' => 'sewa',
            'region' => 'Kantor Pusat',
            'status' => 'tersedia',
            'fuel_consumption' => 10,
            'service_schedule' => now()->addWeeks(2),
        ]);

        Vehicle::create([
            'code' => 'VH-003',
            'name' => 'Mitsubishi Canter',
            'plate_number' => 'B 3003 NKL',
            'type' => 'angkutan_barang',
            'ownership' => 'perusahaan',
            'region' => 'Tambang Konawe',
            'status' => 'tersedia',
            'fuel_consumption' => 8,
            'service_schedule' => now()->addDays(20),
        ]);

        Driver::create([
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'status' => 'tersedia',
        ]);

        Driver::create([
            'name' => 'Andi Pratama',
            'phone' => '081298765432',
            'status' => 'tersedia',
        ]);

        Driver::create([
            'name' => 'Rizky Maulana',
            'phone' => '081277788899',
            'status' => 'tersedia',
        ]);
    }
}