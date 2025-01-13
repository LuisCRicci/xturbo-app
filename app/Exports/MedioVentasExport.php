<?php

namespace App\Exports;

use App\Models\Medio_Venta;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MedioVentasExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Medio_Venta::all();
    }
    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Código/DNI/RUC',
            'Estado',
            'Número de Contacto',
            'Creado en',
            'Actualizado en',
        ];
    }
}
