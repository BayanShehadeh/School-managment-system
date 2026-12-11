@extends('layouts.master')

@section('title')
    الفصول الدراسية
@stop

@section('page-header')
    @include('partials.page-header', ['title' => 'الفصول الدراسية', 'parent' => 'الهيكل الأكاديمي'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 mb-30">
        <div class="card card-statistics h-100">
            <div class="card-body">
                <button type="button" class="btn btn-success mb-3" data-toggle="modal" data-target="#createSection"
                    @if ($grades->isEmpty()) disabled title="أضف مرحلة أولاً" @endif>
                    <i class="fa fa-plus"></i> إضافة فصل
                </button>

                @forelse ($grades as $grade)
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center" style="cursor:pointer"
                            data-toggle="collapse" data-target="#grade{{ $grade->id }}">
                            <strong>{{ $grade->name }}</strong>
                            <span class="badge badge-primary">{{ $grade->sections->count() }} فصل</span>
                        </div>
                        <div id="grade{{ $grade->id }}" class="collapse @if ($loop->first) show @endif">
                            <div class="card-body p-0">
                                @if ($grade->sections->isEmpty())
                                    <p class="text-muted p-3 mb-0">لا توجد فصول في هذه المرحلة.</p>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered mb-0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>اسم الفصل</th>
                                                    <th>الصف</th>
                                                    <th>المعلمون</th>
                                                    <th>الطلاب</th>
                                                    <th>الحالة</th>
                                                    <th>العمليات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($grade->sections as $section)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $section->name }}</td>
                                                        <td>{{ $section->classroom->name }}</td>
                                                        <td>{{ $section->teachers->pluck('user.name')->implode('، ') ?: '—' }}</td>
                                                        <td><a href="{{ route('students.index', ['section_id' => $section->id]) }}">{{ $section->students_count }}</a></td>
                                                        <td>
                                                            @if ($section->status)
                                                                <span class="badge badge-success">نشط</span>
                                                            @else
                                                                <span class="badge badge-secondary">غير نشط</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-info btn-sm" data-toggle="modal"
                                                                data-target="#editSection{{ $section->id }}" title="تعديل"><i class="fa fa-edit"></i></button>
                                                            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                                data-target="#deleteSection{{ $section->id }}" title="حذف"><i class="fa fa-trash"></i></button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">لا توجد مراحل بعد. <a href="{{ route('grades.index') }}">أضف مرحلة</a> ثم صفوفها أولاً.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Create --}}
<div class="modal fade" id="createSection" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form class="modal-content" action="{{ route('sections.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">إضافة فصل</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="إغلاق"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                @include('academic.sections.form', ['section' => null])
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-success">حفظ</button>
            </div>
        </form>
    </div>
</div>

@foreach ($grades as $grade)
    @foreach ($grade->sections as $section)
        {{-- Edit --}}
        <div class="modal fade" id="editSection{{ $section->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form class="modal-content" action="{{ route('sections.update', $section) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">تعديل الفصل</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="إغلاق"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        @include('academic.sections.form', ['section' => $section, 'currentGrade' => $grade])
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-success">حفظ التعديلات</button>
                    </div>
                </form>
            </div>
        </div>

        @include('partials.delete-modal', [
            'id' => 'deleteSection' . $section->id,
            'action' => route('sections.destroy', $section),
            'message' => 'هل أنت متأكد من حذف الفصل: ' . $section->name . ' (' . $section->classroom->name . ')؟',
        ])
    @endforeach
@endforeach
@endsection

@section('js')
<script>
    // Reload the classroom list whenever the grade changes (dependent dropdown).
    $(document).on('change', '.js-grade-select', function () {
        var $classroom = $(this).closest('form').find('.js-classroom-select');
        var url = '{{ route('grades.classrooms', ':id') }}'.replace(':id', $(this).val());

        $classroom.prop('disabled', true).html('<option value="">جارٍ التحميل...</option>');

        $.getJSON(url).done(function (classrooms) {
            var options = '<option value="" disabled selected>اختر الصف</option>';
            $.each(classrooms, function (i, c) {
                options += '<option value="' + c.id + '">' + $('<div>').text(c.name).html() + '</option>';
            });
            if (!classrooms.length) {
                options = '<option value="" disabled selected>لا توجد صفوف في هذه المرحلة</option>';
            }
            $classroom.html(options).prop('disabled', false);
        }).fail(function () {
            $classroom.html('<option value="">تعذّر تحميل الصفوف</option>').prop('disabled', false);
        });
    });
</script>
@endsection
