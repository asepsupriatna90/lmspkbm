<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Academic\Models\AcademicYear;

class AcademicYearSeeder extends Seeder
{
    public function run()
    {
        AcademicYear::truncate();
        AcademicYear::create([
            'name' => '2025/2026',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);
        AcademicYear::create([
            'name' => '2024/2025',
            'semester' => 'Genap',
            'is_active' => false,
        ]);
    }
}
