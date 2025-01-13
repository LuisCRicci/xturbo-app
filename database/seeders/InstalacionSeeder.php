<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Instalacion;

class InstalacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $jsonFile = file_get_contents(database_path('datos/instalaciones.json'));
        $instalacions = json_decode($jsonFile, true);

        foreach ($instalacions as $instalacionData) {
            Instalacion::create([
                'cid' => $instalacionData['cid'],
                'estado_cliente' => $instalacionData['estado_cliente'],
                'telefono_add' => $instalacionData['telefono_add'],
                'tipo_instalacion' => $instalacionData['tipo_instalacion'],
                'nodo_id' => $instalacionData['nodo_id'],
                'costo_adicional' => $instalacionData['costo_adicional'],
                'descuento' => $instalacionData['descuento'],
                'estado_cliente' => $instalacionData['estado_cliente'],
                'fecha_pactada' => $instalacionData['fecha_pactada'],
                'hora_pactada' => $instalacionData['hora_pactada'],
                'distancia_nap' => $instalacionData['distancia_nap'],
                'residencia_id' => $instalacionData['residencia_id'],
                'plan_id' => $instalacionData['plan_id'],
                'nap_id' => $instalacionData['nap_id'],
                'observacion' => $instalacionData['observacion']
            ]);
        }

        $this->command->info('instalaciones de prueba sembradas!');
    }
}
