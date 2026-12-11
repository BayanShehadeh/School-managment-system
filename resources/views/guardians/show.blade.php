@extends('layouts.master')

@section('title')
    {{ $guardian->user->name }}
@stop

@section('page-header')
    @include('partials.page-header', ['title' => $guardian->user->name, 'parent' => 'أولياء الأمور'])
@endsection

@section('content')
<div class="row">
    <div class="col-lg-4 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <h5 class="card-title">بيانات ولي الأمر</h5>
                <table class="table table-sm mb-3">
                    <tr><th>البريد الإلكتروني</th><td>{{ $guardian->user->email }}</td></tr>
                    <tr><th>الهاتف</th><td dir="ltr" class="text-right">{{ $guardian->phone }}</td></tr>
                    <tr><th>رقم الهوية</th><td>{{ $guardian->national_id ?: '—' }}</td></tr>
                    <tr><th>المهنة</th><td>{{ $guardian->job ?: '—' }}</td></tr>
                    <tr><th>العنوان</th><td>{{ $guardian->address ?: '—' }}</td></tr>
                </table>
                <a href="{{ route('guardians.edit', $guardian) }}" class="btn btn-info btn-sm"><i class="fa fa-edit"></i> تعديل</a>
            </div>
        </div>
    </div>
    <div class="col-lg-8 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">الأبناء ({{ $guardian->students->count() }})</h5>
                    <a href="{{ route('students.create', ['guardian_id' => $guardian->id]) }}" class="btn btn-success btn-sm">
                        <i class="fa fa-plus"></i> إضافة ابن/ابنة
                    </a>
                </div>
                @include('students.partials.children-table', ['students' => $guardian->students, 'adminLinks' => true])
            </div>
        </div>
    </div>
</div>
@endsection
