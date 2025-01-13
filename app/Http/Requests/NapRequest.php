<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NapRequest extends FormRequest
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
            'codigo' => ['required', 'string', 'max:36', Rule::unique(table: 'naps', column: 'codigo')->ignore(id: request('nap'), idColumn: 'id')],
            'latitud' => ['required','numeric'],
            'longitud' => ['required','numeric'],
            'numero_puertos' => ['required','numeric'],
            'zona_id' => ['required'],
            'nodo_id' => ['required','numeric'],
            'estado' => ['required', Rule::in(['ACTIVA', 'PROYECTADA'])],
            'potencia' => ['numeric', 'nullable'],
            'detalle' => ['string', 'nullable'],
        ];
    }
    public function messages():array{
        return [
            'codigo.required' => __('El campo código es obligatorio'),
            'codigo.unique' => __('El código asigando ya existe.'),
            'codigo.max' => __('El nombre no puede tener más de 36 caracteres'),
            'latitud.required' => __('El campo latitud es obligatorio'),
            'latitud.numeric' => __('La latitud debe ser numérica'),
            'longitud.required' => __('El campo longitud es obligatorio'),
            'longitud.numeric' => __('La longitud debe ser numérico'),
            'numero_puertos.required' => __('El campo N° de puertos es obligatorio'),
            'numero_puertos.numeric' => __('El N° de puertos es numérico'),
            'estado.in' => __('El campo estado debe ser ACTIVA o PROYECTADA'),
            'zona_id.required' => __('El campo zona es obligatorio'),
            'nodo_id.required' => __('El campo nodo es obligatorio'),
            'nodo_id.numeric' => __('El campo nodo debe ser numérico'),
            'potencia.numeric' => __('El campo costo debe ser un número válido'),

        ];

    }
}
