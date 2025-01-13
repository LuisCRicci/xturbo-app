<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class Coleccion_FotoRequest extends FormRequest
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
            'tipo_atension' => ['required', Rule::in(['INSTALACIÓN' , 'AVERÍA','SOPORTE' , 'MANTENIMIENTO' ])],
            'detalle' => ['required', 'string', 'max:300'],
            'uri_testing_nap' => ['nullable'],
            'uri_testing_cli' => ['nullable'],
            'uri_router' => ['nullable'],
            'uri_prueba' => ['nullable'],
            'uri_adicional' => ['nullable'],

        ];
    }

    public function messages():array{
        return [
            'tipo_atension.required' => __('El campo tipo de atension es obligatorio'),
            'tipo_atension.in' => __('El campo tipo de atension debe ser NUEVO CLIENTE, INSTALACIÓN , AVERÍA, SOPORTE O MANTENIMIENTO'),

            'detalle.required' => __('El campo detalle es obligatorio'),
            'detalle.string' => __('El campo detalle debe ser una cadena de caracteres'),
            'detalle.max' => __('El campo detalle debe solo permite un maximo de 300 caracteres'),


            'uri_testing_nap.nullable' => __('la foto no es obligatoria'),
            'uri_testing_cli.nullable' => __('la foto no es obligatoria'),
            'uri_router.nullable' => __('la foto no es obligatoria'),
            'uri_prueba.nullable' => __('la foto no es obligatoria'),
            'uri_adicional.nullable' => __('la foto no es obligatoria'),

        ];

    }

}
