<?php

use App\Models\User;

class UserSeeder
{
    public function run()
    {
        User::create([
            'document_type' => 1,
            'document_number' => '10000001',
            'name' => 'Administrador',
            'paternal_surname' => 'Sistema',
            'maternal_surname' => 'Gym',
            'email' => 'admin@example.com',
            'phone' => '900000001',
            'password' => password_hash('password', PASSWORD_BCRYPT),
            'status' => 1,
        ]);

        User::create([
            'document_type' => 1,
            'document_number' => '10000002',
            'name' => 'Juan',
            'paternal_surname' => 'Pérez',
            'maternal_surname' => 'Flores',
            'email' => 'juan@example.com',
            'phone' => '900000002',
            'password' => password_hash('password', PASSWORD_BCRYPT),
            'status' => 1,
        ]);

        User::create([
            'document_type' => 1,
            'document_number' => '10000003',
            'name' => 'Lucía',
            'paternal_surname' => 'Torres',
            'maternal_surname' => 'Vega',
            'email' => 'lucia@example.com',
            'phone' => '900000003',
            'password' => password_hash('password', PASSWORD_BCRYPT),
            'status' => 1,
        ]);

        User::create([
            'document_type' => 1,
            'document_number' => '10000004',
            'name' => 'Diego',
            'paternal_surname' => 'Rojas',
            'maternal_surname' => 'Castro',
            'email' => 'diego@example.com',
            'phone' => '900000004',
            'password' => password_hash('password', PASSWORD_BCRYPT),
            'status' => 1,
        ]);
    }
}
