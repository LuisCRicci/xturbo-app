<?php

namespace App\Exports;

use App\Models\Instalacion;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class InstalacionsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        //return Instalacion::with(['nap', 'plan', 'residencia','residencia.persona'])->get();

        // Obtener todos los instalacion con sus relaciones
        $instalacions = Instalacion::with(['nap','nap.zona', 'plan', 'residencia','residencia.persona','residencia.medio_venta'])->get();

        // Mapear los Instalacions para incluir activos_count y nombre de la zona
        $instalacions = $instalacions->map(function ($instalacion) {
            return [
                'id' => $instalacion->id,
                'cid' => $instalacion->cid,
                'estado_cliente' => $instalacion->estado_cliente,
                'nombre_completo' => $instalacion->residencia->persona->nombre_completo,
                'telefonop' => $instalacion->residencia->persona->telefonop,
                'telefono_add' => $instalacion->telefono_add,
                'distancia_nap' => $instalacion->distancia_nap,
                'plan' => $instalacion->plan->nombre,
                'nap' => $instalacion->nap->codigo,
                'zona_nombre' => $instalacion->nap->zona->nombre, // Obtener el nombre de la zona
                'Direccion' => $instalacion->residencia->direccion,
                'nombre'=> $instalacion->residencia->medio_venta->nombre,
                'fecha_pactada' => $instalacion->fecha_pactada,
                'hora_pactada' => $instalacion->hora_pactada,
                'created_at' => $instalacion->created_at,
                'updated_at' => $instalacion->updated_at,
            ];
        });

        return $instalacions;
    }

    public function headings(): array
    {
        return [
            'ID',
            'CID',
            'Estado Cliente',
            'Nombre Completo',
            'Telefono Personal',
            'Telefono Adicional',
            'Metraje',
            'Plan',
            'NAP',
            'zona',
            'Dirección',
            'Vendedor',
            'Fecha acordada',
            'Hora acordada',
            'Creado en',
            'Actualizado en'
        ];
    }
}
