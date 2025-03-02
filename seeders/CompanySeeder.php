<?php

use App\Models\Company;

class CompanySeeder
{
    public function run()
    {
        Company::create([
            'ruc' => '20123456789',
            'name' => 'Gym System',
            'tax_domicile' => 'Av. Principal 123',
            'email' => 'contacto@gymsystem.com',
            'phone' => '999999999',
        ]);
    }
}
