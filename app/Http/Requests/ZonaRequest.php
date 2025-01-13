<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class ZonaRequest extends FormRequest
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
            'nombre' => ['required','max:255' ,Rule::unique(table: 'zonas', column: 'nombre')->ignore(id: request('zona'), idColumn: 'id')],
            'sigla' => ['required','max:8',Rule::unique(table: 'zonas', column: 'sigla')->ignore(id: request('zona'), idColumn: 'id')],
            'distrito_id' => ['required']
        ];
    }
    public function messages():array{
        return [
            'nombre.required' => __('El campo nombre es obligatorio'),
            'nombre.unique' => __('El nombre ya existe.'),
            'nombre.max' => __('El nombre no puede tener más de 255 caracteres'),
            'sigla.required' => __('El campo sigla interno es obligatorio'),
            'sigla.unique' => __('El código interno ya existe.'),
            'sigla.max' => __('la sigla no puede tener más de 8 caracteres')
        ];

    }
}
