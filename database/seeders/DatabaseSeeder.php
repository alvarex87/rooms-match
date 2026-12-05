<?php

namespace Database\Seeders;

use App\Models\Room;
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
        $eduSector = Sector::where('name', 'Educación y Docencia')->first();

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

        $owner = User::firstOrCreate(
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

        $sampleRooms = [
            [
                'title' => 'Habitación luminosa junto a Hospital Regional y metro',
                'description' => 'Habitación exterior con escritorio, fibra óptica y ambiente tranquilo ideal para personal sanitario o teletrabajo.',
                'city' => 'Málaga',
                'district' => 'Carranque / Hospitales',
                'sector_id' => $healthSector?->id,
                'monthly_price' => 420.00,
                'is_available' => true,
            ],
            [
                'title' => 'Habitación amplia en Teatinos para perfil IT / remoto',
                'description' => 'Piso reformado con buena conexión a transporte y zona tranquila de estudio/trabajo.',
                'city' => 'Málaga',
                'district' => 'Teatinos',
                'sector_id' => $techSector?->id,
                'monthly_price' => 450.00,
                'is_available' => true,
            ],
            [
                'title' => 'Habitación tranquila cerca del centro para curso/estancia',
                'description' => 'Estancia cómoda y luminosa para profesionales o docentes de media estancia.',
                'city' => 'Marbella',
                'district' => 'Centro',
                'sector_id' => $eduSector?->id,
                'monthly_price' => 480.00,
                'is_available' => true,
            ],
        ];

        foreach ($sampleRooms as $roomData) {
            Room::firstOrCreate(
                [
                    'user_id' => $owner->id,
                    'title' => $roomData['title'],
                ],
                $roomData
            );
        }
    }
}