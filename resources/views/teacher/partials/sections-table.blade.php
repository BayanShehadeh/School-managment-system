@if ($sections->isEmpty())
    <p class="text-muted mb-0">لم يتم تعيين أي فصل لك بعد.</p>
@else
    <div class="table-responsive">
        <table class="table table-striped table-bordered mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>المرحلة</th>
                    <th>الصف</th>
                    <th>الفصل</th>
                    <th>عدد الطلاب</th>
                    @if ($showColleagues)<th>معلمون آخرون في الفصل</th>@endif
                    <th>الحالة</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sections as $section)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $section->grade->name }}</td>
                        <td>{{ $section->classroom->name }}</td>
                        <td>{{ $section->name }}</td>
                        <td>{{ $section->students_count }}</td>
                        @if ($showColleagues)
                            <td>{{ $section->teachers->where('user_id', '!=', auth()->id())->pluck('user.name')->implode('، ') ?: '—' }}</td>
                        @endif
                        <td>
                            @if ($section->status)
                                <span class="badge badge-success">نشط</span>
                            @else
                                <span class="badge badge-secondary">غير نشط</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('attendance.index', ['section_id' => $section->id]) }}" class="btn btn-sm btn-outline-success"><i class="fa fa-check-square-o"></i> تسجيل الحضور</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
