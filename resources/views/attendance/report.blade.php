@extends('layouts.master')

@section('title')
    تقرير الحضور
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'تقرير الحضور الشهري', 'parent' => 'الحضور والغياب'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                @if ($sections->isEmpty())
                    <p class="text-muted mb-0">لا توجد فصول متاحة لك.</p>
                @else
                    <form method="GET" action="{{ route('attendance.report') }}" class="form-row align-items-end">
                        <div class="form-group col-md-5 mb-2">
                            <label>الفصل</label>
                            @include('attendance.partials.section-select')
                        </div>
                        <div class="form-group col-md-3 mb-2">
                            <label>الشهر</label>
                            <input type="month" name="month" class="form-control" value="{{ $month->format('Y-m') }}" required>
                        </div>
                        <div class="form-group col-md-4 mb-2">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-bar-chart"></i> عرض التقرير</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($section)
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                <h5 class="card-title">
                    {{ $section->grade->name }} — {{ $section->classroom->name }} — فصل {{ $section->name }}
                    <small class="text-muted">({{ $month->format('Y-m') }} · {{ $days->count() }} يوم مسجّل)</small>
                </h5>

                @if ($rows->isEmpty())
                    <p class="text-muted mb-0">لا يوجد طلاب مسجلون في هذا الفصل.</p>
                @else
                    <div class="table-responsive">
                        <table id="datatable" class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الطالب</th>
                                    @foreach (\App\Models\Attendance::STATUSES as $value => $label)
                                        <th class="text-{{ \App\Models\Attendance::COLORS[$value] }}">{{ $label }}</th>
                                    @endforeach
                                    <th>نسبة الحضور</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rows as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row['student']->user->name }}</td>
                                        @foreach (\App\Models\Attendance::STATUSES as $value => $label)
                                            <td>{{ $row['summary'][$value] }}</td>
                                        @endforeach
                                        <td>{{ $row['summary']['rate'] === null ? '—' : $row['summary']['rate'] . '%' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endsection
