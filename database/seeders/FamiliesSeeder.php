<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Seeder;

class FamiliesSeeder extends Seeder
{
    /**
     * Links the demo parent (parent@school.test) and student (student@school.test)
     * accounts: a guardian profile, and the student enrolled in the first section.
     */
    public function run()
    {
        $parentUser = User::where('email', 'parent@school.test')->first();
        $studentUser = User::where('email', 'student@school.test')->first();
        $section = Section::orderBy('id')->first();

        if (!$parentUser || !$studentUser || !$section) {
            return;
        }

        $guardian = $parentUser->guardian()->firstOrCreate([], [
            'phone' => '0791111111',
            'job' => 'مهندس',
        ]);

        $studentUser->student()->firstOrCreate([], [
            'guardian_id' => $guardian->id,
            'grade_id' => $section->grade_id,
            'classroom_id' => $section->classroom_id,
            'section_id' => $section->id,
            'gender' => 'male',
            'birth_date' => '2019-03-15',
            'admission_date' => '2025-09-01',
        ]);
    }
}
