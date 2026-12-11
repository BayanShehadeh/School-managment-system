<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;

/**
 * Student fee accounts: what each student owes and has paid.
 */
class AccountController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only('grade_id', 'classroom_id', 'section_id', 'status');

        $students = Student::withBalance()
            ->with('user', 'grade', 'classroom', 'section', 'guardian.user')
            ->when($filters['grade_id'] ?? null, function ($q, $id) { $q->where('grade_id', $id); })
            ->when($filters['classroom_id'] ?? null, function ($q, $id) { $q->where('classroom_id', $id); })
            ->when($filters['section_id'] ?? null, function ($q, $id) { $q->where('section_id', $id); })
            ->orderBy('grade_id')->orderBy('classroom_id')->orderBy('section_id')
            ->get();

        if (($filters['status'] ?? null) === 'due') {
            $students = $students->filter(function ($s) { return $s->balance > 0; })->values();
        } elseif (($filters['status'] ?? null) === 'paid') {
            $students = $students->filter(function ($s) { return $s->balance <= 0; })->values();
        }

        $totals = [
            'fees' => $students->sum('total_fees'),
            'paid' => $students->sum('total_paid'),
            'balance' => $students->sum('balance'),
        ];

        $grades = Grade::with('classrooms.sections')->orderBy('id')->get();

        return view('finance.accounts.index', compact('students', 'totals', 'grades', 'filters'));
    }

    public function show(Student $student)
    {
        $student = Student::withBalance()
            ->with('user', 'grade', 'classroom', 'section', 'guardian.user', 'charges.fee', 'payments.receiver')
            ->findOrFail($student->id);

        return view('finance.accounts.show', [
            'student' => $student,
            'methods' => Payment::METHODS,
        ]);
    }
}
