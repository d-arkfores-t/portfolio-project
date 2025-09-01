<?php

namespace Database\Seeders;

use App\Models\CourseType;
use Illuminate\Database\Seeder;

class CourseTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * TODO: refactor into reusable data array
     *
     * @return void
     */
    public function run(): void
    {
        CourseType::create([
            'id' => 'wdt',
            'name' => 'WDT',
            'description' => 'Workforce Development Trust',
        ]);
        CourseType::create([
            'id' => 'kineo',
            'name' => 'Kineo',
            'description' => 'Kineo course providers',
        ]);
    }
}
