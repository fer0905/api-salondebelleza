<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'estilista_id' => ['required', 'integer', 'exists:estilistas,id'],
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'fecha_inicio' => ['required', 'date'],
            'servicios' => ['required', 'array', 'min:1'],
            'servicios.*' => ['required', 'integer', 'distinct', 'exists:servicios,id'],
            'notas' => ['nullable', 'string', 'max:1000'],
        ];
    }
}