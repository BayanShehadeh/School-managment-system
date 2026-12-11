<?php

namespace Database\Seeders;

use App\Models\Fee;
use App\Models\Grade;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class FinanceSeeder extends Seeder
{
    /**
     * Demo tuition fee per grade for the current year, and one payment for the demo student.
     */
    public function run()
    {
        $year = Fee::currentAcademicYear();
        $amounts = [800, 1000, 1200];

        foreach (Grade::orderBy('id')->get() as $i => $grade) {
            Fee::firstOrCreate(
                ['name' => 'القسط الدراسي', 'grade_id' => $grade->id, 'classroom_id' => null, 'academic_year' => $year],
                ['type' => 'tuition', 'amount' => $amounts[$i] ?? 1000]
            )->applyToStudents();
        }

        $student = Student::whereHas('user', function ($q) {
            $q->where('email', 'student@school.test');
        })->first();

        if ($student && $student->payments()->doesntExist()) {
            $student->payments()->create([
                'amount' => 300, 'paid_at' => today()->toDateString(), 'method' => 'cash',
                'received_by' => User::where('email', 'accountant@school.test')->value('id'),
            ]);
        }
    }
}
