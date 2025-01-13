<?php

namespace App\Exports;

use App\Models\{Zona, Departamento, Provincia, Distrito, Residencia, Medio_Venta, Persona, Plan, Instalacion};
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;

class ResidenciasExport implements FromCollection , WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $residencias = Residencia::with(['persona', 'medio_venta'])->get();
        $residencias = $residencias->map(function ($residencia){
            $departamentoNombre = DB::table('departamentos')->where('id', $residencia->departamento)->value('nombre');
            $provinciaNombre = DB::table('provincias')->where('id', $residencia->provincia)->value('nombre');
            $distritoNombre = DB::table('distritos')->where('id', $residencia->distrito)->value('nombre');

            return[
                'id' => $residencia->id,
                'departamento' => $departamentoNombre,
                'provincia' => $provinciaNombre,
                'distrito' => $distritoNombre,
                'zona' => $residencia->zona,
                'direccion' => $residencia->direccion,
                'referencia' => $residencia->referencia,
                'tipo' => $residencia->tipo,
                'detalle_plan' => $residencia->detalle_plan,
                'nombre_completo' => optional($residencia->persona)->nombre_completo,
                'telefonop' => optional($residencia->persona)->telefonop,
                'email' => optional($residencia->persona)->email,
                'nombre' => optional($residencia->medio_venta)->nombre,
                'uri_foto_doc_frente'=> $residencia->uri_foto_doc_frente,
                'uri_foto_doc_dorso'=> $residencia->uri_foto_doc_dorso,
                'uri_foto_recibo'=> $residencia->uri_foto_recibo,
                'uri_foto_fachada'=> $residencia->uri_foto_fachada,
                'created_at' => $residencia->created_at,
                'updated_at' => $residencia->updated_at
            ];
        });

        return  $residencias;
    }

    public function headings(): array
    {
        return [
            'Id',
            'Departamento',
            'Provincia',
            'Distrito',
            'Zona',
            'Direccion',
            'Referencia',
            'Tipo de residencia',
            'Plan-Ventas',
            'Persona Interesada',
            'Telefono Personal',
            'Email',
            'Vendedor',
            'url imagen 1',
            'url imagen 2',
            'url imagen 3',
            'url imagen 4',
            'Creado en',
            'Actualizado en',
        ];
    }
}
