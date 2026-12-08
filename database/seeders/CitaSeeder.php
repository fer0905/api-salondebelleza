<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Models\Cliente;
use App\Models\Estilista;
use App\Models\Servicio;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CitaSeeder extends Seeder
{
    public function run(): void
    {
        $estilista = Estilista::first();
        $cliente = Cliente::first();
        $servicios = Servicio::where('activo', true)->take(2)->get();

        if (!$estilista || !$cliente || $servicios->isEmpty()) {
            return;
        }

        $inicio = Carbon::tomorrow()->setTime(10, 0, 0);
        $duracionTotal = (int) $servicios->sum('duracion_minutos');
        $fin = (clone $inicio)->addMinutes($duracionTotal);
        $total = $servicios->sum('precio');

        $cita = Cita::firstOrCreate(
            [
                'estilista_id' => $estilista->id,
                'cliente_id' => $cliente->id,
                'fecha_inicio' => $inicio,
            ],
            [
                'fecha_fin' => $fin,
                'estado' => 'pendiente',
                'total' => $total,
                'notas' => 'Cita inicial generada por seeder.',
            ]
        );

        $pivotData = [];
        foreach ($servicios as $servicio) {
            $pivotData[$servicio->id] = [
                'duracion_minutos' => $servicio->duracion_minutos,
                'precio_unitario' => $servicio->precio,
            ];
        }

        $cita->servicios()->syncWithoutDetaching($pivotData);
    }
}