<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class MaterialRequest extends FormRequest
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
            'name' => ['required', 'max:300', 'string', Rule::unique('materials', 'name')->ignore(request('material'), 'id')],
            'unidad_medida' => ['required', 'max:255'],
            'descripcion' => ['string' ,'max:400' ],
            'precio' => ['numeric', 'required'],

        ];
    }

    public function messages():array{
        return [
            'name.required' => __('El campo nombre es obligatorio'),
            'name.unique' => __('El nombre ya existe.'),
            'name.max' => __('El nombre no puede tener más de 300 caracteres'),

            'unidad_medida.required' => __('El campo Unidad de medida es obligatorio'),
            'unidad_medida.max' => __('El campo Unidad de medida no puede tener más de 255 caracteres'),

            'descripcion.max' => __('El campo descripción solo puede contener 400 caracteres como máximo'),

            'precio.required' => __('El campo costo es obligatorio'),
            'precio.numeric' => __('El campo costo debe ser un número válido'),

        ];

    }
}
