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
                @if ($teacher)
                    <p class="text-muted mb-0">التخصص: {{ $teacher->specialization }}</p>
                @else
                    <p class="text-danger mb-0">لم يتم إنشاء ملف معلم لحسابك بعد. يرجى مراجعة إدارة المدرسة.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    @include('partials.stat-card', ['label' => 'فصولي', 'value' => $sections->count(), 'icon' => 'fa-users', 'color' => 'success', 'route' => 'teacher.sections'])
    @include('partials.stat-card', ['label' => 'الصفوف', 'value' => $sections->pluck('classroom_id')->unique()->count(), 'icon' => 'fa-th-large', 'color' => 'info'])
    @include('partials.stat-card', ['label' => 'المراحل', 'value' => $sections->pluck('grade_id')->unique()->count(), 'icon' => 'fa-university', 'color' => 'primary'])
</div>

<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics">
            <div class="card-body">
                <h5 class="card-title">الفصول التي أدرّسها</h5>
                @include('teacher.partials.sections-table', ['sections' => $sections, 'showColleagues' => false])
            </div>
        </div>
    </div>
</div>
@endsection
