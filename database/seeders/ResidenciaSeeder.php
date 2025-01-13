<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Residencia;

class ResidenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $jsonFile = file_get_contents(database_path('datos/residencias.json'));
        $residencias = json_decode($jsonFile, true);

        foreach ($residencias as $residenciaData) {
            Residencia::create([
                'departamento' => $residenciaData['departamento'],
                'provincia' => $residenciaData['provincia'],
                'distrito' => $residenciaData['distrito'],
                'zona' => $residenciaData['zona'],
                'direccion' => $residenciaData['direccion'],
                'referencia' => $residenciaData['referencia'],
                'detalle_plan' => $residenciaData['detalle_plan'],
                'tipo' => $residenciaData['tipo'],
                'latitud' => $residenciaData['latitud'],
                'longitud' => $residenciaData['longitud'],
                'persona_id' => $residenciaData['persona_id'],
                'medio_venta_id' => $residenciaData['medio_venta_id'],
                'uri_foto_doc_frente' => $residenciaData['uri_foto_doc_frente'],
                'uri_foto_doc_dorso' => $residenciaData['uri_foto_doc_dorso'],
                'uri_foto_recibo' => $residenciaData['uri_foto_recibo'],
                'uri_foto_fachada' => $residenciaData['uri_foto_fachada'],

            ]);
        }

        $this->command->info('Naps parte a sembradas!');
    }
}
