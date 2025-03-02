<?php

use App\Models\Payment;
use App\Models\PlanDetails;
use App\Models\User;

class PaymentSeeder
{
    public function run()
    {
        $planDetails = PlanDetails::all();
        $user = User::first();

        Payment::create([
            'plan_detail_id' => $planDetails[0]->id,
            'customer_id' => $planDetails[0]->customer_id,
            'plan_id' => $planDetails[0]->plan_id,
            'price' => 50.00,
            'date' => '2025-01-05',
            'hour' => '2025-01-05 09:15:00',
            'status' => 1,
            'user_id' => $user->id,
        ]);

        Payment::create([
            'plan_detail_id' => $planDetails[1]->id,
            'customer_id' => $planDetails[1]->customer_id,
            'plan_id' => $planDetails[1]->plan_id,
            'price' => 100.00,
            'date' => '2025-01-10',
            'hour' => '2025-01-10 10:45:00',
            'status' => 1,
            'user_id' => $user->id,
        ]);

        Payment::create([
            'plan_detail_id' => $planDetails[2]->id,
            'customer_id' => $planDetails[2]->customer_id,
            'plan_id' => $planDetails[2]->plan_id,
            'price' => 900.00,
            'date' => '2025-01-15',
            'hour' => '2025-01-15 17:20:00',
            'status' => 1,
            'user_id' => $user->id,
        ]);

        Payment::create([
            'plan_detail_id' => $planDetails[3]->id,
            'customer_id' => $planDetails[3]->customer_id,
            'plan_id' => $planDetails[3]->plan_id,
            'price' => 40.00,
            'date' => '2025-02-17',
            'hour' => '2025-02-17 10:20:00',
            'status' => 1,
            'user_id' => $user->id,
        ]);
    }
}
