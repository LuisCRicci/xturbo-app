<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule; 
use Illuminate\Http\Request;

class PlanRequest extends FormRequest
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
            'nombre' => ['required', 'max:255', Rule::unique('plans', 'nombre')->ignore(request('plan'), 'id')],
            'costo' => ['numeric', 'required'],
            'descuento' => ['numeric', 'required'],
            'estado' => ['required', Rule::in(['VIGENTE', 'CADUCADO','BLOQUEADO'])],
            'detalle' => ['max:400'],

        ];
    }

    public function messages():array{
        return [
            'nombre.required' => __('El campo nombre es obligatorio'),
            'nombre.unique' => __('El nombre ya existe.'),
            'nombre.max' => __('El nombre no puede tener más de 255 caracteres'),
            'costo.required' => __('El campo costo es obligatorio'),
            'costo.numeric' => __('El campo costo debe ser un número válido'),
            'descuento.required' => __('El campo descuento es obligatorio'),
            'descuento.numeric' => __('El campo costo debe ser un número válido'),
            'estado.in' => __('El campo estado debe ser VIGENTE, CADUCADO o BLOQUEADO'),
            'estado.required' => __('El campo estado es obligatorio'),
            'detalle.max' => __('El campo detalle solo puede contener 400 caracteres como máximo'),

        ];
    
    }

}





