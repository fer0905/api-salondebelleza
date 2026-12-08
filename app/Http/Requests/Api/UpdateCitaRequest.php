<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'estilista_id' => ['sometimes', 'required', 'integer', 'exists:estilistas,id'],
            'cliente_id' => ['sometimes', 'required', 'integer', 'exists:clientes,id'],
            'fecha_inicio' => ['sometimes', 'required', 'date'],
            'servicios' => ['sometimes', 'required', 'array', 'min:1'],
            'servicios.*' => ['required', 'integer', 'distinct', 'exists:servicios,id'],
            'notas' => ['nullable', 'string', 'max:1000'],
        ];
    }
}