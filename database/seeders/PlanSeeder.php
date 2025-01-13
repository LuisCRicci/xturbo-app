<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * @return void
     */
    public function run()
    {
        $plans = [

            ['nombre' => '300 MBPS (CORP)', 'costo' => 0.00, 'descuento' => 0.00, 'estado' => 'BLOQUEADO', 'detalle' => 'MK DEDICADO'],
            ['nombre' => '150 MBPS (CORP)', 'costo' => 0.00, 'descuento' => 0.00, 'estado' => 'BLOQUEADO', 'detalle' => 'MK DEDICADO'],
            ['nombre' => '100 MBPS (CORP)', 'costo' => 0.00, 'descuento' => 0.00, 'estado' => 'BLOQUEADO', 'detalle' => 'MK DEDICADO'],
            ['nombre' => '70 MBPS (CORP)', 'costo' => 0.00, 'descuento' => 0.00, 'estado' => 'BLOQUEADO', 'detalle' => 'MK DEDICADO'],
            ['nombre' => '50 MBPS (CORP)', 'costo' => 0.00, 'descuento' => 0.00, 'estado' => 'BLOQUEADO', 'detalle' => 'MK DEDICADO'],
            ['nombre' => '20 MBPS (CORP)', 'costo' => 0.00, 'descuento' => 0.00, 'estado' => 'BLOQUEADO', 'detalle' => 'MK DEDICADO'],

            ['nombre' => 'TRABAJO INTERNO', 'costo' => 00.00, 'descuento' => 0.00, 'estado' => 'CADUCADO', 'detalle' => 'OLT'],

            ['nombre' => '800 MBPS', 'costo' => 120.00, 'descuento' => 20.00, 'estado' => 'VIGENTE', 'detalle' => 'OLT'],
            ['nombre' => '500 MBPS', 'costo' => 79.00, 'descuento' => 5.00, 'estado' => 'VIGENTE', 'detalle' => 'OLT'],
            ['nombre' => '320 MBPS', 'costo' => 69.00, 'descuento' => 5.00, 'estado' => 'VIGENTE', 'detalle' => 'OLT'],
            ['nombre' => '120 MBPS', 'costo' => 64.00, 'descuento' => 5.00, 'estado' => 'VIGENTE', 'detalle' => 'OLT'],
            ['nombre' => '50 MBPS', 'costo' => 50.00, 'descuento' => 0.00, 'estado' => 'VIGENTE', 'detalle' => 'OLT'],




        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }

        $this->command->info('Planes sembrados!');
    }
}
