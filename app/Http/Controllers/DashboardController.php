<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Section;
use App\Models\Teacher;
use App\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * One dashboard URL, content chosen by the signed-in user's role.
     */
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return view('dashboard.admin', [
                'stats' => [
                    ['label' => 'المراحل', 'value' => Grade::count(), 'icon' => 'fa-university', 'color' => 'primary', 'route' => 'grades.index'],
                    ['label' => 'الصفوف', 'value' => Classroom::count(), 'icon' => 'fa-th-large', 'color' => 'info', 'route' => 'classrooms.index'],
                    ['label' => 'الفصول', 'value' => Section::count(), 'icon' => 'fa-users', 'color' => 'success', 'route' => 'sections.index'],
                    ['label' => 'المعلمون', 'value' => Teacher::count(), 'icon' => 'fa-graduation-cap', 'color' => 'warning', 'route' => 'teachers.index'],
                ],
                'usersByRole' => User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role'),
            ]);
        }

        if ($user->hasRole(User::ROLE_TEACHER)) {
            $teacher = $user->teacher;
            $sections = $teacher
                ? $teacher->sections()->with('grade', 'classroom')->orderBy('grade_id')->orderBy('classroom_id')->get()
                : collect();

            return view('dashboard.teacher', compact('teacher', 'sections'));
        }

        return view('dashboard.general');
    }
}
