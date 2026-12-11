<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUserAccount;
use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    use ManagesUserAccount;

    public function index()
    {
        $teachers = Teacher::with(['user', 'sections.classroom'])->orderBy('id')->get();

        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.form', ['teacher' => new Teacher(), 'grades' => $this->gradesTree()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $user = $this->createAccount($data, User::ROLE_TEACHER);
            $teacher = $user->teacher()->create($data);
            $teacher->sections()->sync($data['sections'] ?? []);
        });

        return redirect()->route('teachers.index')->with('success', 'تمت إضافة المعلم بنجاح');
    }

    public function edit(Teacher $teacher)
    {
        $teacher->load('user', 'sections');

        return view('teachers.form', ['teacher' => $teacher, 'grades' => $this->gradesTree()]);
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $this->validated($request, $teacher);

        DB::transaction(function () use ($data, $teacher) {
            $this->updateAccount($teacher->user, $data);
            $teacher->update($data);
            $teacher->sections()->sync($data['sections'] ?? []);
        });

        return redirect()->route('teachers.index')->with('success', 'تم تعديل بيانات المعلم بنجاح');
    }

    public function destroy(Teacher $teacher)
    {
        // Deleting the account cascades to the profile and section assignments.
        $teacher->user->delete();

        return back()->with('success', 'تم حذف المعلم بنجاح');
    }

    private function gradesTree()
    {
        return Grade::with(['classrooms.sections' => function ($query) {
            $query->orderBy('name');
        }])->orderBy('id')->get();
    }

    private function validated(Request $request, Teacher $teacher = null)
    {
        return $request->validate($this->accountRules(optional($teacher)->user) + [
            'specialization' => ['required', 'string', 'max:100'],
            'gender' => ['required', Rule::in(array_keys(Teacher::GENDERS))],
            'phone' => ['nullable', 'string', 'max:20'],
            'joining_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:191'],
            'sections' => ['nullable', 'array'],
            'sections.*' => ['integer', 'exists:sections,id'],
        ]);
    }
}
