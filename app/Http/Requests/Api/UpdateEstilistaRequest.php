<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEstilistaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $estilistaId = $this->route('estilista')?->id ?? $this->route('estilista');

        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:150'],
            'especialidad' => ['nullable', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'correo' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('estilistas', 'correo')->ignore($estilistaId),
            ],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}
