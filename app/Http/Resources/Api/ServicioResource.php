<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServicioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $pivotData = $this->whenPivotLoaded('cita_servicio', function () {
            return [
                'duracion_minutos' => (int) $this->pivot->duracion_minutos,
                'precio_unitario' => number_format((float) $this->pivot->precio_unitario, 2, '.', ''),
            ];
        });

        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'duracion_minutos' => (int) $this->duracion_minutos,
            'precio' => number_format((float) $this->precio, 2, '.', ''),
            'activo' => (bool) $this->activo,
            'detalle_cita' => $pivotData,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}