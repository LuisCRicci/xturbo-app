<?php

namespace App\Exports;

use App\Models\Encargado;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EncargadosExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Encargado::all(['id', 'name', 'codigo', 'estado', 'contacto_cel']);
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Código/DNI/RUC',
            'Estado',
            'Número de Contacto',
        ];
    }
}
