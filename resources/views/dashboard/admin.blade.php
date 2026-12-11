@extends('layouts.master')

@section('title')
    لوحة التحكم
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'لوحة التحكم'])
@endsection

@section('content')
<div class="row">
    @foreach ($stats as $stat)
        @include('partials.stat-card', $stat + ['col' => 'col-xl-4 col-lg-6 col-md-6'])
    @endforeach
</div>

<div class="row">
    <div class="col-lg-6 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <h5 class="card-title">المستخدمون حسب الدور</h5>
                <table class="table table-bordered mb-0">
                    <tbody>
                        @foreach (\App\Models\User::ROLES as $role => $name)
                            <tr>
                                <td>{{ $name }}</td>
                                <td class="text-center" style="width:100px">{{ $usersByRole[$role] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <h5 class="card-title">إجراءات سريعة</h5>
                <a href="{{ route('grades.index') }}" class="btn btn-outline-primary mb-2 ml-2"><i class="fa fa-university"></i> إدارة المراحل</a>
                <a href="{{ route('classrooms.index') }}" class="btn btn-outline-info mb-2 ml-2"><i class="fa fa-th-large"></i> إدارة الصفوف</a>
                <a href="{{ route('sections.index') }}" class="btn btn-outline-success mb-2 ml-2"><i class="fa fa-users"></i> إدارة الفصول</a>
                <a href="{{ route('teachers.create') }}" class="btn btn-outline-warning mb-2 ml-2"><i class="fa fa-plus"></i> إضافة معلم</a>
                <a href="{{ route('guardians.create') }}" class="btn btn-outline-secondary mb-2 ml-2"><i class="fa fa-plus"></i> إضافة ولي أمر</a>
                <a href="{{ route('students.create') }}" class="btn btn-outline-danger mb-2 ml-2"><i class="fa fa-plus"></i> إضافة طالب</a>
            </div>
        </div>
    </div>
</div>
@endsection
