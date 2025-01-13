<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class InstalacionRequest extends FormRequest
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
            'telefono_add' => ['required', 'string', 'max:26' ],
            'tipo_instalacion' => ['required', Rule::in(['MENOR A 3 PISOS AEREA', 'MENOR A 3 PISOS ENTUBADA', 'MAYOR A 3 PISOS'])],
            'cid' => ['required', 'max:36', 'string', Rule::unique(table: 'instalacions', column: 'cid')->ignore(id: request('instalacion'), idColumn: 'id')],
            'costo_adicional' => ['required','numeric'],
            'descuento' => ['required','numeric'],
            'observacion' => ['nullable'],
            'fecha_pactada' => ['required', 'date'],
            'hora_pactada' => ['required'],
            'distancia_nap' => ['nullable', 'integer'],
            'estado_cliente' => ['required', Rule::in(['NUEVO', 'ACTIVO', 'SUSPENDIDO', 'INACTIVO', 'DEUDOR', 'REACTIVACION'])],
            'residencia_id' => ['required', 'exists:residencias,id'],
            'plan_id' => ['required', 'exists:plans,id'],
            'nap_id' => ['required', 'exists:naps,id'],
            ];
    }


    public function messages():array{
        return [
            'telefono_add.required' => __('El campo telefono adicional es obligatorio'),
            'telefono_add.string' => __('El campo telefono adicional debe ser una cadena de caracteres numéricos.'),

            'tipo_instalacion.required' => __('El campo tipo de instalación es obligatorio'),
            'tipo_instalacion.in' => __('El campo tipo de instalación debe ser uno de los valores permitidos'),

            'cid.required' => __('El campo CID es obligatorio'),
            'cid.unique' => __('El CID ya existe y está en uso por otra instalación'),

            'costo_adicional.required' => __('El campo costo adicional es obligatorio'),
            'costo_adicional.numeric' => __('El campo costo adicional debe ser un número'),

            'descuento.required' => __('El campo descuento es obligatorio'),
            'descuento.numeric' => __('El campo descuento debe ser un número'),

            'fecha_pactada.required' => __('El campo fecha pactada es obligatorio'),
            'fecha_pactada.date' => __('El campo fecha pactada debe ser una fecha válida'),

            'hora_pactada.required' => __('El campo hora pactada es obligatorio'),
            //'hora_pactada.time' => __('El campo hora pactada debe ser una hora válida'),

            'distancia_nap.nullable' => __('El campo distancia NAP no es obligatorio'),
            'distancia_nap.integer' => __('El campo distancia NAP debe ser un número entero'),

            'estado_instalacion.required' => __('El campo estado de instalación es obligatorio'),
            'estado_instalacion.in' => __('El campo estado debe ser PENDIENTE, EN PROCESO , TERMINADA O DECLINADA.'),

            'estado_cliente.required' => __('El campo estado del cliente es obligatorio'),
            'estado_cliente.in' => __('El campo estado del cliente  debe ser NUEVO, ACTIVO, SUSPENDIDO , INACTIVO o DEUDOR'),

            'residencia_id.required' => __('El campo estado de Residencia es obligatorio'),
            'residencia_id.exists' => __('El ID de residencia no se encuentra en la base de datos'),

            'plan_id.required' => __('El campo plan es obligatorio'),
            'plan_id.exists' => __('El ID del plan no se encuentra en la base de datos'),

            'nap_id.required' => __('El campo NAP es obligatorio'),
            'nap_id.exists' => __('El ID del NAP no se encuentra en la base de datos'),
        ];
    }
}
