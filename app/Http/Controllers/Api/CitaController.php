<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CambiarEstadoCitaRequest;
use App\Http\Requests\Api\StoreCitaRequest;
use App\Http\Requests\Api\UpdateCitaRequest;
use App\Http\Resources\Api\CitaResource;
use App\Http\Responses\ApiResponse;
use App\Models\Cita;
use App\Models\Estilista;
use App\Models\Servicio;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CitaController extends Controller
{
    public function index(): JsonResponse
    {
        $citas = Cita::with(['estilista', 'cliente', 'servicios'])
            ->orderBy('fecha_inicio', 'desc')
            ->get();

        return ApiResponse::success(
            CitaResource::collection($citas),
            'Listado de citas obtenido correctamente.'
        );
    }

    public function store(StoreCitaRequest $request): JsonResponse
    {
        $datos = $request->validated();

        $estilista = Estilista::find($datos['estilista_id']);
        if (!$estilista || !$estilista->activo) {
            return ApiResponse::error(
                'La estilista seleccionada no está activa.',
                null,
                422
            );
        }

        $servicios = Servicio::whereIn('id', $datos['servicios'])->get();
        $inactivos = $servicios->where('activo', false);

        if ($inactivos->isNotEmpty()) {
            return ApiResponse::error(
                'Solo se pueden agendar servicios que se encuentren activos.',
                ['servicios_inactivos' => $inactivos->pluck('id')->values()],
                422
            );
        }

        $fechaInicio = Carbon::parse($datos['fecha_inicio']);
        $duracionTotal = (int) $servicios->sum('duracion_minutos');
        $fechaFin = (clone $fechaInicio)->addMinutes($duracionTotal);
        $total = round((float) $servicios->sum('precio'), 2);

        try {
            $cita = DB::transaction(function () use (
                $datos,
                $fechaInicio,
                $fechaFin,
                $total,
                $servicios
            ) {
                $traslape = Cita::where('estilista_id', $datos['estilista_id'])
                    ->where('estado', '!=', 'cancelada')
                    ->where('fecha_inicio', '<', $fechaFin)
                    ->where('fecha_fin', '>', $fechaInicio)
                    ->lockForUpdate()
                    ->exists();

                if ($traslape) {
                    throw new \RuntimeException('TRASLAPE_CITA');
                }

                $cita = Cita::create([
                    'estilista_id' => $datos['estilista_id'],
                    'cliente_id' => $datos['cliente_id'],
                    'fecha_inicio' => $fechaInicio,
                    'fecha_fin' => $fechaFin,
                    'estado' => 'pendiente',
                    'total' => $total,
                    'notas' => $datos['notas'] ?? null,
                ]);

                $pivotData = [];
                foreach ($servicios as $servicio) {
                    $pivotData[$servicio->id] = [
                        'duracion_minutos' => (int) $servicio->duracion_minutos,
                        'precio_unitario' => $servicio->precio,
                    ];
                }

                $cita->servicios()->sync($pivotData);

                return $cita->load(['estilista', 'cliente', 'servicios']);
            });
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'TRASLAPE_CITA') {
                return ApiResponse::error(
                    'La estilista ya tiene otra cita programada en ese horario.',
                    null,
                    409
                );
            }

            throw $e;
        }

        return ApiResponse::success(
            new CitaResource($cita),
            'Cita agendada correctamente.',
            201
        );
    }

    public function show(Cita $cita): JsonResponse
    {
        $cita->load(['estilista', 'cliente', 'servicios']);

        return ApiResponse::success(
            new CitaResource($cita),
            'Detalle de cita obtenido correctamente.'
        );
    }

    public function update(UpdateCitaRequest $request, Cita $cita): JsonResponse
    {
        $datos = $request->validated();

        $estilistaId = $datos['estilista_id'] ?? $cita->estilista_id;
        $clienteId = $datos['cliente_id'] ?? $cita->cliente_id;
        $fechaInicio = isset($datos['fecha_inicio'])
            ? Carbon::parse($datos['fecha_inicio'])
            : Carbon::parse($cita->fecha_inicio);

        $estilista = Estilista::find($estilistaId);
        if (!$estilista || !$estilista->activo) {
            return ApiResponse::error(
                'La estilista seleccionada no está activa.',
                null,
                422
            );
        }

        if (isset($datos['servicios'])) {
            $servicios = Servicio::whereIn('id', $datos['servicios'])->get();
            $inactivos = $servicios->where('activo', false);

            if ($inactivos->isNotEmpty()) {
                return ApiResponse::error(
                    'Solo se pueden agendar servicios que se encuentren activos.',
                    ['servicios_inactivos' => $inactivos->pluck('id')->values()],
                    422
                );
            }

            $duracionTotal = (int) $servicios->sum('duracion_minutos');
            $fechaFin = (clone $fechaInicio)->addMinutes($duracionTotal);
            $total = round((float) $servicios->sum('precio'), 2);
            $pivotData = [];

            foreach ($servicios as $servicio) {
                $pivotData[$servicio->id] = [
                    'duracion_minutos' => (int) $servicio->duracion_minutos,
                    'precio_unitario' => $servicio->precio,
                ];
            }
        } else {
            $cita->loadMissing('servicios');
            $duracionTotal = (int) $cita->servicios->sum('pivot.duracion_minutos');

            if ($duracionTotal <= 0) {
                $duracionTotal = max(1, Carbon::parse($cita->fecha_inicio)->diffInMinutes(Carbon::parse($cita->fecha_fin)));
            }

            $fechaFin = (clone $fechaInicio)->addMinutes($duracionTotal);
            $total = (float) $cita->total;
            $pivotData = null;
        }

        try {
            $citaActualizada = DB::transaction(function () use (
                $cita,
                $datos,
                $estilistaId,
                $clienteId,
                $fechaInicio,
                $fechaFin,
                $total,
                $pivotData
            ) {
                $traslape = Cita::where('estilista_id', $estilistaId)
                    ->where('id', '!=', $cita->id)
                    ->where('estado', '!=', 'cancelada')
                    ->where('fecha_inicio', '<', $fechaFin)
                    ->where('fecha_fin', '>', $fechaInicio)
                    ->lockForUpdate()
                    ->exists();

                if ($traslape) {
                    throw new \RuntimeException('TRASLAPE_CITA');
                }

                $cita->update([
                    'estilista_id' => $estilistaId,
                    'cliente_id' => $clienteId,
                    'fecha_inicio' => $fechaInicio,
                    'fecha_fin' => $fechaFin,
                    'total' => $total,
                    'notas' => array_key_exists('notas', $datos) ? $datos['notas'] : $cita->notas,
                ]);

                if (!is_null($pivotData)) {
                    $cita->servicios()->sync($pivotData);
                }

                return $cita->load(['estilista', 'cliente', 'servicios']);
            });
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'TRASLAPE_CITA') {
                return ApiResponse::error(
                    'La estilista ya tiene otra cita programada en ese horario.',
                    null,
                    409
                );
            }

            throw $e;
        }

        return ApiResponse::success(
            new CitaResource($citaActualizada),
            'Cita actualizada correctamente.'
        );
    }

    public function cambiarEstado(CambiarEstadoCitaRequest $request, Cita $cita): JsonResponse
    {
        $cita->update([
            'estado' => $request->validated()['estado'],
        ]);

        $cita->load(['estilista', 'cliente', 'servicios']);

        return ApiResponse::success(
            new CitaResource($cita),
            'Estado de la cita actualizado correctamente.'
        );
    }

    public function destroy(Cita $cita): JsonResponse
    {
        $cita->delete();

        return ApiResponse::success(
            null,
            'Cita eliminada correctamente.'
        );
    }
}