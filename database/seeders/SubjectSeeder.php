<?php

namespace Database\Seeders;
use App\Models\Subject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           foreach ([
            ['subject_name' => 'Core Mathematics', 'subject_code' => 'CMATH'],
            ['subject_name' => 'English Language',  'subject_code' => 'ENG'],
            ['subject_name' => 'Integrated Science','subject_code' => 'INTSCI'],
            ['subject_name' => 'Physics',           'subject_code' => 'PHY'],
            ['subject_name' => 'Chemistry',         'subject_code' => 'CHEM'],
            ['subject_name' => 'Biology',           'subject_code' => 'BIO'],
            ['subject_name' => 'Elective Maths',    'subject_code' => 'EMATH'],
            ['subject_name' => 'ICT',               'subject_code' => 'ICT'],
        ] as $s) Subject::create($s);
    }
}
