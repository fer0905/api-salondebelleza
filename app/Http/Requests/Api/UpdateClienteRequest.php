<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clienteId = $this->route('cliente')?->id ?? $this->route('cliente');

        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'correo' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('clientes', 'correo')->ignore($clienteId),
            ],
            'notas' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
