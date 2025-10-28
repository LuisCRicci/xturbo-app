<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VentaRequest extends FormRequest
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

            'tipo_documento' => ['required', 'string', 'max:50'],
            'numero_documento' => ['required', 'max:20', Rule::unique('personas', 'numero_documento')],
            'nombre_completo' => ['required', 'string', 'max:255'],
            'representante' => ['nullable', 'string', 'max:255'],
            'nacionalidad' => ['required', 'string', 'max:100'],
            'telefonop' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'persona_id' => 'required|exists:personas,id',
            'residencias' => ['required', 'array'],
            'residencias.*.departamento' => ['required', 'string', 'max:100'],
            'residencias.*.provincia' => ['required', 'string', 'max:100'],
            'residencias.*.distrito' => ['required', 'string', 'max:100'],
            'residencias.*.zona' => ['required', 'string', 'max:100'],
            'residencias.*.direccion' => ['required', 'string', 'max:255'],
            'residencias.*.referencia' => ['required', 'string', 'max:255'],
            'residencias.*.detalle_plan' => ['required', 'string', 'max:255'],
            'residencias.*.medio_venta_id' => ['required', 'integer', 'exists:medio__ventas,id'],
            'residencias.*.tipo' => ['required', 'string', 'max:50'],
            'residencias.*.latitud' => ['required','numeric','max:90', 'min:-90'],
            'residencias.*.longitud' => ['required','numeric', 'max:180', 'min:-180'],
            'residencias.*.uri_foto_doc_frente' => ['nullable', 'file', 'mimes:jpg,jpeg, png', 'max:10240'],
            'residencias.*.uri_foto_doc_dorso' => ['nullable', 'file', 'mimes:jpg,jpeg, png', 'max:10240'],
            'residencias.*.uri_foto_recibo' => ['nullable', 'file', 'mimes:jpg,jpeg, png', 'max:10240'],
            'residencias.*.uri_foto_fachada' => ['nullable', 'file', 'mimes:jpg,jpeg, png','max:10240'],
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
            //A PARTIR DE AQUI LOS DATOS DE RESIDENCIA
            'provincia.required' => __('El campo provincia es obligatorio.'),
            'provincia.max' => __('El campo provincia no debe contener más de 50 caracteres.'),

            'distrito.required' => __('El campo distrito es obligatorio.'),
            'distrito.max' => __('El campo distrito no debe contener más de 50 caracteres.'),

            'zona.required' => __('El campo zona es obligatorio.'),
            'zona.string' => __('El campo zona debe ser una cadena de caracteres.'),

            'direccion.required' => __('El campo direccion es obligatorio.'),
            'direccion.string' => __('El campo direccion debe ser una cadena de caracteres.'),
            'direccion.max' => __('El campo direccion debe tener maximo 400 caracteres.'),

            'referencia.required' => __('El campo referencia es obligatorio.'),
            'referencia.string' => __('El campo referencia debe ser una cadena de caracteres.'),
            'referencia.max' => __('El campo referencia debe tener maximo 400 caracteres.'),

            'detalle_plan.required' => __('El campo detalle plan es obligatorio.'),
            'detalle_plan.string' => __('El campo detalle plan debe ser una cadena de caracteres.'),
            'detalle_plan.max' => __('El campo detalle plan no debe contener más de 100 caracteres.'),

            'tipo.required' => __('El campo tipo de vivienda es obligatorio.'),
            'tipo.in' => __('El campo tipo de vivienda debe ser PROPIA, ALQUILADA o PRESTADA'),

            'latitud.required' => __('El campo latitud es obligatorio.'),
            'latitud.numeric' => __('El campo latitud debe ser un numero.'),
            'longitud.max' => __('El campo longitud debe ser un numero menor a 90.'),
            'longitud.min' => __('El campo longitud debe ser un numero mayor a -90.'),

            'longitud.required' => __('El campo longitud es obligatorio.'),
            'longitud.numeric' => __('El campo longitud debe ser un numero.'),
            'longitud.max' => __('El campo longitud debe ser un numero menor a 180.'),
            'longitud.min' => __('El campo longitud debe ser un numero mayor a -180.'),

            'persona_id.required' => __('El campo persona es obligatorio.'),
            'persona_id.numeric' => __('El campo persona debe ser un numero.'),
            'persona_id.exists' => __('La persona no existe en el sistema debe crearla.'),

            'medio_venta_id.required' => __('El campo es obligatorio.'),
            'medio_venta_id.numeric' => __('El campo debe ser un numero.'),
            'medio_venta_id.exists' => __('El vendor no existe en el sistema solicitar su creación.'),
        ];

    }
}
