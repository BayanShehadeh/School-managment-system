<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Seeder;

class AcademicStructureSeeder extends Seeder
{
    /**
     * Demo grades > classrooms > sections (أ، ب) — safe to run repeatedly.
     */
    public function run()
    {
        $structure = [
            'المرحلة الابتدائية' => ['الصف الأول', 'الصف الثاني', 'الصف الثالث', 'الصف الرابع', 'الصف الخامس', 'الصف السادس'],
            'المرحلة المتوسطة' => ['الصف الأول المتوسط', 'الصف الثاني المتوسط', 'الصف الثالث المتوسط'],
            'المرحلة الثانوية' => ['الصف الأول الثانوي', 'الصف الثاني الثانوي', 'الصف الثالث الثانوي'],
        ];

        foreach ($structure as $gradeName => $classrooms) {
            $grade = Grade::firstOrCreate(['name' => $gradeName]);

            foreach ($classrooms as $classroomName) {
                $classroom = $grade->classrooms()->firstOrCreate(['name' => $classroomName]);

                foreach (['أ', 'ب'] as $sectionName) {
                    $classroom->sections()->firstOrCreate(
                        ['name' => $sectionName],
                        ['grade_id' => $grade->id, 'status' => true]
                    );
                }
            }
        }
    }
}
