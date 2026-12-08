<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'duracion_minutos' => ['sometimes', 'required', 'integer', 'min:5', 'max:720'],
            'precio' => ['sometimes', 'required', 'numeric', 'min:0', 'max:999999.99'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}