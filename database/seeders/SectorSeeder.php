<?php

namespace Database\Seeders;

use App\Models\Sector;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = [
            'Sanitario',
            'Educación',
            'Administración pública',
            'Estudiante',
            'Opositor',
            'Tecnología y teletrabajo',
            'Otro',
        ];

        foreach ($sectors as $name) {
            Sector::firstOrCreate(['name' => $name]);
        }
    }
}