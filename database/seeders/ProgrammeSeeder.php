<?php

namespace Database\Seeders;
use App\Models\Programme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProgrammeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'General Science', 'code' => 'SCI', 'description' => 'Physics, Chemistry, Biology'],
            ['name' => 'General Arts',    'code' => 'ART', 'description' => 'Literature, History, Government'],
            ['name' => 'Technical',       'code' => 'TEC', 'description' => 'Building, Woodwork, TD'],
            ['name' => 'Business',        'code' => 'BUS', 'description' => 'Accounting, Business'],
            ['name' => 'Home Economics',  'code' => 'HEC', 'description' => 'Food & Nutrition'],
        ] as $p) Programme::create($p);
    }
}
