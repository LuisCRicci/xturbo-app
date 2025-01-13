<?php

namespace Database\Seeders;

use App\Models\Medio_Venta;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class MedioVentaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Datos a insertar
        $vendedores = [
            ['nombre' => 'Vendedor uno', 'codigo' => '12345678', 'contacto_cel' => '987654321', 'estado' => 'ACTIVO' ],
            ['nombre' => 'Vendedor dos', 'codigo' => '87654321', 'contacto_cel' => '912345678', 'estado' => 'INACTIVO'  ],
            ['nombre' => 'Vendedor tres','codigo' => '98765432', 'contacto_cel' => '932165487', 'estado' => 'SUSPENDIDO'  ],
            ['nombre' => 'Vendedor cuatro','codigo' => '98765431', 'contacto_cel' => '932165488', 'estado' => 'ELIMINADO'  ],
            ['nombre' => 'Vendedor cinco','codigo' => '98765434', 'contacto_cel' => '932165489', 'estado' => 'ACTIVO' ],
        ];

        foreach ($vendedores as $vendedor) {
            Medio_Venta::create($vendedor);
        }

        $this->command->info('vendedores de prueba creados y sembrados!');
    }
}
