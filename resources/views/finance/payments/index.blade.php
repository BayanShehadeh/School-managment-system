@extends('layouts.master')

@section('title')
    المدفوعات
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'المدفوعات', 'parent' => 'المالية'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <form method="GET" class="form-row align-items-end mb-3">
                    <div class="form-group col-md-3 mb-2">
                        <label>من</label>
                        <input type="date" name="from" class="form-control" value="{{ $from->format('Y-m-d') }}">
                    </div>
                    <div class="form-group col-md-3 mb-2">
                        <label>إلى</label>
                        <input type="date" name="to" class="form-control" value="{{ $to->format('Y-m-d') }}">
                    </div>
                    <div class="form-group col-md-3 mb-2">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> عرض</button>
                    </div>
                    <div class="col-md-3 mb-2 text-left">
                        <h5 class="mb-0">المجموع: <span class="text-success">@money($payments->sum('amount'))</span></h5>
                        <small class="text-muted">{{ $payments->count() }} دفعة</small>
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-bordered p-0">
                        <thead>
                            <tr>
                                <th>الإيصال</th>
                                <th>التاريخ</th>
                                <th>الطالب</th>
                                <th>الصف</th>
                                <th>المبلغ</th>
                                <th>الطريقة</th>
                                <th>المستلم</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr>
                                    <td>{{ $payment->receipt_no }}</td>
                                    <td>{{ $payment->paid_at->format('Y-m-d') }}</td>
                                    <td><a href="{{ route('finance.accounts.show', $payment->student) }}">{{ $payment->student->user->name }}</a></td>
                                    <td>{{ $payment->student->classroom->name }}</td>
                                    <td class="text-nowrap">@money($payment->amount)</td>
                                    <td>{{ $payment->method_name }}</td>
                                    <td>{{ optional($payment->receiver)->name }}</td>
                                    <td><a href="{{ route('finance.payments.show', $payment) }}" target="_blank" class="btn btn-sm btn-light" title="طباعة"><i class="fa fa-print"></i></a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
