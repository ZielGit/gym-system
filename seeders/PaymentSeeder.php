<?php

use App\Models\Payment;
use App\Models\PlanDetails;
use App\Models\User;

class PaymentSeeder
{
    public function run()
    {
        $planDetails = PlanDetails::all();
        $user        = User::first();

        foreach ($planDetails as $detail) {
            // El pago ocurre 15 min después del PlanDetail
            $timestampPago = strtotime($detail->hour . ' +15 minutes');

            Payment::create([
                'plan_detail_id' => $detail->id,
                'customer_id'    => $detail->customer_id,
                'plan_id'        => $detail->plan_id,
                'price'          => $detail->plan->price,
                'date'           => date('Y-m-d', $timestampPago),
                'hour'           => date('Y-m-d H:i:s', $timestampPago),
                'status'         => 1,
                'user_id'        => $user->id,
            ]);
        }
    }
}
