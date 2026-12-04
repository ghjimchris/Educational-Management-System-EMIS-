<?php

namespace Database\Seeders;
use App\Models\Staff;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Staff::create([
            'first_name' => 'James', 'last_name' => 'Aidoo',
            'sex' => 'Male', 'position' => 'Super Admin',
            'role' => 'admin', 'department' => 'Administration',
            'employment_date' => '2015-08-01',
            'email' => 'admin@fshts.edu.gh',
            'password' => Hash::make('password'),
            'status' => 'Active',
        ]);

        Staff::create([
            'first_name' => 'Emmanuel', 'last_name' => 'Acheampong',
            'sex' => 'Male', 'position' => 'Form Master',
            'role' => 'teacher', 'department' => 'Mathematics',
            'employment_date' => '2018-09-01',
            'email' => 'teacher@fshts.edu.gh',
            'password' => Hash::make('password'),
            'status' => 'Active',
        ]);

        Staff::create([
            'first_name' => 'Grace', 'last_name' => 'Owusu',
            'sex' => 'Female', 'position' => 'School Bursar',
            'role' => 'bursar', 'department' => 'Finance',
            'employment_date' => '2020-01-15',
            'email' => 'bursar@fshts.edu.gh',
            'password' => Hash::make('password'),
            'status' => 'Active',
        ]);
    }
}
