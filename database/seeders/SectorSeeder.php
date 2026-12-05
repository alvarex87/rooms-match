<?php

namespace Database\Seeders;

use App\Models\Sector;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = [
            'Tecnología e Informática',
            'Sanidad y Salud',
            'Educación y Docencia',
            'Hostelería y Turismo',
            'Ingeniería y Construcción',
            'Comercio y Logística',
            'Administración y Finanzas',
        ];

        foreach ($sectors as $name) {
            Sector::firstOrCreate(['name' => $name]);
        }
    }
}