@extends('layouts.master')

@section('title')
    حساب {{ $student->user->name }}
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'حساب الطالب: ' . $student->user->name, 'parent' => 'حسابات الطلاب'])
@endsection

@section('content')
@if (session('receipt'))
    <div class="alert alert-info">
        <a href="{{ route('finance.payments.show', session('receipt')) }}" target="_blank" class="alert-link"><i class="fa fa-print"></i> طباعة الإيصال</a>
    </div>
@endif

<div class="row">
    @include('partials.stat-card', ['label' => 'الرسوم', 'value' => number_format($student->total_fees, 2), 'icon' => 'fa-file-text-o', 'color' => 'primary', 'col' => 'col-md-4'])
    @include('partials.stat-card', ['label' => 'المدفوع', 'value' => number_format($student->total_paid, 2), 'icon' => 'fa-check-circle', 'color' => 'success', 'col' => 'col-md-4'])
    @include('partials.stat-card', ['label' => 'المتبقي', 'value' => number_format($student->balance, 2), 'icon' => 'fa-exclamation-circle', 'color' => $student->balance > 0 ? 'danger' : 'success', 'col' => 'col-md-4'])
</div>

<div class="row">
    <div class="col-lg-5 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <h5 class="card-title">تسجيل دفعة</h5>
                <p class="text-muted small">{{ $student->grade->name }} — {{ $student->classroom->name }} — فصل {{ $student->section->name }} · ولي الأمر: {{ $student->guardian->user->name }}</p>
                <form method="POST" action="{{ route('finance.payments.store', $student) }}">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>المبلغ ({{ config('app.currency') }}) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" required min="0.01" step="0.01" dir="ltr"
                                value="{{ old('amount', $student->balance > 0 ? $student->balance : '') }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label>تاريخ الدفع <span class="text-danger">*</span></label>
                            <input type="date" name="paid_at" class="form-control" required max="{{ today()->format('Y-m-d') }}"
                                value="{{ old('paid_at', today()->format('Y-m-d')) }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label>طريقة الدفع <span class="text-danger">*</span></label>
                            <select name="method" class="form-control" required>
                                @foreach ($methods as $value => $label)
                                    <option value="{{ $value }}" @if (old('method', 'cash') === $value) selected @endif>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>رقم المرجع</label>
                            <input type="text" name="reference" class="form-control" maxlength="100" value="{{ old('reference') }}" placeholder="رقم الشيك / الحوالة">
                        </div>
                        <div class="form-group col-md-12">
                            <label>ملاحظات</label>
                            <input type="text" name="notes" class="form-control" maxlength="191" value="{{ old('notes') }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> حفظ الدفعة</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-30">
        <div class="card card-statistics mb-30">
            <div class="card-body">
                <h5 class="card-title">الرسوم المستحقة</h5>
                @if ($student->charges->isEmpty())
                    <p class="text-muted mb-0">لا توجد رسوم مسجّلة على الطالب.</p>
                @else
                    <table class="table table-sm table-bordered mb-0">
                        <thead><tr><th>الرسم</th><th>النوع</th><th>العام</th><th>المبلغ</th></tr></thead>
                        <tbody>
                            @foreach ($student->charges as $charge)
                                <tr>
                                    <td>{{ $charge->fee->name }}</td>
                                    <td>{{ $charge->fee->type_name }}</td>
                                    <td>{{ $charge->fee->academic_year }}</td>
                                    <td class="text-nowrap">@money($charge->amount)</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <div class="card card-statistics">
            <div class="card-body">
                <h5 class="card-title">المدفوعات</h5>
                @if ($student->payments->isEmpty())
                    <p class="text-muted mb-0">لا توجد مدفوعات.</p>
                @else
                    <table class="table table-sm table-bordered mb-0">
                        <thead><tr><th>الإيصال</th><th>التاريخ</th><th>المبلغ</th><th>الطريقة</th><th>المستلم</th><th></th></tr></thead>
                        <tbody>
                            @foreach ($student->payments->sortByDesc('paid_at') as $payment)
                                <tr>
                                    <td>{{ $payment->receipt_no }}</td>
                                    <td>{{ $payment->paid_at->format('Y-m-d') }}</td>
                                    <td class="text-nowrap">@money($payment->amount)</td>
                                    <td>{{ $payment->method_name }}</td>
                                    <td>{{ optional($payment->receiver)->name }}</td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('finance.payments.show', $payment) }}" target="_blank" class="btn btn-sm btn-light" title="طباعة"><i class="fa fa-print"></i></a>
                                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deletePayment{{ $payment->id }}" title="حذف"><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>

@foreach ($student->payments as $payment)
    @include('partials.delete-modal', [
        'id' => 'deletePayment' . $payment->id,
        'action' => route('finance.payments.destroy', $payment),
        'message' => 'هل أنت متأكد من حذف الدفعة ' . $payment->receipt_no . ' بمبلغ ' . number_format($payment->amount, 2) . '؟',
    ])
@endforeach
@endsection
