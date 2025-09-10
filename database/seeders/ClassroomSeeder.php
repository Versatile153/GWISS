<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Classroom;

class ClassroomSeeder extends Seeder
{
    public function run()
    {
        $classes = ['JS1', 'JS2', 'JS3', 'SS1', 'SS2', 'SS3'];

        foreach ($classes as $class) {
            Classroom::updateOrCreate(['name' => $class]);
        }
    }
}
