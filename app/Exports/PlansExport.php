<?php

namespace App\Exports;

use App\Models\Plan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PlansExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Plan::all([
            'id', 'nombre', 'costo', 'descuento', 'estado', 'detalle', 'created_at', 'updated_at'
        ]);
    }
    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID', 'Nombre', 'Costo', 'Descuento', 'Estado', 'Detalle', 'Creado', 'Actualizado'
        ];
    }
}
