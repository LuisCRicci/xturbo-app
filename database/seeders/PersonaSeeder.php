<?php

namespace Database\Seeders;

use App\Models\Persona;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PersonaSeeder extends Seeder
{
        /**
     * Run the database seeds.
     */
    public function run()
    {
        $jsonFile = file_get_contents(database_path('datos/personas.json'));
        $personas = json_decode($jsonFile, true);

        foreach ($personas as $personaData) {
            Persona::create([
                'tipo_documento' => $personaData['tipo_documento'],
                'numero_documento' => $personaData['numero_documento'],
                'nombre_completo' => $personaData['nombre_completo'],
                'representante' => $personaData['representante'],
                'nacionalidad' => $personaData['nacionalidad'],
                'telefonop' => $personaData['telefonop'],
                'email' => $personaData['email']
            ]);
        }

        $this->command->info('Naps parte a sembradas!');
    }
}
