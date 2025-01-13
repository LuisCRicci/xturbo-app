<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $materials = [

            ['name' => 'router', 'unidad_medida' => 'unidad',  'descripcion' => 'interiores', 'precio' => 50.0],
            ['name' => 'fibra', 'unidad_medida' => 'metro',  'descripcion' => 'exteriores', 'precio' => 5.0],
            ['name' => 'patchcor', 'unidad_medida' => 'unidad',  'descripcion' => 'union interior', 'precio' => 30.0],
            ['name' => 'trensado', 'unidad_medida' => 'metro',  'descripcion' => 'interior', 'precio' => 1.5],
        ];

        foreach ($materials as $material) {
            Material::create($material);
        }

        $this->command->info('materiales sembrados!');
    }
}
