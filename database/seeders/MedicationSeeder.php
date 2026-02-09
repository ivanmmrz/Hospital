<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Medication;

class MedicationSeeder extends Seeder
{
    public function run(): void
    {
        $medications = [
            [
                'name' => 'Paracetamol',
                'description' => 'Alivia dolor y reduce la fiebre',
                'category' => 'Analgésicos',
                'presentation' => 'Tabletas',
                'dosage' => '500 mg',
                'price' => 2.50,
                'stock' => 100,
                'is_active' => true,
            ],
            [
                'name' => 'Ibuprofeno',
                'description' => 'Antiinflamatorio y analgésico',
                'category' => 'Analgésicos',
                'presentation' => 'Tabletas',
                'dosage' => '600 mg',
                'price' => 3.00,
                'stock' => 80,
                'is_active' => true,
            ],
            [
                'name' => 'Aspirina',
                'description' => 'Alivia dolor leve a moderado',
                'category' => 'Analgésicos',
                'presentation' => 'Tabletas',
                'dosage' => '100 mg',
                'price' => 16.00,
                'stock' => 60,
                'is_active' => true,
            ],
            [
                'name' => 'Amoxicilina',
                'description' => 'Antibiótico de amplio espectro',
                'category' => 'Antibióticos',
                'presentation' => 'Cápsulas',
                'dosage' => '250 mg',
                'price' => 3.00,
                'stock' => 40,
                'is_active' => true,
            ],
            [
                'name' => 'Azitromicina',
                'description' => 'Antibiótico para infecciones respiratorias',
                'category' => 'Antibióticos',
                'presentation' => 'Tabletas',
                'dosage' => '500 mg',
                'price' => 4.00,
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Loratadina',
                'description' => 'Alivia síntomas de alergia',
                'category' => 'Antihistamínicos',
                'presentation' => 'Tabletas',
                'dosage' => '10 mg',
                'price' => 1.50,
                'stock' => 70,
                'is_active' => true,
            ],
            [
                'name' => 'Vitamina C',
                'description' => 'Refuerza el sistema inmunológico',
                'category' => 'Vitaminas',
                'presentation' => 'Tabletas',
                'dosage' => '1000 mg',
                'price' => 18.50,
                'stock' => 120,
                'is_active' => true,
            ],
        ];

        foreach ($medications as $medication) {
            Medication::create($medication);
        }
    }
}