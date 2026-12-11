<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    public function index(Request $request)
    {
        $grades = Grade::orderBy('id')->get();

        $classrooms = Classroom::with('grade')
            ->withCount('sections')
            ->when($request->filled('grade_id'), function ($query) use ($request) {
                $query->where('grade_id', $request->grade_id);
            })
            ->orderBy('grade_id')->orderBy('id')
            ->get();

        return view('academic.classrooms.index', compact('grades', 'classrooms'));
    }

    public function store(Request $request)
    {
        Classroom::create($this->validated($request));

        return back()->with('success', 'تمت إضافة الصف بنجاح');
    }

    public function update(Request $request, Classroom $classroom)
    {
        $data = $this->validated($request, $classroom);

        if ($data['grade_id'] != $classroom->grade_id && $classroom->sections()->exists()) {
            return back()->with('error', 'لا يمكن نقل الصف إلى مرحلة أخرى لوجود فصول مرتبطة به');
        }

        $classroom->update($data);

        return back()->with('success', 'تم تعديل الصف بنجاح');
    }

    public function destroy(Classroom $classroom)
    {
        if ($classroom->fees()->exists()) {
            return back()->with('error', 'لا يمكن حذف الصف لوجود رسوم مرتبطة به');
        }

        if ($classroom->sections()->exists()) {
            return back()->with('error', 'لا يمكن حذف الصف لوجود فصول مرتبطة به');
        }

        $classroom->delete();

        return back()->with('success', 'تم حذف الصف بنجاح');
    }

    /**
     * JSON list of a grade's classrooms (for dependent dropdowns).
     */
    public function byGrade(Grade $grade)
    {
        return $grade->classrooms()->orderBy('id')->get(['id', 'name']);
    }

    private function validated(Request $request, Classroom $classroom = null)
    {
        return $request->validate([
            'grade_id' => ['required', 'exists:grades,id'],
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('classrooms')->where('grade_id', $request->grade_id)->ignore($classroom),
            ],
        ]);
    }
}
