@extends('layouts.master')

@section('title')
    المعلمون
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'المعلمون', 'parent' => 'الإدارة'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <a href="{{ route('teachers.create') }}" class="btn btn-success mb-3"><i class="fa fa-plus"></i> إضافة معلم</a>

                <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-bordered p-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الاسم</th>
                                <th>البريد الإلكتروني</th>
                                <th>التخصص</th>
                                <th>الجنس</th>
                                <th>الهاتف</th>
                                <th>تاريخ التعيين</th>
                                <th>الفصول</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($teachers as $teacher)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $teacher->user->name }}</td>
                                    <td>{{ $teacher->user->email }}</td>
                                    <td>{{ $teacher->specialization }}</td>
                                    <td>{{ $teacher->gender_name }}</td>
                                    <td>{{ $teacher->phone }}</td>
                                    <td>{{ optional($teacher->joining_date)->format('Y-m-d') }}</td>
                                    <td>
                                        @forelse ($teacher->sections as $section)
                                            <span class="badge badge-info">{{ $section->classroom->name }} - {{ $section->name }}</span>
                                        @empty
                                            <span class="text-muted">—</span>
                                        @endforelse
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-info btn-sm" title="تعديل"><i class="fa fa-edit"></i></a>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#deleteTeacher{{ $teacher->id }}" title="حذف"><i class="fa fa-trash"></i></button>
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

@foreach ($teachers as $teacher)
    @include('partials.delete-modal', [
        'id' => 'deleteTeacher' . $teacher->id,
        'action' => route('teachers.destroy', $teacher),
        'message' => 'هل أنت متأكد من حذف المعلم: ' . $teacher->user->name . '؟ سيتم حذف حساب الدخول الخاص به أيضاً.',
    ])
@endforeach
@endsection
