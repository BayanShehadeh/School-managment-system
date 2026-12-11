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
                @unless ($guardian)
                    <p class="text-danger mb-0">لم يتم إنشاء ملف ولي أمر لحسابك بعد. يرجى مراجعة إدارة المدرسة.</p>
                @else
                    <p class="text-muted mb-0">عدد الأبناء المسجلين: {{ $children->count() }}</p>
                @endunless
            </div>
        </div>
    </div>
</div>

<div class="row">
    @forelse ($children as $student)
        <div class="col-lg-6 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $student->user->name }}</h5>
                    @include('students.partials.class-info', ['student' => $student])
                    @include('attendance.partials.student-summary', ['student' => $student])
                    <h6 class="mt-3 mb-1">الرسوم المدرسية</h6>
                    <p class="mb-0">الرسوم: @money($student->total_fees) · المدفوع: @money($student->total_paid) · <strong class="{{ $student->balance > 0 ? 'text-danger' : 'text-success' }}">المتبقي: @money($student->balance)</strong></p>
                </div>
            </div>
        </div>
    @empty
        @if ($guardian)
            <div class="col-md-12 mb-30">
                <div class="card card-statistics"><div class="card-body text-muted">لا يوجد أبناء مسجلون باسمك بعد.</div></div>
            </div>
        @endif
    @endforelse
</div>
@endsection
