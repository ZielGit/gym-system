<?php

use App\Models\Routine;

class RoutineSeeder
{
    public function run()
    {
        Routine::create([
            'day' => 'Lunes',
            'description' => 'Entrenamiento de piernas y glúteos',
            'status' => 1,
        ]);

        Routine::create([
            'day' => 'Martes',
            'description' => 'Entrenamiento de espalda y bíceps',
            'status' => 1,
        ]);

        Routine::create([
            'day' => 'Miércoles',
            'description' => 'Cardio y abdomen',
            'status' => 1,
        ]);

        Routine::create([
            'day' => 'Jueves',
            'description' => 'Entrenamiento de pecho y tríceps',
            'status' => 1,
        ]);

        Routine::create([
            'day' => 'Viernes',
            'description' => 'Entrenamiento de brazos y ABS',
            'status' => 1,
        ]);
    }
}
