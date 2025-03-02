<?php

use App\Models\Coach;

class CoachSeeder
{
    public function run()
    {
        Coach::create([
            'document_type' => 1,
            'document_number' => '20000001',
            'name' => 'Carlos',
            'paternal_surname' => 'Ramírez',
            'maternal_surname' => 'Soto',
            'email' => 'carlos@example.com',
            'phone' => '999111222',
            'address' => 'Jr. Las Flores 456',
            'status' => 1,
        ]);

        Coach::create([
            'document_type' => 1,
            'document_number' => '20000002',
            'name' => 'María',
            'paternal_surname' => 'García',
            'maternal_surname' => 'Núñez',
            'email' => 'maria@example.com',
            'phone' => '999333444',
            'address' => 'Av. Los Olivos 789',
            'status' => 1,
        ]);

        Coach::create([
            'document_type' => 1,
            'document_number' => '20000003',
            'name' => 'Jorge',
            'paternal_surname' => 'Mendoza',
            'maternal_surname' => 'Paredes',
            'email' => 'jorge@example.com',
            'phone' => '999555000',
            'address' => 'Calle Las Palmeras 321',
            'status' => 1,
        ]);

        Coach::create([
            'document_type' => 1,
            'document_number' => '20000004',
            'name' => 'Pedro',
            'paternal_surname' => 'Gallardo',
            'maternal_surname' => 'Cruz',
            'email' => 'pedro@example.com',
            'phone' => '999666111',
            'address' => 'Av. Las Palmas 159',
            'status' => 1,
        ]);
    }
}
