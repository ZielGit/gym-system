<?php

use App\Models\Attendance;
use App\Models\Customer;
use App\Models\Coach;
use App\Models\Routine;
use App\Models\User;

class AttendanceSeeder
{
    public function run()
    {
        $customers = Customer::all();
        $coaches = Coach::all();
        $routines = Routine::all();
        $user = User::first();

        Attendance::create([
            'customer_id' => $customers[0]->id,
            'date' => '2025-01-01',
            'check_in_time' => '2025-01-01 08:00:00',
            'check_out_time' => '2025-01-01 09:30:00',
            'coach_id' => $coaches[0]->id,
            'routine_id' => $routines[0]->id,
            'status' => 0,
            'user_id' => $user->id,
        ]);

        Attendance::create([
            'customer_id' => $customers[1]->id,
            'date' => '2025-01-01',
            'check_in_time' => '2025-01-01 16:00:00',
            'check_out_time' => null,
            'coach_id' => $coaches[1]->id,
            'routine_id' => $routines[1]->id,
            'status' => 1,
            'user_id' => $user->id,
        ]);

        Attendance::create([
            'customer_id' => $customers[2]->id,
            'date' => '2025-01-02',
            'check_in_time' => '2025-01-02 07:00:00',
            'check_out_time' => '2025-01-02 08:00:00',
            'coach_id' => $coaches[2]->id,
            'routine_id' => $routines[2]->id,
            'status' => 0,
            'user_id' => $user->id,
        ]);

        Attendance::create([
            'customer_id' => $customers[3]->id,
            'date' => '2025-01-02',
            'check_in_time' => '2025-01-02 18:00:00',
            'check_out_time' => '2025-01-02 19:15:00',
            'coach_id' => $coaches[3]->id,
            'routine_id' => $routines[3]->id,
            'status' => 0,
            'user_id' => $user->id,
        ]);
    }
}
