@extends('layouts.master')

@section('title')
    تسجيل الحضور
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'تسجيل الحضور', 'parent' => 'الحضور والغياب'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                @if ($sections->isEmpty())
                    <p class="text-muted mb-0">لا توجد فصول متاحة لك لتسجيل الحضور.</p>
                @else
                    <form method="GET" action="{{ route('attendance.index') }}" class="form-row align-items-end">
                        <div class="form-group col-md-5 mb-2">
                            <label>الفصل</label>
                            @include('attendance.partials.section-select')
                        </div>
                        <div class="form-group col-md-3 mb-2">
                            <label>التاريخ</label>
                            <input type="date" name="date" class="form-control" value="{{ $date->format('Y-m-d') }}"
                                max="{{ today()->format('Y-m-d') }}" required>
                        </div>
                        <div class="form-group col-md-4 mb-2">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-list"></i> عرض الطلاب</button>
                            @if ($section)
                                <a href="{{ route('attendance.report', ['section_id' => $section->id, 'month' => $date->format('Y-m')]) }}"
                                    class="btn btn-light"><i class="fa fa-bar-chart"></i> تقرير الشهر</a>
                            @endif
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
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-2">
                        {{ $section->grade->name }} — {{ $section->classroom->name }} — فصل {{ $section->name }}
                        <small class="text-muted">({{ $date->format('Y-m-d') }})</small>
                    </h5>
                    @if ($records->isNotEmpty())
                        <span class="badge badge-info mb-2">تم تسجيل الحضور لهذا اليوم مسبقاً — الحفظ سيحدّث السجل</span>
                    @endif
                </div>

                @if ($students->isEmpty())
                    <p class="text-muted mb-0">لا يوجد طلاب مسجلون في هذا الفصل.</p>
                @else
                    <form method="POST" action="{{ route('attendance.store') }}">
                        @csrf
                        <input type="hidden" name="section_id" value="{{ $section->id }}">
                        <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">

                        <div class="mb-3">
                            @foreach (\App\Models\Attendance::STATUSES as $value => $label)
                                <button type="button" class="btn btn-sm btn-outline-{{ \App\Models\Attendance::COLORS[$value] }} js-mark-all" data-status="{{ $value }}">
                                    الكل {{ $label }}
                                </button>
                            @endforeach
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped mb-3">
                                <thead>
                                    <tr>
                                        <th style="width:50px">#</th>
                                        <th>الطالب</th>
                                        <th>الحالة</th>
                                        <th>ملاحظة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($students as $student)
                                        @php($current = old("attendance.{$student->id}.status", optional($records->get($student->id))->status ?? 'present'))
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $student->user->name }}</td>
                                            <td class="text-nowrap">
                                                @foreach (\App\Models\Attendance::STATUSES as $value => $label)
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio" class="custom-control-input js-status" data-status="{{ $value }}"
                                                            id="st{{ $student->id }}{{ $value }}" name="attendance[{{ $student->id }}][status]"
                                                            value="{{ $value }}" @if ($current === $value) checked @endif>
                                                        <label class="custom-control-label text-{{ \App\Models\Attendance::COLORS[$value] }}"
                                                            for="st{{ $student->id }}{{ $value }}">{{ $label }}</label>
                                                    </div>
                                                @endforeach
                                            </td>
                                            <td>
                                                <input type="text" name="attendance[{{ $student->id }}][note]" class="form-control form-control-sm" maxlength="191"
                                                    value="{{ old("attendance.{$student->id}.note", optional($records->get($student->id))->note) }}">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> حفظ الحضور</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('js')
<script>
    $(document).on('click', '.js-mark-all', function () {
        $('.js-status[data-status="' + $(this).data('status') + '"]').prop('checked', true);
    });
</script>
@endsection
