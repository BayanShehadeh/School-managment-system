@extends('layouts.master')

@php($editing = $teacher->exists)
@php($pageTitle = $editing ? 'تعديل بيانات المعلم' : 'إضافة معلم')
@php($assigned = old('sections', $teacher->sections->pluck('id')->all()))

@section('title')
    {{ $pageTitle }}
@stop

@section('page-header')
    @include('partials.page-header', ['title' => $pageTitle, 'parent' => 'المعلمون'])
@endsection

@section('content')
<form action="{{ $editing ? route('teachers.update', $teacher) : route('teachers.store') }}" method="POST">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="row">
        <div class="col-md-12 mb-30">
            <div class="card card-statistics">
                <div class="card-body">
                    <h5 class="card-title">بيانات الحساب</h5>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>الاسم الكامل <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required maxlength="100"
                                value="{{ old('name', optional($teacher->user)->name) }}">
                        </div>
                        <div class="form-group col-md-4">
                            <label>البريد الإلكتروني <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required maxlength="191"
                                value="{{ old('email', optional($teacher->user)->email) }}">
                        </div>
                        <div class="form-group col-md-4">
                            <label>كلمة المرور @unless ($editing)<span class="text-danger">*</span>@endunless</label>
                            <input type="password" name="password" class="form-control" minlength="8" autocomplete="new-password"
                                @unless ($editing) required @endunless
                                @if ($editing) placeholder="اتركها فارغة للإبقاء على الحالية" @endif>
                        </div>
                    </div>

                    <h5 class="card-title mt-3">البيانات الوظيفية</h5>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>التخصص <span class="text-danger">*</span></label>
                            <input type="text" name="specialization" class="form-control" required maxlength="100"
                                value="{{ old('specialization', $teacher->specialization) }}" placeholder="مثال: الرياضيات">
                        </div>
                        <div class="form-group col-md-4">
                            <label>الجنس <span class="text-danger">*</span></label>
                            <select name="gender" class="form-control" required>
                                <option value="" disabled @if (!old('gender', $teacher->gender)) selected @endif>اختر</option>
                                @foreach (\App\Models\Teacher::GENDERS as $value => $label)
                                    <option value="{{ $value }}" @if (old('gender', $teacher->gender) === $value) selected @endif>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>تاريخ التعيين</label>
                            <input type="date" name="joining_date" class="form-control"
                                value="{{ old('joining_date', optional($teacher->joining_date)->format('Y-m-d')) }}">
                        </div>
                        <div class="form-group col-md-4">
                            <label>رقم الهاتف</label>
                            <input type="text" name="phone" class="form-control" maxlength="20" dir="ltr"
                                value="{{ old('phone', $teacher->phone) }}">
                        </div>
                        <div class="form-group col-md-8">
                            <label>العنوان</label>
                            <input type="text" name="address" class="form-control" maxlength="191"
                                value="{{ old('address', $teacher->address) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-30">
            <div class="card card-statistics">
                <div class="card-body">
                    <h5 class="card-title">الفصول التي يدرّسها</h5>
                    @forelse ($grades as $grade)
                        @if ($grade->classrooms->pluck('sections')->flatten()->isNotEmpty())
                            <h6 class="mt-3 mb-2 text-primary">{{ $grade->name }}</h6>
                            <div class="form-row">
                                @foreach ($grade->classrooms as $classroom)
                                    @continue($classroom->sections->isEmpty())
                                    <div class="col-md-3 mb-2">
                                        <div class="border rounded p-2 h-100">
                                            <strong class="d-block mb-1">{{ $classroom->name }}</strong>
                                            @foreach ($classroom->sections as $section)
                                                <div class="custom-control custom-checkbox custom-control-inline">
                                                    <input type="checkbox" class="custom-control-input" id="section{{ $section->id }}"
                                                        name="sections[]" value="{{ $section->id }}"
                                                        @if (in_array($section->id, $assigned)) checked @endif>
                                                    <label class="custom-control-label" for="section{{ $section->id }}">
                                                        {{ $section->name }}
                                                        @unless ($section->status)<small class="text-muted">(غير نشط)</small>@endunless
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @empty
                        <p class="text-muted mb-0">لا توجد فصول بعد. يمكنك إضافة الفصول من <a href="{{ route('sections.index') }}">الفصول الدراسية</a> ثم تعيينها لاحقاً.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="mb-30">
        <button type="submit" class="btn btn-success">{{ $editing ? 'حفظ التعديلات' : 'حفظ' }}</button>
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">إلغاء</a>
    </div>
</form>
@endsection
