@extends('layouts.master')

@section('title')
    {{ $student->user->name }}
@stop

@section('page-header')
    @include('partials.page-header', ['title' => $student->user->name, 'parent' => 'الطلاب'])
@endsection

@section('content')
<div class="row">
    <div class="col-lg-6 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <h5 class="card-title">البيانات الشخصية</h5>
                <table class="table table-sm mb-3">
                    <tr><th>البريد الإلكتروني</th><td>{{ $student->user->email }}</td></tr>
                    <tr><th>الجنس</th><td>{{ $student->gender_name }}</td></tr>
                    <tr><th>تاريخ الميلاد</th><td>{{ $student->birth_date->format('Y-m-d') }} ({{ $student->age }} سنة)</td></tr>
                    <tr><th>رقم الهوية</th><td>{{ $student->national_id ?: '—' }}</td></tr>
                    <tr><th>العنوان</th><td>{{ $student->address ?: '—' }}</td></tr>
                    <tr><th>ولي الأمر</th><td><a href="{{ route('guardians.show', $student->guardian) }}">{{ $student->guardian->user->name }}</a> — <span dir="ltr">{{ $student->guardian->phone }}</span></td></tr>
                </table>
                <a href="{{ route('students.edit', $student) }}" class="btn btn-info btn-sm"><i class="fa fa-edit"></i> تعديل</a>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <h5 class="card-title">البيانات الدراسية</h5>
                @include('students.partials.class-info', ['student' => $student])
                @include('attendance.partials.student-summary', ['student' => $student])
            </div>
        </div>
    </div>
</div>
@endsection
