<?php

namespace Database\Seeders;
use App\Models\ClassRoom;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassRoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            foreach ([
            ['name' => 'Form 1 Science A', 'form' => 'Form 1', 'stream' => 'Science'],
            ['name' => 'Form 1 Science B', 'form' => 'Form 1', 'stream' => 'Science'],
            ['name' => 'Form 2 Science A', 'form' => 'Form 2', 'stream' => 'Science'],
            ['name' => 'Form 2 Arts A',    'form' => 'Form 2', 'stream' => 'Arts'],
            ['name' => 'Form 3 Science A', 'form' => 'Form 3', 'stream' => 'Science'],
        ] as $c) ClassRoom::create($c);
    }
}
