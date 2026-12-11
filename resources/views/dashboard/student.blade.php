@extends('layouts.master')

@section('title')
    لوحة التحكم
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'لوحة التحكم'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                <h4 class="mb-1">مرحباً، {{ auth()->user()->name }}</h4>
                @if ($student)
                    <p class="text-muted mb-0">{{ $student->classroom->name }} — فصل {{ $student->section->name }}</p>
                @else
                    <p class="text-danger mb-0">لم يتم تسجيل ملف طالب لحسابك بعد. يرجى مراجعة إدارة المدرسة.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($student)
    <div class="row">
        <div class="col-lg-6 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">
                    <h5 class="card-title">بياناتي الدراسية</h5>
                    @include('students.partials.class-info', ['student' => $student])
                    @include('attendance.partials.student-summary', ['student' => $student])
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">
                    <h5 class="card-title">ولي الأمر</h5>
                    <table class="table table-sm mb-0">
                        <tr><th>الاسم</th><td>{{ $student->guardian->user->name }}</td></tr>
                        <tr><th>الهاتف</th><td dir="ltr" class="text-right">{{ $student->guardian->phone }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
