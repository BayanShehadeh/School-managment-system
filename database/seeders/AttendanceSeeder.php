<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Demo attendance for the last 10 school days (Friday/Saturday off).
     * Existing records are left untouched.
     */
    public function run()
    {
        $recorder = User::where('email', 'teacher@school.test')->value('id');
        $pattern = ['present', 'present', 'present', 'late', 'present', 'absent', 'present', 'present', 'excused', 'present'];

        $days = collect();
        for ($day = today(); $days->count() < count($pattern); $day = $day->copy()->subDay()) {
            if (!$day->isFriday() && !$day->isSaturday()) {
                $days->push($day);
            }
        }

        foreach (Student::all() as $student) {
            foreach ($days as $i => $day) {
                Attendance::firstOrCreate(
                    ['student_id' => $student->id, 'date' => $day->toDateString()],
                    ['section_id' => $student->section_id, 'status' => $pattern[$i], 'recorded_by' => $recorder]
                );
            }
        }
    }
}
