<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreClienteRequest;
use App\Http\Requests\Api\UpdateClienteRequest;
use App\Http\Resources\Api\ClienteResource;
use App\Http\Responses\ApiResponse;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;

class ClienteController extends Controller
{
    public function index(): JsonResponse
    {
        $clientes = Cliente::orderBy('id', 'desc')->get();

        return ApiResponse::success(
            ClienteResource::collection($clientes),
            'Listado de clientes obtenido correctamente.'
        );
    }

    public function store(StoreClienteRequest $request): JsonResponse
    {
        $cliente = Cliente::create($request->validated());

        return ApiResponse::success(
            new ClienteResource($cliente),
            'Cliente registrado correctamente.',
            201
        );
    }

    public function show(Cliente $cliente): JsonResponse
    {
        return ApiResponse::success(
            new ClienteResource($cliente),
            'Detalle de cliente obtenido correctamente.'
        );
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente): JsonResponse
    {
        $cliente->update($request->validated());

        return ApiResponse::success(
            new ClienteResource($cliente->fresh()),
            'Cliente actualizado correctamente.'
        );
    }

    public function destroy(Cliente $cliente): JsonResponse
    {
        if ($cliente->citas()->exists()) {
            return ApiResponse::error(
                'No se puede eliminar el cliente porque tiene citas asociadas.',
                null,
                409
            );
        }

        $cliente->delete();

        return ApiResponse::success(
            null,
            'Cliente eliminado correctamente.'
        );
    }
}