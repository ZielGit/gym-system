<?php

use App\Models\PlanDetails;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\User;

class PlanDetailSeeder
{
    public function run()
    {
        $customers = Customer::all();
        $plans     = Plan::all();
        $user      = User::first();

        // 1) Datos históricos: todos los meses del año anterior al actual
        $anioHistorico = date('Y') - 1;

        // Cantidad de registros por mes
        $registrosPorMes = [5, 7, 6, 9, 8, 10, 7, 11, 9, 12, 10, 13];

        foreach ($registrosPorMes as $mesIndex => $cantidad) {
            $mes = $mesIndex + 1; // 1..12

            for ($i = 0; $i < $cantidad; $i++) {
                $customer = $customers[rand(0, $customers->count() - 1)];
                $plan     = $plans[rand(0, $plans->count() - 1)];

                $dia   = rand(1, 28);
                $hora  = rand(8, 18);
                $min   = rand(0, 59);
                $seg   = rand(0, 59);

                // Timestamp del registro dentro del mes/año histórico
                $timestamp = mktime($hora, $min, $seg, $mes, $dia, $anioHistorico);

                $fecha      = date('Y-m-d', $timestamp);
                $horaExacta = date('Y-m-d H:i:s', $timestamp);
                $dueDate    = date('Y-m-d', strtotime($fecha . ' ' . $this->planDuration($plan)));

                PlanDetails::create([
                    'customer_id' => $customer->id,
                    'plan_id'     => $plan->id,
                    'date'        => $fecha,
                    'hour'        => $horaExacta,
                    'due_date'    => $dueDate,
                    'status'      => 1,
                    'user_id'     => $user->id,
                ]);
            }
        }

        // 2) Datos del DÍA ACTUAL con tendencia por plan
        // Cantidad de registros por plan (índice = posición del plan)
        $cantidadPorPlan = [3, 6, 1, 4];

        $hoy = date('Y-m-d');

        foreach ($plans as $index => $plan) {
            // Si hay menos planes que posiciones, reciclamos valores
            $cantidad = $cantidadPorPlan[$index] ?? rand(1, 5);

            for ($i = 0; $i < $cantidad; $i++) {
                $customer = $customers[rand(0, $customers->count() - 1)];

                // Horas variadas dentro del día (8am a 7pm) y minutos aleatorios
                $hora = rand(8, 19);
                $min  = rand(0, 59);
                $seg  = rand(0, 59);

                $timestamp  = mktime($hora, $min, $seg, date('m'), date('d'), date('Y'));
                $horaExacta = date('Y-m-d H:i:s', $timestamp);
                $dueDate    = date('Y-m-d', strtotime($hoy . ' ' . $this->planDuration($plan)));

                PlanDetails::create([
                    'customer_id' => $customer->id,
                    'plan_id'     => $plan->id,
                    'date'        => $hoy,
                    'hour'        => $horaExacta,
                    'due_date'    => $dueDate,
                    'status'      => 1,
                    'user_id'     => $user->id,
                ]);
            }
        }
    }

    private function planDuration(Plan $plan): string
    {
        return $plan->condition === 'ANUAL' ? '+1 year' : '+1 month';
    }
}
