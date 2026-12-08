<?php

use App\Http\Controllers\Api\CitaController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\EstilistaController;
use App\Http\Controllers\Api\ServicioController;
use App\Http\Responses\ApiResponse;
use Illuminate\Support\Facades\Route;

Route::get('/estado', function () {
    return ApiResponse::success([
        'servicio' => 'apiCitasEstetica',
        'version' => '1.0',
    ], 'API de citas de estética funcionando correctamente.');
});

Route::apiResource('estilistas', EstilistaController::class);
Route::apiResource('clientes', ClienteController::class);
Route::apiResource('servicios', ServicioController::class);
Route::apiResource('citas', CitaController::class);

// Ruta dedicada para cambiar el estado de una cita (pendiente, atendida, cancelada)
Route::patch('citas/{cita}/estado', [CitaController::class, 'cambiarEstado']);