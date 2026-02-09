<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Room;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'apellido' => 'General',
            'cedula' => 'ADMIN-0001',
            'email' => 'admin@hospital.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->call(MedicationSeeder::class);
    }
}