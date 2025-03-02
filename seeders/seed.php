<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/Database.php';

use Config\Database;

Database::bootEloquent();

require __DIR__ . '/DatabaseSeeder.php';

$seeder = new DatabaseSeeder();
$seeder->run();

echo "Seeders ejecutados correctamente.\n";
