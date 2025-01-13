<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;


class PersonaRequest extends FormRequest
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
            'tipo_documento' => ['required', 'string' ,'max:50' ],
            'numero_documento' => ['required','max:20',Rule::unique(table: 'personas', column: 'numero_documento')->ignore(id: request('persona'), idColumn: 'id')],
            'nombre_completo' => ['required', 'string' ,'max:300' ],
            'representante' => ['nullable', 'string' ,'max:300' ],
            'nacionalidad' => ['required', 'string' ,'max:50' ],
            'telefonop' => ['required', 'string' ,'max:20' ],
            'email' => ['nullable', 'email', 'max:100'],

        ];
    }

    public function messages():array{
        return [
            'tipo_documento.required' => __('El campo Tipo de documento es obligatorio.'),
            'tipo_documento.string' => __('El campo nombre debe ser una cadena de texto.'),
            'tipo_documento.max' => __('El nombre no puede tener más de 50 caracteres.'),

            'numero_documento.required' => __('El campo número de documento es obligatorio.'),
            'numero_documento.unique' => __('El número de documento ya existe.'),
            'numero_documento.max' => __('El número de documento no puede tener más de 20 caracteres.'),

            'nombre_completo.required' => __('El campo nombre completo es obligatorio.'),
            'nombre_completo.string' => __('El campo nombre debe ser una cadena de texto.'),
            'nombre_completo.max' => __('El nombre no puede tener más de 300 caracteres.'),

            'representante.nullable' => __('El campo  representante no es obligatorio.'),
            'representante.string' => __('El campo representante debe ser una cadena de texto.'),
            'representante.max' => __('El representante no puede tener más de 300 caracteres.'),

            'nacionalidad.required' => __('El campo nacionalidad es obligatorio.'),
            'nacionalidad.string' => __('El campo nacionalidad debe ser una cadena de texto.'),
            'nacionalidad.max' => __('El nacionalidad no puede tener más de 50 caracteres.'),

            'telefonop.required' => __('El campo teléfono es obligatorio.'),
            'telefonop.string' => __('El teléfono debe ser un string.'),
            'telefonop.max' => __('El teléfono no puede tener más de 20 caracteres.'),

            'email.nullable' => __('El campo email no es obligatorio.'),
            'email.email' => __('El campo email debe ser una dirección de correo válida.'),
            'email.max' => __('El campo email no debe contener más de 100 caracteres.'),
        ];

    }
}
