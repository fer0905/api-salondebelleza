<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CitaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'estilista_id' => $this->estilista_id,
            'cliente_id' => $this->cliente_id,
            'fecha_inicio' => $this->fecha_inicio?->toIso8601String(),
            'fecha_fin' => $this->fecha_fin?->toIso8601String(),
            'estado' => $this->estado,
            'total' => number_format((float) $this->total, 2, '.', ''),
            'notas' => $this->notas,
            'estilista' => new EstilistaResource($this->whenLoaded('estilista')),
            'cliente' => new ClienteResource($this->whenLoaded('cliente')),
            'servicios' => ServicioResource::collection($this->whenLoaded('servicios')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
