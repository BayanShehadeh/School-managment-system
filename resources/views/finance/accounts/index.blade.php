@extends('layouts.master')

@section('title')
    حسابات الطلاب
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'حسابات الطلاب', 'parent' => 'المالية'])
@endsection

@section('content')
<div class="row">
    @include('partials.stat-card', ['label' => 'إجمالي الرسوم', 'value' => number_format($totals['fees'], 2), 'icon' => 'fa-file-text-o', 'color' => 'primary', 'col' => 'col-md-4'])
    @include('partials.stat-card', ['label' => 'المدفوع', 'value' => number_format($totals['paid'], 2), 'icon' => 'fa-check-circle', 'color' => 'success', 'col' => 'col-md-4'])
    @include('partials.stat-card', ['label' => 'المتبقي', 'value' => number_format($totals['balance'], 2), 'icon' => 'fa-exclamation-circle', 'color' => 'danger', 'col' => 'col-md-4'])
</div>

<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <form method="GET" class="form-row mb-3" data-cascade>
                    @include('students.partials.cascade-selects', ['selected' => $filters, 'required' => false, 'col' => 'col-md-2 mb-2'])
                    <div class="col-md-2 mb-2">
                        <select name="status" class="form-control">
                            <option value="">كل الحالات</option>
                            <option value="due" @if (($filters['status'] ?? '') === 'due') selected @endif>عليه مبلغ متبقٍ</option>
                            <option value="paid" @if (($filters['status'] ?? '') === 'paid') selected @endif>مسدّد بالكامل</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-2">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> تصفية</button>
                        @if (array_filter($filters))
                            <a href="{{ route('finance.accounts.index') }}" class="btn btn-light">إلغاء التصفية</a>
                        @endif
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-bordered p-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الطالب</th>
                                <th>الصف / الفصل</th>
                                <th>ولي الأمر</th>
                                <th>الرسوم</th>
                                <th>المدفوع</th>
                                <th>المتبقي</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->user->name }}</td>
                                    <td>{{ $student->classroom->name }} / {{ $student->section->name }}</td>
                                    <td>{{ $student->guardian->user->name }} <small dir="ltr">{{ $student->guardian->phone }}</small></td>
                                    <td class="text-nowrap">@money($student->total_fees)</td>
                                    <td class="text-nowrap">@money($student->total_paid)</td>
                                    <td class="text-nowrap {{ $student->balance > 0 ? 'text-danger' : 'text-success' }}">@money($student->balance)</td>
                                    <td><a href="{{ route('finance.accounts.show', $student) }}" class="btn btn-sm btn-primary"><i class="fa fa-money"></i> الحساب</a></td>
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

@section('js')
    @include('students.partials.cascade-script')
@endsection
