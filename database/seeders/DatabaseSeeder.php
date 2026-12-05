<?php

namespace Database\Seeders;

use App\Models\Sector;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SectorSeeder::class);

        $techSector = Sector::where('name', 'Tecnología e Informática')->first();
        $healthSector = Sector::where('name', 'Sanidad y Salud')->first();

        User::firstOrCreate(
            ['email' => 'admin@roomsmatch.es'],
            [
                'name' => 'Administrador Rooms-Match',
                'password' => Hash::make('Admin1234!'),
                'role' => 'administrador',
                'sector_id' => null,
                'city' => 'Málaga',
                'bio' => 'Cuenta de administración de la plataforma.',
            ]
        );

        User::firstOrCreate(
            ['email' => 'propietario@roomsmatch.es'],
            [
                'name' => 'Carlos Propietario',
                'password' => Hash::make('Propietario1234!'),
                'role' => 'propietario',
                'sector_id' => $techSector?->id,
                'city' => 'Málaga',
                'bio' => 'Propietario de vivienda compartida en Teatinos.',
            ]
        );

        User::firstOrCreate(
            ['email' => 'inquilino@roomsmatch.es'],
            [
                'name' => 'Laura Inquilina',
                'password' => Hash::make('Inquilino1234!'),
                'role' => 'inquilino',
                'sector_id' => $healthSector?->id,
                'city' => 'Málaga',
                'bio' => 'Enfermera buscando habitación tranquila por temporada media.',
            ]
        );
    }
}