<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule; 
use Illuminate\Http\Request;

class Medio_ventaRequest extends FormRequest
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
            'nombre' => ['required','max:255' ,Rule::unique(table: 'medio__ventas', column: 'nombre')->ignore(id: request('medio_venta'), idColumn: 'id')],
            'codigo' => ['required','max:20',Rule::unique(table: 'medio__ventas', column: 'codigo')->ignore(id: request('medio_venta'), idColumn: 'id')],
            'estado' => ['required', Rule::in(['ACTIVO', 'INACTIVO', 'SUSPENDIDO', 'ELIMINADO'])],
            'contacto_cel' => ['required','max:20',Rule::unique(table: 'medio__ventas', column: 'contacto_cel')->ignore(id: request('medio_venta'), idColumn: 'id')],
        ];
    }

    public function messages():array{
        return [
            'nombre.required' => __('El campo nombre es obligatorio'),
            'nombre.unique' => __('El nombre ya existe.'),
            'nombre.max' => __('El nombre no puede tener más de 255 caracteres'),

            'codigo.required' => __('El campo código es obligatorio'),
            'codigo.unique' => __('El código interno ya existe.'),
            'codigo.max' => __('El código no puede tener más de 20 caracteres'),

            'estado.require'=> __('El campo estado es obligatorio'),
            'estado.in' => __('El estado solo puede ser : ACTIVO, INACTIVO, SUSPENDIDO, ELIMINADO'),
    
            'contacto_cel.required' => __('El campo numero de contacto contacto es obligatorio'),
            'contacto_cel.unique' => __('El numero de contacto ya existe.'),
            'contacto_cel.max' => __('El numero de contacto no puede tener más de 20 caracteres'),
        ];
    
    }
}
