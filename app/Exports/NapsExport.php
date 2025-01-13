<?php

namespace App\Exports;

use App\Models\Nap;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;

class NapsExport implements FromCollection , WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Obtener todos los NAPs con sus relaciones
        $naps = Nap::with('zona','nodo')->withCount('activos')->get();

        // Mapear los NAPs para incluir activos_count y nombre de la zona
        $naps = $naps->map(function ($nap) {
            return [
                'id' => $nap->id,
                'codigo' => $nap->codigo,
                'potencia' => $nap->potencia,
                'numero_puertos' => $nap->numero_puertos,
                'activos_count' => $nap->activos_count,
                'zona_nombre' => $nap->zona->nombre,
                'nodo_codigo' => $nap->nodo->codigo_interno,
                'estado' => $nap->estado,
                'detalle' => $nap->detalle,

            ];
        });

        return $naps;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Código NAP',
            'Potencia',
            'Número de Puertos',
            'Puertos Activos',
            'Zona',
            'Nodo',
            'Estado',
            'Detalle'
        ];
    }
}
