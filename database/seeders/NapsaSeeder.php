<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nap;

class NapsaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $jsonFile = file_get_contents(database_path('datos/naps.json'));
        $naps = json_decode($jsonFile, true);

        foreach ($naps as $napData) {
            Nap::create([
                'codigo' => $napData['codigo'],
                'estado' => $napData['estado'],
                'potencia' => $napData['potencia'],
                'numero_puertos' => $napData['numero_puertos'],
                'latitud' => $napData['latitud'],
                'longitud' => $napData['longitud'],
                'zona_id' => $napData['zona_id'],
                'nodo_id' => $napData['nodo_id'],
                'detalle' => $napData['detalle'],
            ]);
        }
        $this->command->info('Naps sembradas!');
    }
}
