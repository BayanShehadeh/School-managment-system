<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SectionController extends Controller
{
    public function index()
    {
        $grades = Grade::with(['classrooms', 'sections' => function ($query) {
            $query->with('classroom', 'teachers.user')->withCount('students')->orderBy('classroom_id')->orderBy('name');
        }])->orderBy('id')->get();

        return view('academic.sections.index', compact('grades'));
    }

    public function store(Request $request)
    {
        Section::create($this->validated($request));

        return back()->with('success', 'تمت إضافة الفصل بنجاح');
    }

    public function update(Request $request, Section $section)
    {
        $data = $this->validated($request, $section);

        if ($data['classroom_id'] != $section->classroom_id && $section->students()->exists()) {
            return back()->with('error', 'لا يمكن نقل الفصل إلى صف آخر لوجود طلاب مسجلين فيه');
        }

        $section->update($data);

        return back()->with('success', 'تم تعديل الفصل بنجاح');
    }

    public function destroy(Section $section)
    {
        if ($section->students()->exists()) {
            return back()->with('error', 'لا يمكن حذف الفصل لوجود طلاب مسجلين فيه');
        }

        $section->delete();

        return back()->with('success', 'تم حذف الفصل بنجاح');
    }

    private function validated(Request $request, Section $section = null)
    {
        $data = $request->validate([
            'grade_id' => ['required', 'exists:grades,id'],
            // the classroom must belong to the chosen grade
            'classroom_id' => [
                'required',
                Rule::exists('classrooms', 'id')->where('grade_id', $request->grade_id),
            ],
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('sections')->where('classroom_id', $request->classroom_id)->ignore($section),
            ],
        ]);

        $data['status'] = $request->boolean('status');

        return $data;
    }
}
