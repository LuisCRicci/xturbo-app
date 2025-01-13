<?php

namespace App\Exports;

use App\Models\Coleccion_Foto;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ColeccionFotosExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Coleccion_Foto::all();
    }
    public function headings(): array
    {
        return [
            'Id', 'Tipo','Detalle', 'Imagen 1', 'Imagen 2',  'Imagen 3', 'Imagen 4', 'Imagen 5',  'Creado en', 'Actualizado en'
        ];
    }
}
