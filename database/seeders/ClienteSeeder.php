<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = [
            [
                'nombre' => 'Mariana López',
                'telefono' => '9714567890',
                'correo' => 'mariana.lopez@cliente.local',
                'notas' => 'Prefiere tintes sin amoníaco.',
            ],
            [
                'nombre' => 'Andrea Guzmán',
                'telefono' => '9715678901',
                'correo' => 'andrea.guzman@cliente.local',
                'notas' => 'Sensibilidad leve en cuero cabelludo.',
            ],
            [
                'nombre' => 'Fernanda Ríos',
                'telefono' => '9716789012',
                'correo' => 'fernanda.rios@cliente.local',
                'notas' => 'Cliente frecuente los fines de semana.',
            ],
        ];

        foreach ($clientes as $cliente) {
            Cliente::updateOrCreate(
                ['correo' => $cliente['correo']],
                $cliente
            );
        }
    }
}
