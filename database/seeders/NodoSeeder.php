<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Nodo;

class NodoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Datos a insertar
        $nodos = [
            ['nombre' => 'TARAPOTO', 'codigo_interno' => 'OTPP', 'codigo_correlativo' => 2001 ,'inicio_correlativo' => 2001],
            ['nombre' => 'SAUCE', 'codigo_interno' => 'OSAU', 'codigo_correlativo' => 0002 , 'inicio_correlativo' => 0002 ],
            ['nombre' => 'LAMAS', 'codigo_interno' => 'OLAM', 'codigo_correlativo' => 0002 , 'inicio_correlativo' => 0002 ],
        ];

        foreach ($nodos as $nodo) {
            Nodo::create($nodo);
        }

        $this->command->info('Nodos sembrados!');

    }
}
