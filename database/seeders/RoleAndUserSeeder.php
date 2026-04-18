<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Membuat role jika belum ada
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $wargaRole = Role::firstOrCreate(['name' => 'warga']);

        // 2. Membuat user admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'], // cek apakah email sudah ada
            [
                'name' => 'Admin',
                'password' => Hash::make('password'), // gunakan password yang aman
            ]
        );
        $admin->assignRole($adminRole);

        // 3. Membuat user warga
        $warga = User::firstOrCreate(
            ['email' => 'warga@example.com'],
            [
                'name' => 'Warga',
                'password' => Hash::make('password'),
            ]
        );
        $warga->assignRole($wargaRole);
    }
}
