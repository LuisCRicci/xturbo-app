<?php

namespace App\Exports;

use App\Models\Zona;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ZonasExport implements FromCollection , WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $zonas = Zona::with('distrito')->get();

        // Mapear los zonas para incluir activos_count y nombre de la zona
        $zonas = $zonas->map(function ($zona) {
            return [
                'id' => $zona->id,
                'nombre' => $zona->nombre,
                'sigla' => $zona->sigla,
                'distrito_nombre' => $zona->distrito->nombre, // Obtener el nombre de la zona
            ];
        });

        return $zonas;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID', 'Nombre', 'Sigla','Distrito'
        ];
    }
}
