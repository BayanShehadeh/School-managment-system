@extends('layouts.master')

@section('title')
    الطلاب
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'الطلاب', 'parent' => 'الإدارة'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <a href="{{ route('students.create') }}" class="btn btn-success mb-3"><i class="fa fa-plus"></i> إضافة طالب</a>

                <form method="GET" action="{{ route('students.index') }}" class="form-row mb-3" data-cascade>
                    @include('students.partials.cascade-selects', ['selected' => $filters, 'required' => false, 'col' => 'col-md-3 mb-2'])
                    <div class="col-md-3 mb-2">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> تصفية</button>
                        @if (array_filter($filters))
                            <a href="{{ route('students.index') }}" class="btn btn-light">إلغاء التصفية</a>
                        @endif
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-bordered p-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الاسم</th>
                                <th>الجنس</th>
                                <th>المرحلة</th>
                                <th>الصف</th>
                                <th>الفصل</th>
                                <th>ولي الأمر</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><a href="{{ route('students.show', $student) }}">{{ $student->user->name }}</a></td>
                                    <td>{{ $student->gender_name }}</td>
                                    <td>{{ $student->grade->name }}</td>
                                    <td>{{ $student->classroom->name }}</td>
                                    <td>{{ $student->section->name }}</td>
                                    <td><a href="{{ route('guardians.show', $student->guardian) }}">{{ $student->guardian->user->name }}</a></td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('students.show', $student) }}" class="btn btn-primary btn-sm" title="عرض"><i class="fa fa-eye"></i></a>
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-info btn-sm" title="تعديل"><i class="fa fa-edit"></i></a>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#deleteStudent{{ $student->id }}" title="حذف"><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@foreach ($students as $student)
    @include('partials.delete-modal', [
        'id' => 'deleteStudent' . $student->id,
        'action' => route('students.destroy', $student),
        'message' => 'هل أنت متأكد من حذف الطالب: ' . $student->user->name . '؟ سيتم حذف حساب الدخول الخاص به أيضاً.',
    ])
@endforeach
@endsection

@section('js')
    @include('students.partials.cascade-script')
@endsection
