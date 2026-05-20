<?php

namespace Database\Seeders;
use App\Models\Designation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Designation::insert([
            [
                'designation' => 'Software Engineer',
                'department_id' => 2
            ],
            [
                'designation' => 'Associate Software Engineer',
                'department_id' => 2
            ],
            [
                'designation' => 'Trainee Software Engineer',
                'department_id' => 2
            ],
            [
                'designation' => 'HR Executive',
                'department_id' => 1
            ],
            [
                'designation' => 'Tech Lead',
                'department_id' => 2
            ],
            [
                'designation' => 'Project Manager',
                'department_id' => 3
            ],
            [
                'designation' => 'Finance Manager',
                'department_id' => 4
            ],
            [
                'designation' => 'Director',
                'department_id' => 5
            ],
        ]);
    }
}
