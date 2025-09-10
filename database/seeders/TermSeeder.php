<?php
namespace Database\Seeders;

use App\Models\Term;
use Illuminate\Database\Seeder;

class TermSeeder extends Seeder
{
    public function run()
    {
        Term::create([
            'name' => 'Second Term 2024/2025',
            'start_date' => '2025-01-01',
            'end_date' => '2025-04-04',
            'is_active' => true,
        ]);
    }
}