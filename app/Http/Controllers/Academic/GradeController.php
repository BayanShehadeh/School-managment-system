<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::withCount(['classrooms', 'sections'])->orderBy('id')->get();

        return view('academic.grades.index', compact('grades'));
    }

    public function store(Request $request)
    {
        Grade::create($this->validated($request));

        return back()->with('success', 'تمت إضافة المرحلة بنجاح');
    }

    public function update(Request $request, Grade $grade)
    {
        $grade->update($this->validated($request, $grade));

        return back()->with('success', 'تم تعديل المرحلة بنجاح');
    }

    public function destroy(Grade $grade)
    {
        if ($grade->fees()->exists()) {
            return back()->with('error', 'لا يمكن حذف المرحلة لوجود رسوم مرتبطة بها');
        }

        if ($grade->classrooms()->exists()) {
            return back()->with('error', 'لا يمكن حذف المرحلة لوجود صفوف مرتبطة بها');
        }

        $grade->delete();

        return back()->with('success', 'تم حذف المرحلة بنجاح');
    }

    private function validated(Request $request, Grade $grade = null)
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('grades')->ignore($grade)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
