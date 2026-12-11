<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FeeController extends Controller
{
    public function index(Request $request)
    {
        $years = Fee::distinct()->orderByDesc('academic_year')->pluck('academic_year');
        $year = $request->query('year', Fee::currentAcademicYear());

        $fees = Fee::with('grade', 'classroom')
            ->withCount('charges')
            ->where('academic_year', $year)
            ->orderBy('grade_id')->orderBy('classroom_id')->orderBy('id')
            ->get();

        return view('finance.fees.index', compact('fees', 'years', 'year'));
    }

    public function create()
    {
        $fee = new Fee(['academic_year' => Fee::currentAcademicYear(), 'type' => 'tuition']);

        return view('finance.fees.form', ['fee' => $fee, 'grades' => $this->grades()]);
    }

    public function store(Request $request)
    {
        $fee = DB::transaction(function () use ($request) {
            $fee = Fee::create($this->validated($request));
            $fee->applyToStudents();

            return $fee;
        });

        return redirect()->route('finance.fees.index', ['year' => $fee->academic_year])
            ->with('success', 'تمت إضافة الرسم وتطبيقه على ' . $fee->charges()->count() . ' طالب');
    }

    public function edit(Fee $fee)
    {
        return view('finance.fees.form', ['fee' => $fee, 'grades' => $this->grades()]);
    }

    public function update(Request $request, Fee $fee)
    {
        $data = $this->validated($request);

        $targetChanged = $data['grade_id'] != $fee->grade_id || ($data['classroom_id'] ?? null) != $fee->classroom_id;
        if ($targetChanged && $fee->charges()->exists()) {
            return back()->withInput()->with('error', 'لا يمكن تغيير المرحلة أو الصف لرسم تم تطبيقه على طلاب. احذفه وأنشئ رسماً جديداً.');
        }

        DB::transaction(function () use ($fee, $data) {
            $fee->update($data);
            // keep every student's charge in step with the fee amount
            $fee->charges()->update(['amount' => $fee->amount]);
        });

        return redirect()->route('finance.fees.index', ['year' => $fee->academic_year])->with('success', 'تم تعديل الرسم بنجاح');
    }

    public function destroy(Fee $fee)
    {
        $fee->delete();

        return back()->with('success', 'تم حذف الرسم وإلغاؤه من حسابات الطلاب');
    }

    /**
     * Charge the fee to students who joined the grade/classroom after it was created.
     */
    public function apply(Fee $fee)
    {
        $added = $fee->applyToStudents();

        return back()->with('success', $added ? "تم تطبيق الرسم على {$added} طالب جديد" : 'جميع الطلاب المستهدفين مسجّل عليهم هذا الرسم مسبقاً');
    }

    private function grades()
    {
        return Grade::with(['classrooms' => function ($q) {
            $q->orderBy('id');
        }])->orderBy('id')->get();
    }

    private function validated(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'type' => ['required', Rule::in(array_keys(Fee::TYPES))],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:99999999'],
            'grade_id' => ['required', 'exists:grades,id'],
            'classroom_id' => ['nullable', Rule::exists('classrooms', 'id')->where('grade_id', $request->grade_id)],
            'academic_year' => ['required', 'regex:/^\d{4}-\d{4}$/'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $data['classroom_id'] = $data['classroom_id'] ?? null;

        return $data;
    }
}
