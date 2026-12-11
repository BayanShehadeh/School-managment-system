@extends('layouts.master')

@section('title')
    الصفوف الدراسية
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'الصفوف الدراسية', 'parent' => 'الهيكل الأكاديمي'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center mb-3">
                    <button type="button" class="btn btn-success ml-3 mb-2" data-toggle="modal" data-target="#createClassroom"
                        @if ($grades->isEmpty()) disabled title="أضف مرحلة أولاً" @endif>
                        <i class="fa fa-plus"></i> إضافة صف
                    </button>

                    <form method="GET" action="{{ route('classrooms.index') }}" class="form-inline mb-2">
                        <select name="grade_id" class="form-control" onchange="this.form.submit()">
                            <option value="">كل المراحل</option>
                            @foreach ($grades as $grade)
                                <option value="{{ $grade->id }}" @if (request('grade_id') == $grade->id) selected @endif>{{ $grade->name }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-bordered p-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم الصف</th>
                                <th>المرحلة</th>
                                <th>عدد الفصول</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($classrooms as $classroom)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $classroom->name }}</td>
                                    <td>{{ $classroom->grade->name }}</td>
                                    <td>{{ $classroom->sections_count }}</td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal"
                                            data-target="#editClassroom{{ $classroom->id }}" title="تعديل"><i class="fa fa-edit"></i></button>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#deleteClassroom{{ $classroom->id }}" title="حذف"><i class="fa fa-trash"></i></button>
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

{{-- Create --}}
<div class="modal fade" id="createClassroom" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form class="modal-content" action="{{ route('classrooms.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">إضافة صف</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="إغلاق"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                @include('academic.classrooms.form', ['classroom' => null])
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-success">حفظ</button>
            </div>
        </form>
    </div>
</div>

@foreach ($classrooms as $classroom)
    {{-- Edit --}}
    <div class="modal fade" id="editClassroom{{ $classroom->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form class="modal-content" action="{{ route('classrooms.update', $classroom) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">تعديل الصف</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="إغلاق"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    @include('academic.classrooms.form', ['classroom' => $classroom])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">حفظ التعديلات</button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.delete-modal', [
        'id' => 'deleteClassroom' . $classroom->id,
        'action' => route('classrooms.destroy', $classroom),
        'message' => 'هل أنت متأكد من حذف الصف: ' . $classroom->name . ' (' . $classroom->grade->name . ')؟',
    ])
@endforeach
@endsection
