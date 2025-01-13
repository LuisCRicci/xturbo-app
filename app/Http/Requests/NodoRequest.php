<?php

namespace App\Http\Requests;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
//


class NodoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * @return bool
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
            'nombre' => ['required', 'string' ,'max:255' , Rule::unique(table: 'nodos', column: 'nombre')->ignore(id: request('nodo'), idColumn: 'id')],
            'codigo_interno' => ['required',Rule::unique(table: 'nodos', column: 'codigo_interno')->ignore(id: request('nodo'), idColumn: 'id')],
            'codigo_correlativo' => ['required','numeric','digits_between:1,100000'],
            'inicio_correlativo' => ['required','numeric','digits_between:1,100000'],
        ];
    }

    public function messages():array{
        return [
            'nombre.required' => __('El campo nombre es obligatorio'),
            'nombre.unique' => __('El nombre asigando ya existe.'),
            'nombre.max' => __('El nombre no puede tener más de 255 caracteres'),

            'codigo_interno.required' => __('El campo código interno es obligatorio'),
            'codigo_interno.unique' => __('El código interno ya existe.'),

            'codigo_correlativo.required' => __('El campo código correlativo es obligatorio'),
            'codigo_correlativo.numeric' => __('El código correlativo debe ser numérico'),

            'inicio_correlativo.required' => __('El campo código correlativo es obligatorio'),
            'inicio_correlativo.numeric' => __('El código correlativo debe ser numérico')

        ];

    }
}





