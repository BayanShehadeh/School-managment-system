@extends('layouts.master')

@php($editing = $student->exists)
@php($pageTitle = $editing ? 'تعديل بيانات الطالب' : 'إضافة طالب')

@section('title')
    {{ $pageTitle }}
@stop

@section('page-header')
    @include('partials.page-header', ['title' => $pageTitle, 'parent' => 'الطلاب'])
@endsection

@section('content')
@if ($guardians->isEmpty())
    <div class="alert alert-warning">
        يجب إضافة ولي أمر أولاً قبل تسجيل الطالب. <a href="{{ route('guardians.create') }}">إضافة ولي أمر</a>
    </div>
@endif

<form action="{{ $editing ? route('students.update', $student) : route('students.store') }}" method="POST">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="row">
        <div class="col-md-12 mb-30">
            <div class="card card-statistics">
                <div class="card-body">
                    <h5 class="card-title">بيانات الحساب</h5>
                    @include('partials.account-fields', ['user' => $student->user])

                    <h5 class="card-title mt-3">البيانات الشخصية</h5>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label>الجنس <span class="text-danger">*</span></label>
                            <select name="gender" class="form-control" required>
                                <option value="" disabled @if (!old('gender', $student->gender)) selected @endif>اختر</option>
                                @foreach (\App\Models\Student::GENDERS as $value => $label)
                                    <option value="{{ $value }}" @if (old('gender', $student->gender) === $value) selected @endif>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>تاريخ الميلاد <span class="text-danger">*</span></label>
                            <input type="date" name="birth_date" class="form-control" required max="{{ now()->subDay()->format('Y-m-d') }}"
                                value="{{ old('birth_date', optional($student->birth_date)->format('Y-m-d')) }}">
                        </div>
                        <div class="form-group col-md-4">
                            <label>رقم الهوية</label>
                            <input type="text" name="national_id" class="form-control" maxlength="30" dir="ltr"
                                value="{{ old('national_id', $student->national_id) }}">
                        </div>
                        <div class="form-group col-md-12">
                            <label>العنوان</label>
                            <input type="text" name="address" class="form-control" maxlength="191"
                                value="{{ old('address', $student->address) }}">
                        </div>
                    </div>

                    <h5 class="card-title mt-3">بيانات التسجيل</h5>
                    <div class="form-row">
                        <div class="form-group col-md-8">
                            <label>ولي الأمر <span class="text-danger">*</span></label>
                            <select name="guardian_id" class="form-control" required>
                                <option value="" disabled @if (!old('guardian_id', $student->guardian_id)) selected @endif>اختر ولي الأمر</option>
                                @foreach ($guardians as $guardian)
                                    <option value="{{ $guardian->id }}" @if (old('guardian_id', $student->guardian_id) == $guardian->id) selected @endif>
                                        {{ $guardian->user->name }} — {{ $guardian->phone }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>تاريخ الالتحاق</label>
                            <input type="date" name="admission_date" class="form-control"
                                value="{{ old('admission_date', optional($student->admission_date ?? ($editing ? null : now()))->format('Y-m-d')) }}">
                        </div>
                    </div>
                    <div class="form-row" data-cascade>
                        @include('students.partials.cascade-selects', [
                            'selected' => [
                                'grade_id' => old('grade_id', $student->grade_id),
                                'classroom_id' => old('classroom_id', $student->classroom_id),
                                'section_id' => old('section_id', $student->section_id),
                            ],
                            'required' => true,
                            'col' => 'form-group col-md-4 mb-0',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-30">
        <button type="submit" class="btn btn-success" @if ($guardians->isEmpty()) disabled @endif>{{ $editing ? 'حفظ التعديلات' : 'حفظ' }}</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">إلغاء</a>
    </div>
</form>
@endsection

@section('js')
    @include('students.partials.cascade-script')
@endsection
