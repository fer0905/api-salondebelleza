<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            [
                'nombre' => 'Corte de cabello',
                'descripcion' => 'Asesoría de imagen, lavado y corte personalizado.',
                'duracion_minutos' => 45,
                'precio' => 250.00,
                'activo' => true,
            ],
            [
                'nombre' => 'Aplicación de tinte o retoque',
                'descripcion' => 'Coloración completa o retoque de raíz con sellado.',
                'duracion_minutos' => 90,
                'precio' => 650.00,
                'activo' => true,
            ],
            [
                'nombre' => 'Peinado y brushing',
                'descripcion' => 'Secado, estilizado y fijación para evento o día a día.',
                'duracion_minutos' => 40,
                'precio' => 300.00,
                'activo' => true,
            ],
            [
                'nombre' => 'Manicure con gel',
                'descripcion' => 'Limpieza de cutícula, limado, esmaltado en gel e hidratación.',
                'duracion_minutos' => 60,
                'precio' => 350.00,
                'activo' => true,
            ],
            [
                'nombre' => 'Servicio inactivo de prueba',
                'descripcion' => 'Servicio deshabilitado para probar validación de servicios activos.',
                'duracion_minutos' => 30,
                'precio' => 200.00,
                'activo' => false,
            ],
        ];

        foreach ($servicios as $servicio) {
            Servicio::updateOrCreate(
                ['nombre' => $servicio['nombre']],
                $servicio
            );
        }
    }
}