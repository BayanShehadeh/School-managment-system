<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $from = $this->date($request->query('from')) ?: today()->startOfMonth();
        $to = $this->date($request->query('to')) ?: today();

        $payments = Payment::with('student.user', 'student.classroom', 'receiver')
            ->whereBetween('paid_at', [$from->toDateString(), $to->toDateString()])
            ->orderByDesc('paid_at')->orderByDesc('id')
            ->get();

        return view('finance.payments.index', compact('payments', 'from', 'to'));
    }

    public function store(Request $request, Student $student)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:99999999'],
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
            'method' => ['required', Rule::in(array_keys(Payment::METHODS))],
            'reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:191'],
        ]);

        $payment = $student->payments()->create($data + ['received_by' => $request->user()->id]);

        return redirect()->route('finance.accounts.show', $student)
            ->with('success', 'تم تسجيل الدفعة بنجاح — رقم الإيصال ' . $payment->receipt_no)
            ->with('receipt', $payment->id);
    }

    /**
     * Printable receipt.
     */
    public function show(Payment $payment)
    {
        $payment->load('student.user', 'student.grade', 'student.classroom', 'student.section', 'student.guardian.user', 'receiver');
        $balance = Student::withBalance()->find($payment->student_id)->balance;

        return view('finance.payments.receipt', compact('payment', 'balance'));
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return back()->with('success', 'تم حذف الدفعة ' . $payment->receipt_no);
    }

    private function date($value)
    {
        try {
            return $value ? Carbon::createFromFormat('Y-m-d', $value)->startOfDay() : null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
