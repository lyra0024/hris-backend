<?php

namespace Database\Seeders;
use App\Models\EmploymentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmploymentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EmploymentType::insert([
            ['employment_type' => 'Full Time'],
            ['employment_type' => 'Part Time'],
            ['employment_type' => 'Contract'],
            ['employment_type' => 'Intern'],
        ]);
    }
}
