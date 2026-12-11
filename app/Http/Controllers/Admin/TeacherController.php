<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Teacher;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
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
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => User::ROLE_TEACHER,
            ]);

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
            $account = ['name' => $data['name'], 'email' => $data['email']];
            if (!empty($data['password'])) {
                $account['password'] = $data['password'];
            }

            $teacher->user->update($account);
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
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:191', Rule::unique('users')->ignore(optional($teacher)->user_id)],
            'password' => [$teacher ? 'nullable' : 'required', 'string', 'min:8'],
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
