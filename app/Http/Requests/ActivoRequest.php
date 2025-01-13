<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class ActivoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cid' => ['required', 'string' ,'max:16' ,Rule::unique(table: 'activos', column: 'cid')->ignore(id: request('activo'), idColumn: 'id')],
            'puerto' => ['required','numeric'],
            'nap_id' => ['required', 'numeric'],
        ];
    }

    public function messages():array{
        return [
            'cid.required' => __('El campo cid es obligatorio.'),
            'cid.unique' => __('El cid asigando ya existe en otro puerto ,nap o zona.'),
            'cid.max' => __('El cid no puede tener más de 16 caracteres'),
            'puerto.required' => __('El número de puerto dentro de la nap es obligatorio'),
            'puerto.numeric' => __('El campo puerto debe ser numérico'),
            'nap_id.required' => __('El campo nap es obligatorio'),
        ];

    }
}
