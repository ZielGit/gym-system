<?php

use App\Models\Customer;

class CustomerSeeder
{
    public function run()
    {
        Customer::create([
            'document_type' => 1,
            'document_number' => '12345678',
            'name' => 'Pedro',
            'lastname' => 'Gómez',
            'email' => 'pedro@example.com',
            'phone' => '999555666',
            'address' => 'Jr. Amazonas 111',
            'status' => 1,
        ]);

        Customer::create([
            'document_type' => 1,
            'document_number' => '87654321',
            'name' => 'Ana',
            'lastname' => 'López',
            'email' => 'ana@example.com',
            'phone' => '999777888',
            'address' => 'Av. Grau 222',
            'status' => 1,
        ]);

        Customer::create([
            'document_type' => 1,
            'document_number' => '11223344',
            'name' => 'Luis',
            'lastname' => 'Fernández',
            'email' => 'luis@example.com',
            'phone' => '999222333',
            'address' => 'Calle Tacna 333',
            'status' => 1,
        ]);

        Customer::create([
            'document_type' => 1,
            'document_number' => '44332211',
            'name' => 'Sofía',
            'lastname' => 'Castillo',
            'email' => 'sofia@example.com',
            'phone' => '999888111',
            'address' => 'Jr. Cusco 444',
            'status' => 1,
        ]);
    }
}
