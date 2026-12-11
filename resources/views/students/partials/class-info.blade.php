<table class="table table-sm mb-0">
    <tr><th>المرحلة</th><td>{{ $student->grade->name }}</td></tr>
    <tr><th>الصف</th><td>{{ $student->classroom->name }}</td></tr>
    <tr><th>الفصل</th><td>{{ $student->section->name }}</td></tr>
    <tr><th>تاريخ الالتحاق</th><td>{{ optional($student->admission_date)->format('Y-m-d') ?: '—' }}</td></tr>
    <tr><th>معلمو الفصل</th>
        <td>
            @forelse ($student->section->teachers as $teacher)
                <span class="badge badge-info">{{ $teacher->user->name }} ({{ $teacher->specialization }})</span>
            @empty
                —
            @endforelse
        </td>
    </tr>
</table>
