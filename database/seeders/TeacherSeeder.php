<?php
namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run()
    {
        Teacher::create([
            'username' => 'teacher',
            'password' => bcrypt('hiddentreasures2025'),
            'school' => 'hiddentreasures',
            'status' => 'active',
        ]);
    }
}