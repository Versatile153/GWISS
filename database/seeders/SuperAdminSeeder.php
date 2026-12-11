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
        SuperAdmin::updateOrCreate(
            ['email' => 'ernest@gwiss.com'],
            [
                'name'     => 'Earnest Sunday Okoro',
                'password' => Hash::make('Ernest@2026'),
            ]
        );

        $this->command->info('✅ Super Admin created:');
        $this->command->info('   Email    : ernest@gwiss.com');
        $this->command->info('   Password : Ernest@2026');
    }
}