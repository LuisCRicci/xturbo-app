<?php

namespace Database\Seeders;

use App\Models\Encargado;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EncargadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       // Datos a insertar
       $vendedores = [
        ['name' => 'ENCARGADO ESTRELLA', 'codigo' => '00000000', 'contacto_cel' => '999999999', 'estado' => 'INACTIVO' ],
        ['name' => 'TÉCNICO DE CAMPO UNO', 'codigo' => '12345678', 'contacto_cel' => '999999999', 'estado' => 'ACTIVO' ],
        ['name' => 'TÉCNICO DE CAMPO DOS', 'codigo' => '87654321', 'contacto_cel' => '999999999', 'estado' => 'INACTIVO'  ],
        ['name' => 'TÉCNICO DE CAMPO TRES','codigo' => '98765432', 'contacto_cel' => '999999999', 'estado' => 'SUSPENDIDO'  ],
        ['name' => 'TÉCNICO DE CAMPO CUATRO','codigo' => '98765431', 'contacto_cel' => '999999999', 'estado' => 'ELIMINADO'  ],
        ['name' => 'TÉCNICO DE CAMPO CINCO','codigo' => '98765434', 'contacto_cel' => '999999999', 'estado' => 'ACTIVO' ],
        ['name' => 'TÉCNICO DE CAMPO SEIS','codigo' => '78987456', 'contacto_cel' => '999999999', 'estado' => 'ACTIVO' ],
        ['name' => 'TÉCNICO DE CAMPO SIETE','codigo' => '78987400', 'contacto_cel' => '999999999', 'estado' => 'ACTIVO' ],
        ['name' => 'TÉCNICO DE CAMPO OCHO','codigo' => '78956489', 'contacto_cel' => '999999999', 'estado' => 'ACTIVO' ],
        ['name' => 'TÉCNICO DE CAMPO NUEVE','codigo' => '68987598', 'contacto_cel' => '999999999', 'estado' => 'ACTIVO' ],
        ['name' => 'TÉCNICO DE CAMPO DIEZ','codigo' => '69865479', 'contacto_cel' => '999999999', 'estado' => 'ACTIVO' ],
        ['name' => 'TÉCNICO DE CAMPO ONCE','codigo' => '78457896', 'contacto_cel' => '999999999', 'estado' => 'ACTIVO' ],
    ];

    foreach ($vendedores as $vendedor) {
        Encargado::create($vendedor);
    }

    $this->command->info('Encargados de prueba creados y sembrados!');
    }
}
