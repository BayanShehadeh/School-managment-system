@extends('layouts.master')

@php($editing = $fee->exists)
@php($pageTitle = $editing ? 'تعديل الرسم' : 'إضافة رسم')
@php($selectedGrade = old('grade_id', $fee->grade_id))
@php($selectedClassroom = old('classroom_id', $fee->classroom_id))

@section('title')
    {{ $pageTitle }}
@stop

@section('page-header')
    @include('partials.page-header', ['title' => $pageTitle, 'parent' => 'الرسوم الدراسية'])
@endsection

@section('content')
<form action="{{ $editing ? route('finance.fees.update', $fee) : route('finance.fees.store') }}" method="POST">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="row">
        <div class="col-md-12 mb-30">
            <div class="card card-statistics">
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>اسم الرسم <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required maxlength="191"
                                value="{{ old('name', $fee->name) }}" placeholder="مثال: القسط الأول">
                        </div>
                        <div class="form-group col-md-3">
                            <label>النوع <span class="text-danger">*</span></label>
                            <select name="type" class="form-control" required>
                                @foreach (\App\Models\Fee::TYPES as $value => $label)
                                    <option value="{{ $value }}" @if (old('type', $fee->type) === $value) selected @endif>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label>العام الدراسي <span class="text-danger">*</span></label>
                            <input type="text" name="academic_year" class="form-control" required pattern="\d{4}-\d{4}" dir="ltr"
                                value="{{ old('academic_year', $fee->academic_year) }}" placeholder="2025-2026">
                        </div>
                        <div class="form-group col-md-4">
                            <label>المرحلة <span class="text-danger">*</span></label>
                            <select name="grade_id" id="feeGrade" class="form-control" required>
                                <option value="" disabled @unless ($selectedGrade) selected @endunless>اختر المرحلة</option>
                                @foreach ($grades as $grade)
                                    <option value="{{ $grade->id }}" @if ($selectedGrade == $grade->id) selected @endif>{{ $grade->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>الصف</label>
                            <select name="classroom_id" id="feeClassroom" class="form-control">
                                <option value="">كل صفوف المرحلة</option>
                                @foreach (optional($grades->firstWhere('id', $selectedGrade))->classrooms ?? [] as $classroom)
                                    <option value="{{ $classroom->id }}" @if ($selectedClassroom == $classroom->id) selected @endif>{{ $classroom->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>المبلغ ({{ config('app.currency') }}) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" required min="0.01" step="0.01" dir="ltr"
                                value="{{ old('amount', $fee->amount) }}">
                            @if ($editing)
                                <small class="text-muted">تعديل المبلغ يحدّثه لكل الطلاب المسجّل عليهم هذا الرسم.</small>
                            @endif
                        </div>
                        <div class="form-group col-md-12 mb-0">
                            <label>ملاحظات</label>
                            <textarea name="notes" class="form-control" rows="2" maxlength="1000">{{ old('notes', $fee->notes) }}</textarea>
                        </div>
                    </div>
                    @unless ($editing)
                        <p class="text-muted small mt-3 mb-0">عند الحفظ يُسجَّل الرسم تلقائياً على كل طلاب المرحلة (أو الصف المحدد). والطلاب الجدد يُسجَّل عليهم رسوم العام الحالي عند تسجيلهم.</p>
                    @endunless
                </div>
            </div>
        </div>
    </div>

    <div class="mb-30">
        <button type="submit" class="btn btn-success">{{ $editing ? 'حفظ التعديلات' : 'حفظ' }}</button>
        <a href="{{ route('finance.fees.index') }}" class="btn btn-secondary">إلغاء</a>
    </div>
</form>
@endsection

@section('js')
@php($classroomsByGrade = $grades->mapWithKeys(function ($g) {
        return [$g->id => $g->classrooms->map->only('id', 'name')->values()];
    }))
<script>
    (function () {
        var classrooms = @json($classroomsByGrade);
        $('#feeGrade').on('change', function () {
            var $select = $('#feeClassroom').empty().append($('<option value="">').text('كل صفوف المرحلة'));
            $.each(classrooms[$(this).val()] || [], function (i, c) {
                $select.append($('<option>').val(c.id).text(c.name));
            });
        });
    })();
</script>
@endsection
