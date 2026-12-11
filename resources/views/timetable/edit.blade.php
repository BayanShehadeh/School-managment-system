@extends('layouts.master')

@section('title')
    الجدول الدراسي
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'إعداد الجدول الدراسي', 'parent' => 'الهيكل الأكاديمي'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                <form method="GET" class="form-row align-items-end">
                    <div class="form-group col-md-5 mb-0">
                        <label>الفصل</label>
                        @include('attendance.partials.section-select')
                    </div>
                    <div class="form-group col-md-3 mb-0">
                        <button type="submit" class="btn btn-primary">عرض الجدول</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if ($section)
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                <h5 class="card-title">{{ $section->grade->name }} — {{ $section->classroom->name }} — فصل {{ $section->name }}</h5>
                @if ($teachers->isEmpty())
                    <p class="text-warning small">لا يوجد معلمون معيّنون لهذا الفصل؛ عيّنهم من صفحة المعلمين ليظهروا هنا.</p>
                @endif
                <form method="POST" action="{{ route('timetable.update', $section) }}">
                    @csrf
                    @method('PUT')
                    <div class="table-responsive">
                        <table class="table table-bordered mb-3">
                            <thead>
                                <tr>
                                    <th>اليوم</th>
                                    @foreach (\App\Models\TimetableEntry::periods() as $period)
                                        <th class="text-center">الحصة {{ $period }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (\App\Models\TimetableEntry::DAYS as $day => $dayName)
                                    <tr>
                                        <th>{{ $dayName }}</th>
                                        @foreach (\App\Models\TimetableEntry::periods() as $period)
                                            @php($entry = $grid->get("$day-$period"))
                                            <td style="min-width:130px">
                                                <input type="text" name="slots[{{ $day }}][{{ $period }}][subject]" class="form-control form-control-sm mb-1"
                                                    maxlength="100" placeholder="المادة"
                                                    value="{{ old("slots.$day.$period.subject", optional($entry)->subject) }}">
                                                <select name="slots[{{ $day }}][{{ $period }}][teacher_id]" class="form-control form-control-sm">
                                                    <option value="">— المعلم —</option>
                                                    @foreach ($teachers as $teacher)
                                                        <option value="{{ $teacher->id }}" @if (old("slots.$day.$period.teacher_id", optional($entry)->teacher_id) == $teacher->id) selected @endif>{{ $teacher->user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> حفظ الجدول</button>
                    <small class="text-muted mr-2">اترك المادة فارغة لإلغاء الحصة.</small>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
