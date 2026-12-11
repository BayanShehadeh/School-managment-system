@extends('layouts.master')

@section('title')
    المراحل الدراسية
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'المراحل الدراسية', 'parent' => 'الهيكل الأكاديمي'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <button type="button" class="btn btn-success mb-3" data-toggle="modal" data-target="#createGrade">
                    <i class="fa fa-plus"></i> إضافة مرحلة
                </button>

                <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-bordered p-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم المرحلة</th>
                                <th>الملاحظات</th>
                                <th>عدد الصفوف</th>
                                <th>عدد الفصول</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($grades as $grade)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $grade->name }}</td>
                                    <td>{{ $grade->notes }}</td>
                                    <td>{{ $grade->classrooms_count }}</td>
                                    <td>{{ $grade->sections_count }}</td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal"
                                            data-target="#editGrade{{ $grade->id }}" title="تعديل"><i class="fa fa-edit"></i></button>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#deleteGrade{{ $grade->id }}" title="حذف"><i class="fa fa-trash"></i></button>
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
<div class="modal fade" id="createGrade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form class="modal-content" action="{{ route('grades.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">إضافة مرحلة</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="إغلاق"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                @include('academic.grades.form', ['grade' => null])
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-success">حفظ</button>
            </div>
        </form>
    </div>
</div>

@foreach ($grades as $grade)
    {{-- Edit --}}
    <div class="modal fade" id="editGrade{{ $grade->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form class="modal-content" action="{{ route('grades.update', $grade) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">تعديل المرحلة</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="إغلاق"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    @include('academic.grades.form', ['grade' => $grade])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">حفظ التعديلات</button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.delete-modal', [
        'id' => 'deleteGrade' . $grade->id,
        'action' => route('grades.destroy', $grade),
        'message' => 'هل أنت متأكد من حذف المرحلة: ' . $grade->name . '؟',
    ])
@endforeach
@endsection
