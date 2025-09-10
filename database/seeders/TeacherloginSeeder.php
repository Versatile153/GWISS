<?php

namespace Database\Seeders;

use App\Models\Teacherlogin;
use Illuminate\Database\Seeder;

class TeacherloginSeeder extends Seeder
{
    public function run()
    {
        Teacherlogin::create([
            'username' => 'teacher',
            'password' => bcrypt('hiddentreasures2025'),
            'school' => 'hiddentreasures',
            'status' => 'active',
        ]);
    }
}
