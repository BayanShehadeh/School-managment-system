<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    /**
     * Sections assigned to the signed-in teacher.
     */
    public function index(Request $request)
    {
        $teacher = $request->user()->teacher;
        $sections = $teacher
            ? $teacher->sections()->with('grade', 'classroom', 'teachers.user')->withCount('students')->orderBy('grade_id')->orderBy('classroom_id')->orderBy('name')->get()
            : collect();

        return view('teacher.sections', compact('teacher', 'sections'));
    }
}
