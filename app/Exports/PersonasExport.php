<?php

namespace App\Exports;

use App\Models\Persona;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PersonasExport implements FromCollection , WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Persona::all(['id', 'tipo_documento', 'numero_documento', 'nombre_completo','representante',  'nacionalidad','telefonop','email']);
    }

    public function headings(): array
    {
        return [
            'ID',
            'Tipo Documento',
            'Número Documento',
            'Nombre Completo',
            'Representante',
            'Nacionalidad',
            'telefono Personal',
            'Email'
        ];
    }
}
