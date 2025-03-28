<?php

use App\Models\Customer;

class CustomerSeeder
{
    public function run()
    {
        $customers = [
            ['document_type' => 1, 'document_number' => '12345678', 'name' => 'Pedro',   'lastname' => 'Gómez',     'email' => 'pedro@example.com',   'phone' => '999555666', 'address' => 'Jr. Amazonas 111'],
            ['document_type' => 1, 'document_number' => '87654321', 'name' => 'Ana',     'lastname' => 'López',     'email' => 'ana@example.com',     'phone' => '999777888', 'address' => 'Av. Grau 222'],
            ['document_type' => 1, 'document_number' => '11223344', 'name' => 'Luis',    'lastname' => 'Fernández', 'email' => 'luis@example.com',    'phone' => '999222333', 'address' => 'Calle Tacna 333'],
            ['document_type' => 1, 'document_number' => '44332211', 'name' => 'Sofía',   'lastname' => 'Castillo',  'email' => 'sofia@example.com',   'phone' => '999888111', 'address' => 'Jr. Cusco 444'],
            ['document_type' => 1, 'document_number' => '55667788', 'name' => 'Carlos',  'lastname' => 'Ramírez',   'email' => 'carlos@example.com',  'phone' => '999111222', 'address' => 'Av. Arequipa 555'],
            ['document_type' => 1, 'document_number' => '99887766', 'name' => 'María',   'lastname' => 'Torres',    'email' => 'maria@example.com',   'phone' => '999333444', 'address' => 'Jr. Puno 666'],
            ['document_type' => 1, 'document_number' => '22334455', 'name' => 'Jorge',   'lastname' => 'Rojas',     'email' => 'jorge@example.com',   'phone' => '999444555', 'address' => 'Calle Lima 777'],
            ['document_type' => 1, 'document_number' => '66778899', 'name' => 'Lucía',   'lastname' => 'Mendoza',   'email' => 'lucia@example.com',   'phone' => '999555777', 'address' => 'Av. Brasil 888'],
            ['document_type' => 1, 'document_number' => '33445566', 'name' => 'Miguel',  'lastname' => 'Vargas',    'email' => 'miguel@example.com',  'phone' => '999666888', 'address' => 'Jr. Junín 999'],
            ['document_type' => 1, 'document_number' => '77889900', 'name' => 'Elena',   'lastname' => 'Paredes',   'email' => 'elena@example.com',   'phone' => '999777999', 'address' => 'Av. Salaverry 1010'],
            ['document_type' => 1, 'document_number' => '44556677', 'name' => 'Diego',   'lastname' => 'Herrera',   'email' => 'diego@example.com',   'phone' => '999888000', 'address' => 'Calle Ica 1111'],
            ['document_type' => 1, 'document_number' => '88990011', 'name' => 'Paola',   'lastname' => 'Salazar',   'email' => 'paola@example.com',   'phone' => '999999111', 'address' => 'Jr. Ucayali 1212'],
            ['document_type' => 1, 'document_number' => '55664433', 'name' => 'Ricardo', 'lastname' => 'Chávez',    'email' => 'ricardo@example.com', 'phone' => '999123456', 'address' => 'Av. Universitaria 1313'],
            ['document_type' => 1, 'document_number' => '99881122', 'name' => 'Carmen',  'lastname' => 'Flores',    'email' => 'carmen@example.com',  'phone' => '999234567', 'address' => 'Jr. Huallaga 1414'],
            ['document_type' => 1, 'document_number' => '22336677', 'name' => 'Andrés',  'lastname' => 'Guerrero',  'email' => 'andres@example.com',  'phone' => '999345678', 'address' => 'Calle Moquegua 1515'],
            ['document_type' => 1, 'document_number' => '66772233', 'name' => 'Valeria', 'lastname' => 'Ortiz',     'email' => 'valeria@example.com', 'phone' => '999456789', 'address' => 'Av. Colonial 1616'],
            ['document_type' => 1, 'document_number' => '33448899', 'name' => 'Fernando','lastname' => 'Ríos',      'email' => 'fernando@example.com','phone' => '999567890', 'address' => 'Jr. Paruro 1717'],
            ['document_type' => 1, 'document_number' => '77885544', 'name' => 'Gabriela','lastname' => 'Soto',      'email' => 'gabriela@example.com','phone' => '999678901', 'address' => 'Av. Abancay 1818'],
            ['document_type' => 1, 'document_number' => '44112233', 'name' => 'Hugo',    'lastname' => 'Cabrera',   'email' => 'hugo@example.com',    'phone' => '999789012', 'address' => 'Calle Ayacucho 1919'],
            ['document_type' => 1, 'document_number' => '88554411', 'name' => 'Patricia','lastname' => 'Ramos',     'email' => 'patricia@example.com','phone' => '999890123', 'address' => 'Jr. Cajamarca 2020'],
        ];

        foreach ($customers as $customer) {
            Customer::create(array_merge($customer, ['status' => 1]));
        }
    }
}
