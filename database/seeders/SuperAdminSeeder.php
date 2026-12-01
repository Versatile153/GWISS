<?php

namespace Database\Seeders;

use App\Models\SuperAdmin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Use updateOrCreate to prevent duplicate errors if you run it twice
        SuperAdmin::updateOrCreate(
            ['email' => 'superadmin@gwiss.com'], // Check if this exists
            [
                'name' => 'System Administrator',
                'password' => Hash::make('SecurePassword123!'),
            ]
        );
    }
}