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
        $plans = Plan::all();
        $user = User::first();

        PlanDetails::create([
            'customer_id' => $customers[0]->id,
            'plan_id' => $plans[0]->id,
            'date' => '2025-01-05',
            'hour' => '2025-01-05 09:00:00',
            'due_date' => '2025-02-05',
            'status' => 1,
            'user_id' => $user->id,
        ]);

        PlanDetails::create([
            'customer_id' => $customers[1]->id,
            'plan_id' => $plans[1]->id,
            'date' => '2025-01-10',
            'hour' => '2025-01-10 10:30:00',
            'due_date' => '2025-02-10',
            'status' => 1,
            'user_id' => $user->id,
        ]);

        PlanDetails::create([
            'customer_id' => $customers[2]->id,
            'plan_id' => $plans[2]->id,
            'date' => '2025-01-15',
            'hour' => '2025-01-15 17:00:00',
            'due_date' => '2026-01-15',
            'status' => 1,
            'user_id' => $user->id,
        ]);

        PlanDetails::create([
            'customer_id' => $customers[3]->id,
            'plan_id' => $plans[3]->id,
            'date' => '2025-02-17',
            'hour' => '2025-02-17 10:00:00',
            'due_date' => '2025-03-17',
            'status' => 1,
            'user_id' => $user->id,
        ]);
    }
}
