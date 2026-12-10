<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Person;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin Account
        $adminEmail = env('ADMIN_EMAIL', 'admin@example.com');
        $adminPassword = env('ADMIN_PASSWORD', 'password123');
        $adminName = env('ADMIN_NAME', 'Administrator');

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => $adminName,
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Pegawai Demo Account
        $pegawaiPerson = Person::firstOrCreate(
            ['identity_number' => 'PEG001'],
            [
                'name' => 'Demo Pegawai',
                'category' => 'Pegawai',
                'department' => 'Administrasi',
                'email' => 'pegawai@example.com',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pegawai@example.com'],
            [
                'name' => 'Demo Pegawai',
                'password' => Hash::make('password123'),
                'role' => 'Pegawai',
                'person_id' => $pegawaiPerson->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 3. Mahasiswa Demo Account
        $mahasiswaPerson = Person::firstOrCreate(
            ['identity_number' => 'MHS001'],
            [
                'name' => 'Demo Mahasiswa',
                'category' => 'Mahasiswa',
                'department' => 'Teknik Informatika',
                'email' => 'mahasiswa@example.com',
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@example.com'],
            [
                'name' => 'Demo Mahasiswa',
                'password' => Hash::make('password123'),
                'role' => 'Mahasiswa',
                'person_id' => $mahasiswaPerson->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}


