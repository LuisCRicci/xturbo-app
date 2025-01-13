<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class EncargadoRequest extends FormRequest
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
            'name' => ['required','max:255' ,Rule::unique(table: 'encargados', column: 'name')->ignore(id: request('encargado'), idColumn: 'id')],
            'codigo' => ['required','max:20',Rule::unique(table: 'encargados', column: 'codigo')->ignore(id: request('encargado'), idColumn: 'id')],
            'estado' => ['required', Rule::in(['ACTIVO', 'INACTIVO', 'SUSPENDIDO', 'ELIMINADO'])],
            'contacto_cel' => ['required', 'max:20'],
        ];
    }

    public function messages():array{
        return [
            'name.required' => __('El campo nombre es obligatorio'),
            'name.unique' => __('El nombre ya existe.'),
            'name.max' => __('El nombre no puede tener más de 255 caracteres'),

            'codigo.required' => __('El campo código es obligatorio'),
            'codigo.unique' => __('El código interno ya existe.'),
            'codigo.max' => __('El código no puede tener más de 20 caracteres'),

            'estado.require'=> __('El campo estado es obligatorio'),
            'estado.in' => __('El estado solo puede ser : ACTIVO, INACTIVO, SUSPENDIDO, ELIMINADO'),

            'contacto_cel.required' => __('El campo numero de contacto contacto es obligatorio'),
            'contacto_cel.max' => __('El numero de contacto no puede tener más de 20 caracteres'),
        ];

    }
}
