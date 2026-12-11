<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUserAccount;
use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    use ManagesUserAccount;

    public function index(Request $request)
    {
        $filters = $request->only('grade_id', 'classroom_id', 'section_id');

        $students = Student::with('user', 'guardian.user', 'grade', 'classroom', 'section')
            ->when($filters['grade_id'] ?? null, function ($q, $id) { $q->where('grade_id', $id); })
            ->when($filters['classroom_id'] ?? null, function ($q, $id) { $q->where('classroom_id', $id); })
            ->when($filters['section_id'] ?? null, function ($q, $id) { $q->where('section_id', $id); })
            ->orderBy('grade_id')->orderBy('classroom_id')->orderBy('section_id')->orderBy('id')
            ->get();

        return view('students.index', ['students' => $students, 'grades' => $this->gradesTree(), 'filters' => $filters]);
    }

    public function create(Request $request)
    {
        // ?guardian_id= preselects the parent when coming from a guardian's page
        $student = new Student(['guardian_id' => $request->query('guardian_id')]);

        return view('students.form', $this->formData($student));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $this->createAccount($data, User::ROLE_STUDENT)->student()->create($data)->applyMatchingFees();
        });

        return redirect()->route('students.index')->with('success', 'تمت إضافة الطالب بنجاح');
    }

    public function show(Student $student)
    {
        $student->load(['user', 'guardian.user', 'grade', 'classroom', 'section.teachers.user', 'attendances' => function ($q) {
            $q->where('date', '>=', today()->startOfMonth()->toDateString());
        }]);

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.form', $this->formData($student));
    }

    public function update(Request $request, Student $student)
    {
        $data = $this->validated($request, $student);

        DB::transaction(function () use ($data, $student) {
            $this->updateAccount($student->user, $data);
            $student->update($data);
            $student->applyMatchingFees();
        });

        return redirect()->route('students.index')->with('success', 'تم تعديل بيانات الطالب بنجاح');
    }

    public function destroy(Student $student)
    {
        $student->user->delete();

        return back()->with('success', 'تم حذف الطالب بنجاح');
    }

    private function formData(Student $student)
    {
        return [
            'student' => $student,
            'grades' => $this->gradesTree(),
            'guardians' => Guardian::with('user')->get()->sortBy('user.name'),
        ];
    }

    /**
     * Grades with classrooms and sections, for the dependent dropdowns.
     */
    private function gradesTree()
    {
        return Grade::with(['classrooms' => function ($q) {
            $q->orderBy('id');
        }, 'classrooms.sections' => function ($q) {
            $q->orderBy('name');
        }])->orderBy('id')->get();
    }

    private function validated(Request $request, Student $student = null)
    {
        return $request->validate($this->accountRules(optional($student)->user) + [
            'guardian_id' => ['required', 'exists:guardians,id'],
            'grade_id' => ['required', 'exists:grades,id'],
            'classroom_id' => ['required', Rule::exists('classrooms', 'id')->where('grade_id', $request->grade_id)],
            'section_id' => ['required', Rule::exists('sections', 'id')->where('classroom_id', $request->classroom_id)],
            'gender' => ['required', Rule::in(array_keys(Student::GENDERS))],
            'birth_date' => ['required', 'date', 'before:today'],
            'national_id' => ['nullable', 'string', 'max:30', Rule::unique('students')->ignore($student)],
            'admission_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:191'],
        ]);
    }
}
