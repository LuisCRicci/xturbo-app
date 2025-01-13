<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Zona;

class ZonaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * @retun void
     */

    public function run()
    {
        $jsonFile = file_get_contents(database_path('datos/Zonas.json'));
        $zonas = json_decode($jsonFile, true);

        foreach ($zonas as $zonaData) {
            Zona::create([
                'nombre' => $zonaData['nombre'],
                'sigla' => $zonaData['sigla'],
                'distrito_id' => $zonaData['distrito_id']
            ]);
        }
        $this->command->info('zonas sembradas!');
    }
}
