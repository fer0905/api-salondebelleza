<?php

namespace Database\Seeders;

use App\Models\Estilista;
use Illuminate\Database\Seeder;

class EstilistaSeeder extends Seeder
{
    public function run(): void
    {
        $estilistas = [
            [
                'nombre' => 'Valeria Mendoza',
                'especialidad' => 'Colorimetría y balayage',
                'telefono' => '9711234567',
                'correo' => 'valeria.mendoza@estetica.local',
                'activo' => true,
            ],
            [
                'nombre' => 'Camila Herrera',
                'especialidad' => 'Corte y peinado profesional',
                'telefono' => '9712345678',
                'correo' => 'camila.herrera@estetica.local',
                'activo' => true,
            ],
            [
                'nombre' => 'Sofía Castellanos',
                'especialidad' => 'Manicure, gel y cuidado facial',
                'telefono' => '9713456789',
                'correo' => 'sofia.castellanos@estetica.local',
                'activo' => true,
            ],
        ];

        foreach ($estilistas as $estilista) {
            Estilista::updateOrCreate(
                ['correo' => $estilista['correo']],
                $estilista
            );
        }
    }
}