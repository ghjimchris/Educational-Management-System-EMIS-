<?php

namespace Database\Seeders;
use App\Models\Student;
use App\Models\Fee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $student = Student::create([
            'index_number'        => 'FSHS/2025/0142',
            'first_name'          => 'Kofi',
            'last_name'           => 'Mensah-Adu',
            'sex'                 => 'Male',
            'date_of_birth'       => '2008-05-12',
            'programme_id'        => 1,
            'class_id'            => 3,
            'house'               => 'Nkrumah',
            'residential_status'  => 'Boarding',
            'guardian_name'       => 'Mr. Kwame Mensah',
            'guardian_phone'      => '0244123456',
            'guardian_relation'   => 'Father',
            'enrolment_date'     => '2025-09-01',
            'status'              => 'Active',
            'admission_status'    => 'Approved',
            'email'               => 'kofi@fshts.edu.gh',
            'password'            => Hash::make('password'),
        ]);

        Fee::create([
            'student_id'    => $student->student_id,
            'fee_type'      => 'Tuition',
            'amount_due'    => 2500.00,
            'amount_paid'   => 2050.00,
            'academic_year' => '2026/2027',
            'term'          => 'First Term',
        ]);
    }
}
