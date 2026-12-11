@if ($students->isEmpty())
    <p class="text-muted mb-0">لا يوجد أبناء مسجلون.</p>
@else
    <div class="table-responsive">
        <table class="table table-striped table-bordered mb-0">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>المرحلة</th>
                    <th>الصف</th>
                    <th>الفصل</th>
                    <th>العمر</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>
                            @if ($adminLinks)
                                <a href="{{ route('students.show', $student) }}">{{ $student->user->name }}</a>
                            @else
                                {{ $student->user->name }}
                            @endif
                        </td>
                        <td>{{ $student->grade->name }}</td>
                        <td>{{ $student->classroom->name }}</td>
                        <td>{{ $student->section->name }}</td>
                        <td>{{ $student->age }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
