<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Guardian;
use App\Models\Payment;
use App\Models\Section;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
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
                    ['label' => 'الطلاب', 'value' => Student::count(), 'icon' => 'fa-child', 'color' => 'danger', 'route' => 'students.index'],
                    ['label' => 'أولياء الأمور', 'value' => Guardian::count(), 'icon' => 'fa-id-card', 'color' => 'secondary', 'route' => 'guardians.index'],
                ],
                'usersByRole' => User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role'),
            ]);
        }

        if ($user->hasRole(User::ROLE_TEACHER)) {
            $teacher = $user->teacher;
            $sections = $teacher
                ? $teacher->sections()->with('grade', 'classroom')->withCount('students')->orderBy('grade_id')->orderBy('classroom_id')->get()
                : collect();

            return view('dashboard.teacher', compact('teacher', 'sections'));
        }

        if ($user->hasRole(User::ROLE_ACCOUNTANT)) {
            $students = Student::withBalance()->get();

            return view('dashboard.accountant', [
                'totals' => [
                    'fees' => $students->sum('total_fees'),
                    'paid' => $students->sum('total_paid'),
                    'balance' => $students->sum('balance'),
                    'today' => Payment::whereDate('paid_at', today())->sum('amount'),
                ],
                'dueCount' => $students->where('balance', '>', 0)->count(),
                'recent' => Payment::with('student.user')->latest('id')->take(8)->get(),
            ]);
        }

        if ($user->hasRole(User::ROLE_PARENT)) {
            $guardian = $user->guardian;
            $children = $guardian
                ? $guardian->students()->withBalance()->with(['user', 'grade', 'classroom', 'section.teachers.user', 'attendances' => $this->thisMonth()])->get()
                : collect();

            return view('dashboard.parent', compact('guardian', 'children'));
        }

        if ($user->hasRole(User::ROLE_STUDENT)) {
            $student = optional($user->student)->load(['guardian.user', 'grade', 'classroom', 'section.teachers.user', 'attendances' => $this->thisMonth()]);

            return view('dashboard.student', compact('student'));
        }

        return view('dashboard.general');
    }

    private function thisMonth()
    {
        return function ($query) {
            $query->where('date', '>=', today()->startOfMonth()->toDateString());
        };
    }
}
