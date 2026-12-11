@extends('layouts.master')

@section('title')
    الرسوم الدراسية
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'الرسوم الدراسية', 'parent' => 'المالية'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center mb-3">
                    <a href="{{ route('finance.fees.create') }}" class="btn btn-success ml-3 mb-2"><i class="fa fa-plus"></i> إضافة رسم</a>
                    <form method="GET" class="form-inline mb-2">
                        <label class="ml-2">العام الدراسي</label>
                        <select name="year" class="form-control" onchange="this.form.submit()">
                            @foreach ($years->push($year)->unique()->sortDesc() as $y)
                                <option value="{{ $y }}" @if ($y === $year) selected @endif>{{ $y }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-bordered p-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم الرسم</th>
                                <th>النوع</th>
                                <th>المستهدفون</th>
                                <th>المبلغ</th>
                                <th>عدد الطلاب</th>
                                <th>الإجمالي</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fees as $fee)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $fee->name }}</td>
                                    <td>{{ $fee->type_name }}</td>
                                    <td>{{ $fee->target_name }}</td>
                                    <td class="text-nowrap">@money($fee->amount)</td>
                                    <td>{{ $fee->charges_count }}</td>
                                    <td class="text-nowrap">@money($fee->amount * $fee->charges_count)</td>
                                    <td class="text-nowrap">
                                        <form method="POST" action="{{ route('finance.fees.apply', $fee) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success btn-sm" title="تطبيق على الطلاب الجدد"><i class="fa fa-refresh"></i></button>
                                        </form>
                                        <a href="{{ route('finance.fees.edit', $fee) }}" class="btn btn-info btn-sm" title="تعديل"><i class="fa fa-edit"></i></a>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#deleteFee{{ $fee->id }}" title="حذف"><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="text-muted small mt-2 mb-0"><i class="fa fa-refresh"></i> يطبّق الرسم على الطلاب الذين انضموا للمرحلة أو الصف بعد إنشائه.</p>
            </div>
        </div>
    </div>
</div>

@foreach ($fees as $fee)
    @include('partials.delete-modal', [
        'id' => 'deleteFee' . $fee->id,
        'action' => route('finance.fees.destroy', $fee),
        'message' => 'هل أنت متأكد من حذف الرسم: ' . $fee->name . '؟ سيُلغى من حسابات ' . $fee->charges_count . ' طالب (المدفوعات المسجّلة لا تُحذف).',
    ])
@endforeach
@endsection
