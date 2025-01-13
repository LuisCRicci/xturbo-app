<?php

namespace App\Exports;

use App\Models\Nodo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class NodosExport implements FromCollection , WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Nodo::all([
            'id', 'nombre', 'codigo_interno', 'codigo_correlativo', 'inicio_correlativo', 'created_at', 'updated_at'
        ]);
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID', 'Nombre', 'Codigo Interno', 'Codigo Correlativo', 'Inicio Del Correlativo', 'Creado', 'Actualizado'
        ];
    }
}
