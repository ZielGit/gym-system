<?php

use App\Models\Plan;

class PlanSeeder
{
    public function run()
    {
        Plan::create([
            'name' => 'Plan Básico',
            'description' => 'Acceso básico al gimnasio',
            'price' => 50.00,
            'condition' => 'MENSUAL',
            'status' => 1,
        ]);

        Plan::create([
            'name' => 'Plan Premium',
            'description' => 'Acceso completo al gimnasio',
            'price' => 100.00,
            'condition' => 'MENSUAL',
            'status' => 1,
        ]);

        Plan::create([
            'name' => 'Plan Anual',
            'description' => 'Membresía anual',
            'price' => 900.00,
            'condition' => 'ANUAL',
            'status' => 1,
        ]);

        Plan::create([
            'name' => 'Plan Estudiante',
            'description' => 'Plan con descuento para estudiantes',
            'price' => 40.00,
            'condition' => 'MENSUAL',
            'status' => 1,
        ]);
    }
}
