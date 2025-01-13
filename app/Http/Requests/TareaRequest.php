<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class TareaRequest extends FormRequest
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
            'estado' => ['required', Rule::in(['PENDIENTE', 'EN PROCESO', 'TERMINADA' , 'DECLINADA'])],
            'prioridad' => ['required', Rule::in(['BAJA', 'MEDIA', 'ALTA'])],
            'fecha_inicio' => ['nullable', 'date'],
            'hora_inicio' => ['nullable'],
            'fecha_fin' => ['nullable', 'date'],
            'hora_fin' => ['nullable'],
            'observaciones' => ['nullable', 'string','max:400'],
            'respuesta_cliente' => ['nullable', 'string','max:400'],
            'instalacion_id' => ['nullable', 'exists:instalacions,id'],
            ];
    }
    public function messages():array{
        return [
            'estado.required' => __('El campo estado es obligatorio.'),
            'estado.in' => __('El campo estado debe ser PENDIENTE, EN PROCESO, TERMINADA o DECLINADA.'),

            'prioridad.required' => __('El prioridad estado es obligatorio.'),
            'prioridad.in' => __('El campo prioridad debe ser BAJA, MEDIA o ALTA.'),

            'fecha_inicio.required' => __('El campo Fecha de Inicio es obligatorio'),
            'fecha_inicio.date' => __('El campo Fecha de Inicio debe ser una fecha válida'),
            'hora_inicio.required' => __('El campo Hora de Inicio es obligatorio'),

            'fecha_fin.required' => __('El campo Fecha de Fin es obligatorio'),
            'fecha_fin.date' => __('El campo Fecha de Fin debe ser una fecha válida'),
            'hora_fin.required' => __('El campo Hora de Fin es obligatorio'),

            'observaciones.required' => __('El campo observaciones es obligatorio'),
            'observaciones.max' => __('El campo observaciones no debe exceder los 400 caracteres'),

            'respuesta_cliente.required' => __('El campo Respuesta del Cliente es obligatorio'),
            'respuesta_cliente.max' => __('El campo Respuesta del Cliente no debe exceder los 400 caracteres'),

            'instalacion_id.exists' => __('El ID de instalción no se encuentra en la base de datos'),

        ];
    }
}
