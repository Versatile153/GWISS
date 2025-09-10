<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Teacher
        User::create([
            'name' => 'Teacher One',
            'email' => 'teacher@example.com',
            'password' => Hash::make('password'),
            'registration_number' => 'TCH001',
            'role' => 'teacher',
        ]);

        // Students (sample from result sheet)
        $students = [
            ['name' => 'Akpovwerha Faith', 'registration_number' => 'STU001'],
            ['name' => 'Amaechi Chimemetamnma', 'registration_number' => 'STU002'],
            ['name' => 'Onu Mary', 'registration_number' => 'STU003'],
        ];

        foreach ($students as $student) {
            User::create([
                'name' => $student['name'],
                'email' => strtolower(str_replace(' ', '', $student['name'])) . '@student.com',
                'password' => Hash::make('password'),
                'registration_number' => $student['registration_number'],
                'role' => 'student',
            ]);
        }
    }
}