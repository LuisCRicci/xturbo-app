<?php

namespace App\Exports;

use App\Models\Tarea;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TareasExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Cargar la relación de encargados con las tareas
        return Tarea::with('encargado_tareas.encargado', 'instalacion')->get();
    }


    public function map($tarea): array
    {

        return [
            $tarea->id,
            $tarea->instalacion->cid,
            $tarea->estado,
            $tarea->prioridad,
            $tarea->fecha_inicio,
            $tarea->hora_inicio,
            $tarea->fecha_fin,
            $tarea->hora_fin,
            $tarea->observaciones,
            $tarea->respuesta_cliente,
            // Concatenar nombres de encargados
            $tarea->encargado_tareas->pluck('encargado.name')->implode(', '),
            $tarea->created_at,
            $tarea->updated_at,
        ];
    }

    public function headings(): array
    {
        return [
            'Id',
            'cid',
            'Estado',
            'Prioridad',
            'Fecha Inicio',
            'Hora Inicio',
            'Fecha Fin',
            'Hora Fin',
            'Observaciones',
            'Respuesta Cliente',
            'Encargados', // Nueva columna para encargados
            'Created At',
            'Updated At',
        ];
    }

}
