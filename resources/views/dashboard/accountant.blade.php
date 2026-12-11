@extends('layouts.master')

@section('title')
    لوحة التحكم
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'لوحة التحكم'])
@endsection

@section('content')
<div class="row">
    @include('partials.stat-card', ['label' => 'إجمالي الرسوم', 'value' => number_format($totals['fees'], 2), 'icon' => 'fa-file-text-o', 'color' => 'primary', 'route' => 'finance.fees.index'])
    @include('partials.stat-card', ['label' => 'المحصّل', 'value' => number_format($totals['paid'], 2), 'icon' => 'fa-check-circle', 'color' => 'success', 'route' => 'finance.payments.index'])
    @include('partials.stat-card', ['label' => 'المتبقي (' . $dueCount . ' طالب)', 'value' => number_format($totals['balance'], 2), 'icon' => 'fa-exclamation-circle', 'color' => 'danger', 'route' => 'finance.accounts.index'])
    @include('partials.stat-card', ['label' => 'مقبوضات اليوم', 'value' => number_format($totals['today'], 2), 'icon' => 'fa-money', 'color' => 'warning'])
</div>

<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">آخر المدفوعات</h5>
                    <a href="{{ route('finance.accounts.index', ['status' => 'due']) }}" class="btn btn-sm btn-outline-danger">الطلاب المتأخرون بالدفع</a>
                </div>
                @if ($recent->isEmpty())
                    <p class="text-muted mb-0">لا توجد مدفوعات بعد.</p>
                @else
                    <table class="table table-sm table-bordered mb-0">
                        <thead><tr><th>الإيصال</th><th>التاريخ</th><th>الطالب</th><th>المبلغ</th></tr></thead>
                        <tbody>
                            @foreach ($recent as $payment)
                                <tr>
                                    <td><a href="{{ route('finance.payments.show', $payment) }}" target="_blank">{{ $payment->receipt_no }}</a></td>
                                    <td>{{ $payment->paid_at->format('Y-m-d') }}</td>
                                    <td><a href="{{ route('finance.accounts.show', $payment->student) }}">{{ $payment->student->user->name }}</a></td>
                                    <td>@money($payment->amount)</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
