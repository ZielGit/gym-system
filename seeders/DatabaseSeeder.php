<?php

require_once __DIR__ . '/UserSeeder.php';
require_once __DIR__ . '/CompanySeeder.php';
require_once __DIR__ . '/CoachSeeder.php';
require_once __DIR__ . '/CustomerSeeder.php';
require_once __DIR__ . '/PlanSeeder.php';
require_once __DIR__ . '/RoutineSeeder.php';
require_once __DIR__ . '/PlanDetailSeeder.php';
require_once __DIR__ . '/PaymentSeeder.php';
require_once __DIR__ . '/AttendanceSeeder.php';

class DatabaseSeeder
{
    public function run()
    {
        (new UserSeeder())->run();
        (new CompanySeeder())->run();
        (new CoachSeeder())->run();
        (new CustomerSeeder())->run();
        (new PlanSeeder())->run();
        (new RoutineSeeder())->run();
        (new PlanDetailSeeder())->run();
        (new PaymentSeeder())->run();
        (new AttendanceSeeder())->run();
    }
}
