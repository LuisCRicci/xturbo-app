<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResidenciaRequest extends FormRequest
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
            'persona_id' => ['required','exists:personas,id'],
            'departamento' => ['required','max:50'],
            'provincia' => ['required','max:50'],
            'distrito' => ['required','max:50'],
            'zona' => ['required', 'string'],
            'direccion' => ['required', 'string','max:400'],
            'referencia' => ['required', 'string','max:400'],
            'detalle_plan' => ['required', 'string','max:100'],
            'tipo' => ['required', Rule::in(['PROPIA', 'ALQUILADA', 'PRESTADA'])],
            'latitud' => ['required','numeric','max:90', 'min:-90'],
            'longitud' => ['required','numeric', 'max:180', 'min:-180'],
            'medio_venta_id' => ['required', 'integer', 'exists:medio__ventas,id'],
            'uri_foto_doc_frente' => ['nullable', 'file', 'mimes:jpg,jpeg, png ,gif,svg', 'max:10240'],
            'uri_foto_doc_dorso' => ['nullable', 'file', 'mimes:jpg,jpeg, png ,gif,svg', 'max:10240'],
            'uri_foto_recibo' => ['nullable', 'file', 'mimes:jpg,jpeg, png ,gif,svg', 'max:10240'],
            'uri_foto_fachada' => ['nullable', 'file', 'mimes:jpg,jpeg, png ,gif,svg', 'max:10240'],
        ];
    }

    public function messages():array{
        return [

            'persona_id.required' => __('El campo persona es obligatorio.'),
            'persona_id.numeric' => __('El campo persona debe ser un numero.'),
            'persona_id.exists' => __('La persona no existe en el sistema debe crearla.'),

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

            'medio_venta_id.required' => __('El campo es obligatorio.'),
            'medio_venta_id.numeric' => __('El campo debe ser un numero.'),
            'medio_venta_id.exists' => __('El vendor no existe en el sistema solicitar su creación.'),

            'uri_foto_doc_frente.file' => __('acepta solo archivos.'),
            'uri_foto_doc_frente.mimes' => __('acepta solo archivos con formato jpg,jpeg,png,gif,svg.'),
            'uri_foto_doc_frente.max' => __('El archivo no debe pesar mas de 10MB.'),

            'uri_foto_doc_dorso.file' => __('acepta solo archivos.'),
            'uri_foto_doc_dorso.mimes' => __('acepta solo archivos con formato jpg,jpeg,png,gif,svg.'),
            'uri_foto_doc_dorso.max' => __('El archivo no debe pesar mas de 10MB.'),

            'uri_foto_recibo.file' => __('acepta solo archivos.'),
            'uri_foto_recibo.mimes' => __('acepta solo archivos con formato jpg,jpeg,png,gif,svg.'),
            'uri_foto_recibo.max'=> __('El archivo no debe pesar mas de 10MB.'),

            'uri_foto_fachada.file' => __('acepta solo archivos.'),
            'uri_foto_fachada.mimes' => __('acepta solo archivos con formato jpg,jpeg,png,gif,svg.'),
            'uri_foto_fachada.max'=> __('El archivo no debe pesar mas de 10MB.'),
        ];
    }
}
