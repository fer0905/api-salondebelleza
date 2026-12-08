<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'duracion_minutos' => ['required', 'integer', 'min:5', 'max:720'],
            'precio' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}