<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Position::create(['name' => 'Manager', 'base_salary' => 3000.00]);
        Position::create(['name' => 'Software Developer', 'base_salary' => 2500.00]);
        Position::create(['name' => 'Designer', 'base_salary' => 2200.00]);
        Position::create(['name' => 'Sales Executive', 'base_salary' => 2000.00]);
        Position::create(['name' => 'HR Officer', 'base_salary' => 1800.00]);
    }
}
