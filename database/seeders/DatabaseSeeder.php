<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(UsersSeeder::class);
        $this->call(AcademicStructureSeeder::class);
        $this->call(TeachersSeeder::class);
        $this->call(FamiliesSeeder::class);
        $this->call(AttendanceSeeder::class);
        $this->call(FinanceSeeder::class);
    }
}
