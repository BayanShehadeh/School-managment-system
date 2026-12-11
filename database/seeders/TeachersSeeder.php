<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeachersSeeder extends Seeder
{
    /**
     * Gives the demo teacher account (teacher@school.test) a profile and a few sections.
     */
    public function run()
    {
        $user = User::where('email', 'teacher@school.test')->first();
        if (!$user) {
            return;
        }

        $teacher = $user->teacher()->firstOrCreate([], [
            'specialization' => 'الرياضيات',
            'gender' => 'male',
            'phone' => '0790000000',
            'joining_date' => '2024-09-01',
        ]);

        if ($teacher->sections()->doesntExist()) {
            $teacher->sections()->sync(Section::orderBy('id')->limit(4)->pluck('id'));
        }
    }
}
