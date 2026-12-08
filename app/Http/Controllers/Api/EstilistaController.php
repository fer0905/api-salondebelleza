<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreEstilistaRequest;
use App\Http\Requests\Api\UpdateEstilistaRequest;
use App\Http\Resources\Api\EstilistaResource;
use App\Http\Responses\ApiResponse;
use App\Models\Estilista;
use Illuminate\Http\JsonResponse;

class EstilistaController extends Controller
{
    public function index(): JsonResponse
    {
        $estilistas = Estilista::orderBy('id', 'desc')->get();

        return ApiResponse::success(
            EstilistaResource::collection($estilistas),
            'Listado de estilistas obtenido correctamente.'
        );
    }

    public function store(StoreEstilistaRequest $request): JsonResponse
    {
        $estilista = Estilista::create($request->validated());

        return ApiResponse::success(
            new EstilistaResource($estilista),
            'Estilista registrada correctamente.',
            201
        );
    }

    public function show(Estilista $estilista): JsonResponse
    {
        return ApiResponse::success(
            new EstilistaResource($estilista),
            'Detalle de estilista obtenido correctamente.'
        );
    }

    public function update(UpdateEstilistaRequest $request, Estilista $estilista): JsonResponse
    {
        $estilista->update($request->validated());

        return ApiResponse::success(
            new EstilistaResource($estilista->fresh()),
            'Estilista actualizada correctamente.'
        );
    }

    public function destroy(Estilista $estilista): JsonResponse
    {
        if ($estilista->citas()->exists()) {
            return ApiResponse::error(
                'No se puede eliminar la estilista porque tiene citas asociadas.',
                null,
                409
            );
        }

        $estilista->delete();

        return ApiResponse::success(
            null,
            'Estilista eliminada correctamente.'
        );
    }
}