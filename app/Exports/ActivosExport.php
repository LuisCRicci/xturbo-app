<?php

namespace App\Exports;

use App\Models\Activo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ActivosExport implements FromCollection , WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Activo::with(['nap.zona'])->get()->map(function($activo) {
            return [
                'ID' => $activo->id,
                'CID' => $activo->cid,
                'PUERTO' => $activo->puerto,
                'CODIGO NAP' => $activo->nap->codigo,
                'ZONA' => $activo->nap->zona->nombre,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'CID',
            'PUERTO',
            'CODIGO NAP',
            'ZONA',
        ];
    }
}
