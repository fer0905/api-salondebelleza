<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreServicioRequest;
use App\Http\Requests\Api\UpdateServicioRequest;
use App\Http\Resources\Api\ServicioResource;
use App\Http\Responses\ApiResponse;
use App\Models\Servicio;
use Illuminate\Http\JsonResponse;

class ServicioController extends Controller
{
    public function index(): JsonResponse
    {
        $servicios = Servicio::orderBy('id', 'desc')->get();

        return ApiResponse::success(
            ServicioResource::collection($servicios),
            'Listado de servicios obtenido correctamente.'
        );
    }

    public function store(StoreServicioRequest $request): JsonResponse
    {
        $servicio = Servicio::create($request->validated());

        return ApiResponse::success(
            new ServicioResource($servicio),
            'Servicio creado correctamente.',
            201
        );
    }

    public function show(Servicio $servicio): JsonResponse
    {
        return ApiResponse::success(
            new ServicioResource($servicio),
            'Detalle de servicio obtenido correctamente.'
        );
    }

    public function update(UpdateServicioRequest $request, Servicio $servicio): JsonResponse
    {
        $servicio->update($request->validated());

        return ApiResponse::success(
            new ServicioResource($servicio->fresh()),
            'Servicio actualizado correctamente.'
        );
    }

    public function destroy(Servicio $servicio): JsonResponse
    {
        if ($servicio->citas()->exists()) {
            return ApiResponse::error(
                'No se puede eliminar el servicio porque está asociado a citas.',
                null,
                409
            );
        }

        $servicio->delete();

        return ApiResponse::success(
            null,
            'Servicio eliminado correctamente.'
        );
    }
}
